@extends('layouts.app')

@section('title', 'Edit Bill')

@section('content')
    <div class="container">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h4 class="mb-3"><i class="fas fa-edit"></i> Edit Bill</h4>
            <a href="{{ route('bills.index') }}" class="btn btn-sm btn-back">
                <i class="fas fa-arrow-left"></i> Cancel & Back
            </a>
        </div>

        <!-- Include Alerts -->
        @include('components.alerts')

        <!-- Edit Bill Form -->
        <div class="card">
            <div class="card-header card-header-custom">
                <i class="fas fa-file-invoice"></i> Bill Details
            </div>
            <div class="card-body">
                <form action="{{ route('bills.update', $bill) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Bill Number -->
                    <div class="mb-3">
                        <label for="bill_number" class="form-label"><i class="fas fa-file-invoice"></i> Bill Number</label>
                        <input type="text" name="bill_number" id="bill_number" class="form-control"
                            value="{{ $bill->bill_number }}" required @cannot('advance edit bills') readonly @endcannot>
                        @error('bill_number')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Customer -->
                    <div class="mb-3">
                        <label for="customer_id" class="form-label"><i class="fas fa-user"></i> Customer</label>
                        <select name="customer_id" id="customer_id" class="form-control" required
                            @cannot('advance edit bills') disabled @endcannot>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    {{ $customer->id == $bill->customer_id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                        @cannot('advance edit bills')
                            <input type="hidden" name="customer_id" value="{{ $bill->customer_id }}">
                        @endcannot
                        @error('customer_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div class="mb-3">
                        <label for="category" class="form-label"><i class="fas fa-file"></i> Category</label>
                        <select name="category" id="category" class="form-control" required>
                            <option value="0" {{ $bill->category == 0 ? 'selected' : '' }}>Showroom Sale</option>
                            <option value="1" {{ $bill->category == 1 ? 'selected' : '' }}>Van Sale</option>
                        </select>
                        @error('type')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Items -->
                    <div class="mb-3">
                        <label><b>Items</b></label>
                        <div id="items">
                            @foreach ($bill->items as $index => $item)
                                <div class="item mb-3">
                                    <input type="text" class="form-control mb-2"
                                        name="items[{{ $index }}][item_name]" value="{{ $item->item_name }}"
                                        placeholder="Item Name" required @cannot('advance edit bills') readonly @endcannot>
                                    <input type="number" class="form-control mb-2 item-quantity"
                                        name="items[{{ $index }}][item_quantity]"
                                        value="{{ $item->item_quantity }}" placeholder="Quantity" required
                                        @cannot('advance edit bills') readonly @endcannot>
                                    <input type="number" step="0.01" class="form-control mb-2 item-price"
                                        name="items[{{ $index }}][item_price]" value="{{ $item->item_price }}"
                                        placeholder="Price" required @cannot('advance edit bills') readonly @endcannot>
                                    <input type="number" step="0.01" class="form-control mb-2 item-total-price"
                                        name="items[{{ $index }}][total_price]" value="{{ $item->total_price }}"
                                        placeholder="Total Price" readonly>
                                    <button type="button" class="btn btn-danger btn-sm remove-item"
                                        @cannot('advance edit bills') disabled @endcannot>
                                        <i class="fas fa-trash"></i> Remove
                                    </button>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-primary" id="addItem"
                            @cannot('advance edit bills') disabled @endcannot><i class="fas fa-plus-circle"></i>
                            Add more items</button>
                    </div>

                    <!-- Total Price -->
                    <div class="mb-3">
                        <label for="total_price" class="form-label"><i class="fas fa-dollar-sign"></i> Total Price</label>
                        <input type="number" step="0.01" name="total_price" id="total_price" class="form-control"
                            value="{{ $bill->total_price }}" readonly>
                        @error('total_price')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Advance Payment -->
                    <div class="mb-3">
                        <label for="advance_payment" class="form-label"><i class="fas fa-dollar-sign"></i> Advance
                            Payment</label>
                        <input type="number" step="0.01" name="advance_payment" id="advance_payment"
                            class="form-control" value="{{ $bill->advance_payment }}" required
                            @cannot('advance edit bills') readonly @endcannot>
                        @error('advance_payment')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Balance -->
                    <div class="mb-3">
                        <label for="balance" class="form-label"><i class="fas fa-dollar-sign"></i> Balance</label>
                        <input type="number" step="0.01" name="balance" id="balance" class="form-control"
                            value="{{ $bill->balance }}" readonly>
                        @error('balance')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Type -->
                    <div class="mb-3">
                        <label for="type" class="form-label"><i class="fas fa-calendar-alt"></i> Type</label>
                        <select name="type" id="type" class="form-control" required>
                            <option value="1" {{ $bill->type == 1 ? 'selected' : '' }}>Daily</option>
                            <option value="2" {{ $bill->type == 2 ? 'selected' : '' }}>Weekly</option>
                            <option value="3" {{ $bill->type == 3 ? 'selected' : '' }}>Monthly</option>
                        </select>
                        @error('type')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Installments (Read-Only) -->
                    <div class="mb-3">
                        <label for="installments" class="form-label"><i class="fas fa-list-ol"></i> Installments</label>
                        <input type="number" name="installments" id="installments" class="form-control"
                            value="{{ $bill->installments }}">
                    </div>

                    <div class="mb-3">
                        <label for="next_payment" class="form-label"><i class="fas fa-dollar-sign"></i> Next
                            Payment</label>
                        <input type="number" step="0.01" name="next_payment" id="next_payment" class="form-control"
                            value="{{ $bill->next_payment }}" readonly>
                        @error('next_payment')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="next_bill" class="form-label"><i class="fas fa-dollar-sign"></i> Next
                            Bill Date</label>
                        <input type="date" name="next_bill" id="next_bill" class="form-control"
                            value="{{ $bill->next_bill }}">
                        @error('next_bill')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Editable Payment Schedule -->
                    <div class="mb-3">
                        <label for="payment_schedule" class="form-label"><i class="fas fa-calendar-day"></i> Payment
                            Schedule</label>
                        <div id="payment-schedule">
                            @foreach ($bill->paymentSchedules as $index => $schedule)
                                <div class="schedule mb-3">
                                    <input type="date" class="form-control mb-2"
                                        name="payment_schedule[{{ $index }}]"
                                        value="{{ $schedule->payment_date }}" required>
                                    <button type="button" class="btn btn-danger btn-sm remove-schedule">
                                        <i class="fas fa-trash"></i> Remove
                                    </button>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-primary" id="addSchedule"><i
                                class="fas fa-plus-circle"></i>
                            Add Payment Date</button>
                    </div>

                    <button type="submit" class="btn btn-save">
                        <i class="fas fa-check-circle"></i> Update & Save
                    </button>
                    <a href="{{ route('bills.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times-circle"></i> Cancel
                    </a>
                </form>
            </div>
        </div>
    </div>

    <script>
        function calculateItemTotal(itemElement) {
            // Get the quantity and price fields within the item element
            const quantity = parseFloat(itemElement.querySelector('.item-quantity').value) || 0;
            const price = parseFloat(itemElement.querySelector('.item-price').value) || 0;

            // Calculate the total price for the item
            const total = quantity * price;

            // Set the calculated total price in the total_price field
            itemElement.querySelector('.item-total-price').value = total.toFixed(2);
        }

        function calculateAllTotals() {
            const items = document.querySelectorAll('.item');
            let grandTotal = 0;

            // Loop through each item and calculate its total
            items.forEach((item) => {
                calculateItemTotal(item);
                const totalPrice = parseFloat(item.querySelector('.item-total-price').value) || 0;
                grandTotal += totalPrice;
            });

            // Update the total price field for the entire form
            document.getElementById('total_price').value = grandTotal.toFixed(2);

            // Update the balance and next payment fields based on the new total
            updateBalanceAndNextPayment();
        }

        function updateBalanceAndNextPayment() {
            const totalPrice = parseFloat(document.getElementById('total_price').value) || 0;
            const advancePayment = parseFloat(document.getElementById('advance_payment').value) || 0;
            const installments = parseInt(document.getElementById('installments').value) || 1;

            // Calculate balance and next payment
            const balance = totalPrice - advancePayment;
            const nextPayment = installments > 0 ? balance / installments : 0;

            // Update the respective fields
            document.getElementById('balance').value = balance.toFixed(2);
            document.getElementById('next_payment').value = nextPayment.toFixed(2);
        }

        // Attach event listeners to dynamically calculate totals
        document.addEventListener('input', function(e) {
            if (e.target.classList.contains('item-quantity') || e.target.classList.contains('item-price')) {
                const itemElement = e.target.closest('.item');
                calculateItemTotal(itemElement);
                calculateAllTotals();
            } else if (e.target.id === 'advance_payment' || e.target.id === 'installments') {
                updateBalanceAndNextPayment();
            }
        });

        // Add new item functionality
        document.getElementById('addItem').addEventListener('click', function() {
            const items = document.getElementById('items');
            const index = items.children.length; // Get the current count of items
            const item = document.createElement('div');
            item.classList.add('item', 'mb-3');

            // Add the new item HTML
            item.innerHTML = `
            <input type="text" class="form-control mb-2" name="items[${index}][item_name]" placeholder="Item Name" required>
            <input type="number" class="form-control mb-2 item-quantity" name="items[${index}][item_quantity]" placeholder="Quantity" required>
            <input type="number" step="0.01" class="form-control mb-2 item-price" name="items[${index}][item_price]" placeholder="Price" required>
            <input type="number" step="0.01" class="form-control mb-2 item-total-price" name="items[${index}][total_price]" placeholder="Total Price" readonly>
            <button type="button" class="btn btn-danger btn-sm remove-item">
                <i class="fas fa-trash"></i> Remove
            </button>
        `;

            // Append the new item to the items container
            items.appendChild(item);
        });

        // Remove item functionality
        document.getElementById('items').addEventListener('click', function(e) {
            if (e.target.closest('.remove-item')) {
                const itemToRemove = e.target.closest('.item');
                itemToRemove.remove(); // Remove the item element
                calculateAllTotals(); // Recalculate all totals after removal
            }
        });

        document.getElementById('addSchedule').addEventListener('click', function() {
            const schedules = document.getElementById('payment-schedule');
            const index = schedules.children.length;
            const schedule = document.createElement('div');
            schedule.classList.add('schedule', 'mb-3');
            schedule.innerHTML = `
                <input type="date" class="form-control mb-2" name="payment_schedule[${index}]" required>
                <button type="button" class="btn btn-danger btn-sm remove-schedule"><i class="fas fa-trash"></i> Remove</button>
            `;
            schedules.appendChild(schedule);
        });

        document.getElementById('payment-schedule').addEventListener('click', function(e) {
            if (e.target.closest('.remove-schedule')) {
                e.target.closest('.schedule').remove();
            }
        });
    </script>
@endsection
