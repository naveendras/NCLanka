<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Item;
use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ItemController extends Controller
{
    private function logAction($message)
    {
        // Save the log entry
        Log::create([
            'user_id' => Auth::id(),
            'message' => $message
        ]);
    }

    public function index()
    {
        $items = Item::with('customer')->paginate(10);
        return view('items.index', compact('items'));
    }

    public function create()
    {
        $customers = Customer::all();
        return view('items.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'purchase_date' => 'nullable|date',
            'advanced_payment' => 'required|numeric',
            'customer_id' => 'required|exists:customers,id',
        ]);

        try {
            Item::create($validatedData);
        $this->logAction(sprintf('Created a new item - %s', $request->name));
            return redirect()->route('items.index')->with('success', 'Item created successfully.');
        } catch (\Exception $e) {
            return redirect()->route('items.index')->with('error', 'Failed to create item: ' . $e->getMessage());
        }
    }

    public function show(Item $item)
    {
        return view('items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        $customers = Customer::all();
        return view('items.edit', compact('item', 'customers'));
    }

    public function update(Request $request, Item $item)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'purchase_date' => 'nullable|date',
            'advanced_payment' => 'required|numeric',
            'customer_id' => 'required|exists:customers,id',
        ]);

        try {
            $item->update($validatedData);
        $this->logAction(sprintf('Updated item - %s', $request->name));
            return redirect()->route('items.index')->with('success', 'Item updated successfully.');
        } catch (\Exception $e) {
            return redirect()->route('items.index')->with('error', 'Failed to update item: ' . $e->getMessage());
        }
    }

    public function destroy(Item $item)
    {
        try {
            $item->delete();
            $this->logAction('Deleted item - ' . $item->name);
            return redirect()->route('items.index')->with('success', 'Item deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('items.index')->with('error', 'Failed to delete item: ' . $e->getMessage());
        }
    }
}