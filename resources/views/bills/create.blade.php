@extends('layouts.app')

@section('title', 'Create Bill')

@section('content')
    <div class="container">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h4 class="mb-3"><i class="fas fa-plus-circle"></i> Create Bill</h4>
            <a href="{{ route('bills.index') }}" class="btn btn-sm btn-back">
                <i class="fas fa-arrow-left"></i> Cancel & Back
            </a>
        </div>

        <!-- Include Alerts -->
        @include('components.alerts')

        <!-- Sale Type Highlight -->
        @if ($isShowroomUser || $isVanUser)
            <div class="alert {{ $isShowroomUser ? 'alert-primary' : 'alert-success' }}">
                <strong>Sale Type:</strong>
                {{ $isShowroomUser ? 'Showroom Sale & Bill category will be automatically applied to Showroom Sales.' : 'Van Sale & Bill category will be automatically applied to Van Sales.' }}
            </div>
        @else
            <div class="alert alert-warning">
                <strong>Sale Type:</strong> Please select the category for this bill.
            </div>
        @endif

        <!-- Create Bill Form -->
        <div class="card">
            <div class="card-header card-header-custom">
                <i class="fas fa-file-invoice"></i> Bill Details
            </div>
            <div class="card-body">
                <form action="{{ route('bills.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="bill_number" class="form-label"><i class="fas fa-file-invoice"></i> Bill Number</label>
                        <input type="text" name="bill_number" id="bill_number" class="form-control"
                            placeholder="Enter Bill Number" required>
                        @error('bill_number')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="customer_id" class="form-label"><i class="fas fa-user"></i> Customer</label>
                        <select name="customer_id" id="customer_id" class="form-control" required>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Category Selection -->
                    @if (!$isShowroomUser && !$isVanUser)
                        <div class="mb-3">
                            <label for="category" class="form-label"><i class="fas fa-tags"></i> Category</label>
                            <select name="category" id="category" class="form-control" required>
                                <option value="0">Showroom Sale</option>
                                <option value="1">Van Sale</option>
                            </select>
                            @error('category')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    @endif

                    <div class="mb-3">
                        <label><b>First Item</b></label>
                        <div id="items">
                            <div class="item mb-3">
                                <input type="text" class="form-control mb-2" name="items[0][item_name]"
                                    placeholder="Item Name" required>
                                <input type="number" class="form-control mb-2 item-quantity" name="items[0][item_quantity]"
                                    placeholder="Quantity" required>
                                <input type="number" step="0.01" class="form-control mb-2 item-price"
                                    name="items[0][item_price]" placeholder="Price" required>
                                <input type="number" step="0.01" class="form-control mb-2 item-total-price"
                                    name="items[0][total_price]" placeholder="Total Price" readonly>
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary" id="addItem"><i class="fas fa-plus-circle"></i>
                            Add more items</button>
                    </div>
                    <div class="mb-3">
                        <label for="total_price" class="form-label"><i class="fas fa-dollar-sign"></i> Total Price</label>
                        <input type="number" step="0.01" name="total_price" id="total_price" class="form-control"
                            placeholder="Enter Total Price" readonly>
                        @error('total_price')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <!-- Type Fields -->
                    <div class="mb-3">
                        <label for="type" class="form-label"><i class="fas fa-calendar-alt"></i> Type</label>
                        <select name="type" id="type" class="form-control" required>
                            <option value="1">Daily</option>
                            <option value="2">Weekly</option>
                            <option value="3">Monthly</option>
                        </select>
                        @error('type')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="advance_payment" class="form-label"><i class="fas fa-dollar-sign"></i> Advance
                            Payment</label>
                        <input type="number" step="0.01" name="advance_payment" id="advance_payment"
                            class="form-control" placeholder="Enter Advance Payment" required>
                        @error('advance_payment')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="installments" class="form-label"><i class="fas fa-list-ol"></i> Installments</label>
                        <input type="number" name="installments" id="installments" class="form-control"
                            placeholder="Enter Number of Installments" required>
                        @error('installments')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="payment_type" class="form-label"><i class="fas fa-money-check-alt"></i> Payment
                            Type</label>
                        <select name="payment_type" id="payment_type" class="form-control" required>
                            <option value="cash" selected>Cash</option>
                            <option value="card">Card</option>
                            <option value="online">Online</option>
                        </select>
                        @error('payment_type')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="balance" class="form-label"><i class="fas fa-dollar-sign"></i> Balance</label>
                        <input type="number" step="0.01" name="balance" id="balance" class="form-control"
                            placeholder="Enter Balance" readonly>
                        @error('balance')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="next_payment" class="form-label"><i class="fas fa-dollar-sign"></i> Next
                            Payment</label>
                        <input type="number" step="0.01" name="next_payment" id="next_payment" class="form-control"
                            placeholder="Enter Next Payment Amount" readonly>
                        @error('next_payment')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Automatically Generated Next Bill Dates -->
                    <div class="mb-3">
                        <label for="next_bill_dates" class="form-label"><i class="fas fa-calendar-day"></i> Next Bill
                            Dates</label>
                        <div id="bill-dates"></div>
                    </div>

                    <!-- Guarantor Information -->
                    <div class="mb-3">
                        <label for="guarantor_name" class="form-label"><i class="fas fa-user-shield"></i> Guarantor
                            Name</label>
                        <input type="text" name="guarantor_name" id="guarantor_name" class="form-control"
                            placeholder="Enter Guarantor Name">
                        @error('guarantor_name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="guarantor_mobile" class="form-label"><i class="fas fa-phone"></i> Guarantor
                            Mobile</label>
                        <input type="text" name="guarantor_mobile" id="guarantor_mobile" class="form-control"
                            placeholder="Enter Guarantor Mobile">
                        @error('guarantor_mobile')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="guarantor_nic" class="form-label"><i class="fas fa-id-card"></i> Guarantor
                            NIC</label>
                        <input type="text" name="guarantor_nic" id="guarantor_nic" class="form-control"
                            placeholder="Enter Guarantor NIC">
                        @error('guarantor_nic')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-save">
                        <i class="fas fa-check-circle"></i> Create & Save
                    </button>
                    <a href="{{ route('bills.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times-circle"></i> Cancel
                    </a>
                </form>
            </div>
        </div>
    </div>
    <script>
        function calculateTotals() {
            let totalPrice = 0;

            document.querySelectorAll('.item').forEach((item) => {
                const quantity = parseFloat(item.querySelector('.item-quantity').value) || 0;
                const price = parseFloat(item.querySelector('.item-price').value) || 0;
                const total = quantity * price;

                item.querySelector('.item-total-price').value = total.toFixed(2);
                totalPrice += total;
            });

            document.getElementById('total_price').value = totalPrice.toFixed(2);

            const advancePayment = parseFloat(document.getElementById('advance_payment').value) || 0;
            const balance = totalPrice - advancePayment;
            document.getElementById('balance').value = balance.toFixed(2);

            const installments = parseInt(document.getElementById('installments').value) || 1;
            const nextPayment = balance / installments;
            document.getElementById('next_payment').value = nextPayment.toFixed(2);

            generateBillDates();
        }

        function generateBillDates() {
            const billDatesContainer = document.getElementById('bill-dates');

            // Store current user-modified dates
            const existingDates = Array.from(billDatesContainer.querySelectorAll('input')).map(input => input.value);

            const type = parseInt(document.getElementById('type').value);
            const installments = parseInt(document.getElementById('installments').value) || 1;
            const today = new Date();

            // Clear the container for regeneration
            billDatesContainer.innerHTML = '';

            for (let i = 0; i < installments; i++) {
                const nextDate = new Date(today);

                // Calculate the next date based on the payment type
                if (type === 1) {
                    nextDate.setDate(nextDate.getDate() + i + 1); // Daily
                } else if (type === 2) {
                    nextDate.setDate(nextDate.getDate() + (i + 1) * 7); // Weekly
                } else if (type === 3) {
                    nextDate.setMonth(nextDate.getMonth() + (i + 1)); // Monthly
                }

                const formattedDate = nextDate.toISOString().split('T')[0];

                // Preserve user-modified dates if they exist
                const userModifiedDate = existingDates[i] || formattedDate;

                // Create the input field
                const input = document.createElement('input');
                input.type = 'date';
                input.name = `bill_dates[${i}]`;
                input.value = userModifiedDate;
                input.classList.add('form-control', 'mb-2');

                // Append the input to the container
                billDatesContainer.appendChild(input);
            }
        }

        document.addEventListener('input', calculateTotals);
        document.getElementById('addItem').addEventListener('click', function() {
            const items = document.getElementById('items');
            const index = items.children.length;
            const item = document.createElement('div');
            item.classList.add('item', 'mb-3');
            item.innerHTML = `
                <input type="text" class="form-control mb-2" name="items[${index}][item_name]" placeholder="Item Name" required>
                <input type="number" class="form-control mb-2 item-quantity" name="items[${index}][item_quantity]" placeholder="Quantity" required>
                <input type="number" step="0.01" class="form-control mb-2 item-price" name="items[${index}][item_price]" placeholder="Price" required>
                <input type="number" step="0.01" class="form-control mb-2 item-total-price" name="items[${index}][total_price]" placeholder="Total Price" readonly>
            `;
            items.appendChild(item);
        });
    </script>
@endsection
