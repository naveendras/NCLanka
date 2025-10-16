<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\BillItem;
use App\Models\Collection;
use App\Models\Payment;
use App\Models\Customer;
use Illuminate\Http\Request;

class BillController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:view bills')->only(['index', 'show', 'suggestions']);
        $this->middleware('can:create bills')->only(['create', 'store']);
        $this->middleware('can:edit bills')->only(['edit', 'update']);
        $this->middleware('can:delete bills')->only(['destroy']);
        $this->middleware('can:print bills')->only(['print']);
        $this->middleware('can:printCollection bills')->only(['printCollection']);
    }
    public function index(Request $request)
    {
        $query = Bill::with('customer');

        // Filter by user's role
        if (auth()->user()->hasRole('Van User')) {
            $query->where('category', 1); // Only category 0 for Van User
        } elseif (auth()->user()->hasRole('Showroom User')) {
            $query->where('category', 0); // Only category 1 for Showroom User
        }

        // Apply filters
        if ($request->filled('customer_name')) {
            $query->whereHas('customer', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->customer_name . '%');
            });
        }

        if ($request->filled('customer_nic')) {
            $query->whereHas('customer', function ($q) use ($request) {
                $q->where('nic', 'like', '%' . $request->customer_nic . '%');
            });
        }

        if ($request->filled('customer_mobile')) {
            $query->whereHas('customer', function ($q) use ($request) {
                $q->where('mobile', 'like', '%' . $request->customer_mobile . '%');
            });
        }

        if ($request->filled('bill_number')) {
            $query->where('bill_number', 'like', '%' . $request->bill_number . '%');
        }

        // Sort by the desired field in descending order (e.g., 'created_at')
        $query->orderBy('created_at', 'desc');

        $bills = $query->paginate(10);

        return view('bills.index', compact('bills'));
    }

    public function print(Bill $bill)
    {
        $bill->load('customer', 'items', 'payments', 'user');
        return view('bills.print', compact('bill'));
    }

    public function printCollection(Bill $bill)
    {
        // Load the necessary relationships (customer, items, user, and all collections)
        $bill->load('customer', 'items', 'user', 'collections.user');

        // Retrieve the latest collection for the given bill
        $lastCollection = $bill->collections()->latest('date')->first();

        if (!$lastCollection) {
            return redirect()->route('bills.show', $bill)
                ->with('error', 'No collections found for this bill.');
        }

        return view('bills.collectionsPrint', compact('bill', 'lastCollection'));
    }

    public function create()
    {
        $query = Customer::query(); // Start building the query

        // Filter by user's role
        if (auth()->user()->hasRole('Van User')) {
            $query->where('category', 1); // Only category 1 for Van User
        } elseif (auth()->user()->hasRole('Showroom User')) {
            $query->where('category', 0); // Only category 0 for Showroom User
        }

        // Retrieve the filtered customers
        $customers = $query->get();

        $isShowroomUser = auth()->user()->hasRole('Showroom User'); // Check if the user has the 'Showroom User' role
        $isVanUser = auth()->user()->hasRole('Van User'); // Check if the user has the 'Van User' role
        return view('bills.create', compact('customers', 'isShowroomUser', 'isVanUser'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bill_number' => 'required|unique:bills',
            'customer_id' => 'required|exists:customers,id',
            'total_price' => 'required|numeric',
            'advance_payment' => 'required|numeric',
            'balance' => 'required|numeric',
            'next_payment' => 'required|numeric',
            'installments' => 'required|integer|min:1',
            'type' => 'required|in:1,2,3', // 1: Daily, 2: Weekly, 3: Monthly
            'items' => 'required|array',
            'items.*.item_name' => 'required|string',
            'items.*.item_quantity' => 'required|integer',
            'items.*.item_price' => 'required|numeric',
            'items.*.total_price' => 'required|numeric',
        ]);

        // Determine the category
        $category = null;
        if (auth()->user()->hasRole('Showroom User')) {
            $category = 0; // Showroom Sale
        } elseif (auth()->user()->hasRole('Van User')) {
            $category = 1; // Van Sale
        } else {
            $request->validate([
                'category' => 'required|in:0,1',
            ]);
            $category = $request->category;
        }

        // Calculate the installment_payment value
        $installment_payment = $request->balance / max(1, $request->installments);

        // Create the bill
        $bill = Bill::create(array_merge(
            $request->only('bill_number', 'customer_id', 'total_price', 'advance_payment', 'balance', 'type', 'next_bill', 'next_payment', 'installments'),
            [
                'user_id' => auth()->id(), // Assign the logged-in user as the creator
                'installment_payment' => $installment_payment,
                'category' => $category,
                'payment_type' => $request->payment_type ?? 'cash',
                'next_bill' => is_array($request->bill_dates) && count($request->bill_dates) > 0 ? $request->bill_dates[0] : null,
            ]
        ));

        // Add items to the bill
        foreach ($request->items as $item) {
            $bill->items()->create($item);
        }

        // Add payment schedule to the bill_payment_schedules table
        $this->createPaymentSchedule($bill, $request->bill_dates);

        // SMS - Start
        $mobile = $bill->customer->mobile; // Fetch the mobile from the related customer
        $message = "Hi " . $bill->customer->name . "! Bill No: " . $bill->bill_number . ". Total: Rs. " . number_format($bill->total_price, 2) . ". Advance paid: Rs. " . number_format($bill->advance_payment, 2) . ". Next payment date: " . $bill->next_bill . ". Thanks! - Kavindu Enterprises";
        $fname = "Chamara";
        $lname = "Lanka";

        $smsResponse = app(\App\Http\Controllers\SmsController::class)
            ->sendSmsToMobile($mobile, $message, $fname, $lname);
        // SMS - End

        return redirect()->route('bills.index')->with('success', 'Bill created successfully.');
    }

    /**
     * Create payment schedule for the bill.
     *
     * @param  \App\Models\Bill  $bill
     * @param  int  $type
     * @param  int  $installments
     * @return void
     */
    protected function createPaymentSchedule(Bill $bill, array $billDates)
    {
        $paymentSchedules = [];

        foreach ($billDates as $paymentDate) {
            $paymentSchedules[] = [
                'bill_id' => $bill->id,
                'payment_date' => $paymentDate,
            ];
        }

        // Insert payment schedules into the database
        \App\Models\BillPaymentSchedule::insert($paymentSchedules);
    }

    public function show(Bill $bill)
    {
        $bill->load('customer', 'items', 'payments', 'user');
        return view('bills.show', compact('bill'));
    }

    public function edit(Bill $bill)
    {
        // Load the related customer, items, and payment schedules for the bill
        $bill->load('customer', 'items', 'paymentSchedules');

        // Get all customers to populate the dropdown
        $customers = Customer::all();

        // Pass the bill and its related data to the edit view
        return view('bills.edit', compact('bill', 'customers'));
    }

    public function update(Request $request, Bill $bill)
    {
        $request->validate([
            'bill_number' => 'required|unique:bills,bill_number,' . $bill->id,
            'customer_id' => 'required|exists:customers,id',
            'total_price' => 'required|numeric',
            'advance_payment' => 'required|numeric',
            'balance' => 'required|numeric',
            'next_payment' => 'required|numeric',
            'type' => 'required|in:1,2,3', // 1: Daily, 2: Weekly, 3: Monthly
            'items' => 'required|array',
            'items.*.item_name' => 'required|string',
            'items.*.item_quantity' => 'required|integer',
            'items.*.item_price' => 'required|numeric',
            'items.*.total_price' => 'required|numeric',
            'payment_schedule' => 'required|array',
            'payment_schedule.*' => 'required|date',
        ]);

        // Update the bill details
        $bill->update($request->only(
            'bill_number',
            'customer_id',
            'total_price',
            'advance_payment',
            'balance',
            'type',
            'next_payment',
            'next_bill',
            'category',
            'installments',
        ));

        // Update items
        $bill->items()->delete();
        foreach ($request->items as $item) {
            $bill->items()->create($item);
        }

        // Update payment schedules
        $bill->paymentSchedules()->delete();
        foreach ($request->payment_schedule as $paymentDate) {
            $bill->paymentSchedules()->create(['payment_date' => $paymentDate]);
        }

        return redirect()->route('bills.index')->with('success', 'Bill updated successfully.');
    }

    // CollectionController.php

    public function editCollection(Collection $collection)
    {
        // Use session or flash to set which collection is being edited
        session(['editing_collection' => $collection->id]);
        return redirect()->back();
    }

    public function updateCollection(Request $request, Collection $collection)
    {
        $request->validate([
            'payment' => 'required|numeric|min:0.01',
            'type' => 'required|in:cash,card,online',
            'date' => 'required|date',
        ]);
        $collection->update($request->only('payment', 'type', 'date'));
        session()->forget('editing_collection');
        return redirect()->route('bills.show', $collection->bill_id)->with('success', 'Collection updated successfully.');
    }

    // CollectionController.php

    public function cancelEdit()
    {
        session()->forget('editing_collection');
        return redirect()->back();
    }

    public function destroy(Bill $bill)
    {
        $bill->delete();
        return redirect()->route('bills.index')->with('success', 'Bill deleted successfully.');
    }

    public function addPayment(Request $request, Bill $bill)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'payment_type' => 'required|string',
        ]);

        $payment = new Payment([
            'amount' => $request->amount,
            'payment_type' => $request->payment_type,
        ]);

        $bill->payments()->save($payment);

        // Update bill balance or advance payment
        if ($request->payment_type == 'advance') {
            $bill->advance_payment += $request->amount;
        } else {
            $bill->balance -= $request->amount;
        }
        $bill->save();

        return redirect()->route('bills.show', $bill)->with('success', 'Payment added successfully.');
    }

    // public function addCollection(Request $request, Bill $bill)
    // {
    //     $request->validate([
    //         'payment' => 'required|numeric|min:0.01',
    //         'type' => 'required|in:advance,balance',
    //         'date' => 'required|date',
    //     ]);

    //     // Create the collection entry
    //     $collection = Collection::create([
    //         'bill_id' => $bill->id,
    //         'payment' => $request->payment,
    //         'type' => $request->type,
    //         'date' => $request->date,
    //         'user_id' => auth()->id(),
    //     ]);

    //     // Update the bill balance
    //     if ($request->type === 'advance') {
    //         $bill->advance_payment += $request->payment;
    //     } else { // type is 'balance'
    //         $bill->balance -= $request->payment;
    //     }

    //     // Handle next payment logic
    //     $lastCollectedPayment = $request->payment; // Current payment made by the user
    //     $installmentPayment = $bill->installment_payment;

    //     if ($lastCollectedPayment == $bill->next_payment) {
    //         // If current payment equals next payment
    //         $bill->next_payment = $installmentPayment;
    //     } elseif ($lastCollectedPayment < $bill->next_payment) {
    //         // If current payment is less than next payment
    //         $bill->next_payment = $installmentPayment + ($bill->next_payment - $lastCollectedPayment);
    //     } elseif ($lastCollectedPayment > $installmentPayment) {
    //         // If current payment is greater than the installment payment
    //         $bill->next_payment = $installmentPayment;
    //     }

    //     // Ensure balance and next payment are consistent
    //     $bill->balance = max(0, $bill->balance); // Ensure balance is not negative
    //     $bill->next_payment = min($bill->balance, $bill->next_payment); // Ensure next_payment does not exceed balance

    //     if ($bill->balance == 0) {
    //         $bill->status = 1;
    //     }

    //     // Retrieve the current next_bill value
    //     $currentNextBill = $bill->next_bill;

    //     // Compare currentNextBill and today, and use the greater date
    //     $compareDate = $currentNextBill && $currentNextBill > now()->toDateString()
    //         ? $currentNextBill
    //         : now()->toDateString();

    //     // Find the next available payment date that is today or in the future
    //     $nextBillSchedule = $bill->paymentSchedules()
    //         ->where('payment_date', '>=', $compareDate)
    //         ->orderBy('payment_date', 'asc')
    //         ->first();

    //     // Update the next_bill field
    //     $bill->next_bill = $nextBillSchedule ? $nextBillSchedule->payment_date : null;

    //     // Save the updated bill
    //     $bill->save();

    //     return redirect()->route('bills.show', $bill)->with('success', 'Payment added and bill updated successfully.');
    // }

    public function paymentPage(Request $request, Bill $bill)
    {
        $billNumber = $bill ? $bill->bill_number : null;

        return view('bills.payment', compact('bill', 'billNumber'));
    }

    public function processPayment(Request $request)
    {
        $request->validate([
            'bill_number' => 'required|exists:bills,bill_number',
            'payment' => 'required|numeric|min:0.01',
        ]);

        $bill = Bill::where('bill_number', $request->bill_number)->firstOrFail();

        // Create a new collection entry for the payment
        Collection::create([
            'bill_id' => $bill->id,
            'payment' => $request->payment,
            'type' => $request->type,
            'date' => now()->toDateString(),
            'user_id' => auth()->id(),
        ]);
        // Update the bill's balance and next payment
        $bill->balance -= $request->payment;
        $bill->balance = max(0, $bill->balance); // Ensure balance is not negative
        // Handle next payment logic
        $lastCollectedPayment = $request->payment; // Current payment made by the user
        $installmentPayment = $bill->installment_payment;

        if ($lastCollectedPayment == $bill->next_payment) {
            // If current payment equals next payment
            $bill->next_payment = $installmentPayment;
        } elseif ($lastCollectedPayment < $bill->next_payment) {
            // If current payment is less than next payment
            $bill->next_payment = $installmentPayment + ($bill->next_payment - $lastCollectedPayment);
        } elseif ($lastCollectedPayment > $installmentPayment) {
            // If current payment is greater than the installment payment
            $bill->next_payment = $installmentPayment;
        }

        $bill->next_payment = min($bill->balance, $bill->next_payment);

        if ($bill->balance == 0) {
            $bill->status = 1;
        }

        // Retrieve the current next_bill value
        $currentNextBill = $bill->next_bill;

        // Compare currentNextBill and today, and use the greater date
        $compareDate = $currentNextBill && $currentNextBill > now()->toDateString()
            ? $currentNextBill
            : now()->toDateString();

        // Find the next available payment date that is today or in the future
        $nextBillSchedule = $bill->paymentSchedules()
            ->where('payment_date', '>', $compareDate)
            ->orderBy('payment_date', 'asc')
            ->first();

        // Update the next_bill field
        $bill->next_bill = $nextBillSchedule ? $nextBillSchedule->payment_date : null;

        // Save the updated bill
        $bill->save();

        // SMS - Start
        $mobile = $bill->customer->mobile;
        $message = "Hi {$bill->customer->name}, Thank you! Rs." . number_format($request->payment, 2) . " received for Bill {$bill->bill_number}. Balance: Rs." . number_format($bill->balance, 2) . ". - Kavindu Enterprises";
        $fname = "Chamara";
        $lname = "Lanka";
        $smsResponse = app(\App\Http\Controllers\SmsController::class)
            ->sendSmsToMobile($mobile, $message, $fname, $lname);
        // SMS - End

        return redirect()->route('bills.show', $bill)->with('success', 'Payment processed successfully.');
    }
}
