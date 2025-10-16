@extends('layouts.app')

@section('title', 'All Bills Details')

@section('content')
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
            <h4><i class="fas fa-list-alt"></i> All Bills</h4>
            <div class="d-flex flex-column flex-sm-row gap-2">
                <a href="{{ route('reports.allBillsExport', request()->all()) }}"
                    class="btn btn-sm btn-create w-200 w-sm-auto">
                    <i class="fas fa-download"></i> Export Data to CSV
                </a>
            </div>
        </div>

        <!-- Filter Form -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <i class="fas fa-filter"></i> Filter Bills
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('reports.allBills') }}">
                    <div class="row g-3">

                        <div class="col-md-3">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" name="start_date" id="start_date" class="form-control"
                                value="{{ request('start_date') }}">
                        </div>
                        <div class="col-md-3">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="date" name="end_date" id="end_date" class="form-control"
                                value="{{ request('end_date') }}">
                        </div>
                        <div class="col-md-3">
                            <label for="user_id" class="form-label">User</label>
                            <select name="user_id" id="user_id" class="form-select">
                                <option value="">-- All Users --</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" @selected(request('user_id') == $user->id)>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="type" class="form-label">Payment Method</label>
                            <select name="type" id="type" class="form-select">
                                <option value="">-- All Types --</option>
                                @foreach ($types as $t)
                                    <option value="{{ $t }}" @selected(request('type') == $t)>
                                        {{ ucfirst($t) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="category" class="form-label">Sale Type</label>
                            <select name="category" id="category" class="form-select">
                                <option value="">-- All Types --</option>
                                <option value="0" @selected(request('category') === '0')>Showroom Sale</option>
                                <option value="1" @selected(request('category') === '1')>Van Sale</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="bill" class="form-label">Bill</label>
                            <input type="text" name="bill" id="bill" class="form-control"
                                value="{{ request('bill') }}" placeholder="Enter bill number">
                        </div>
                    </div>
                    <div class="mt-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Apply Filters</button>
                        <a href="{{ route('reports.allBills') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Filtered summary info -->
        @if (request()->anyFilled(['start_date', 'end_date', 'user_id', 'type', 'category', 'bill']))
            <div class="mb-3">
                <span class="badge bg-info">Filters:</span>
                @if (request('start_date'))
                    <span class="badge bg-secondary">Start Date: {{ request('start_date') }}</span>
                @endif
                @if (request('end_date'))
                    <span class="badge bg-secondary">End Date: {{ request('end_date') }}</span>
                @endif
                @if (request('user_id'))
                    <span class="badge bg-secondary">
                        User: {{ $users->firstWhere('id', request('user_id'))->name ?? 'Unknown' }}
                    </span>
                @endif
                @if (request('type'))
                    <span class="badge bg-secondary">Payment Method : {{ ucfirst(request('type')) }}</span>
                @endif
                @if (request()->filled('category'))
                    <span class="badge bg-secondary">
                        Sale Type: {{ request('category') == 0 ? 'Showroom Sale' : 'Van Sale' }}
                    </span>
                @endif
                @if (request('bill'))
                    <span class="badge bg-secondary">Bill: {{ request('bill') }}</span>
                @endif
            </div>
        @endif

        <!-- Data Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Bill No</th>
                        <th>Sale Type</th>
                        <th>Customer</th>
                        <th>Total Price</th>
                        <th>Advance Payment</th>
                        <th>Balance</th>
                        <th>Payment Method</th>
                        <th>Installment</th>
                        <th>Date</th>
                        <th>User</th>
                        <th>Items</th>
                        <th>Payments Made</th>
                        <th>Payment Schedule</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $grandTotal = 0;
                        $grandAdvance = 0;
                        $grandBalance = 0;
                    @endphp
                    @forelse($bills as $bill)
                        @php
                            $grandTotal += $bill->total_price;
                            $grandAdvance += $bill->advance_payment;
                            $grandBalance += $bill->balance;
                        @endphp
                        <tr>
                            <td>
                                <b><a href="{{ route('bills.show', $bill->id) }}"
                                        class="text-reset text-decoration-none">{{ $bill->bill_number }}</a></b>
                            </td>
                            <td>
                                @if ($bill->category === 0 || $bill->category === '0')
                                    <span class="badge bg-primary">Showroom Sale</span>
                                @elseif($bill->category === 1 || $bill->category === '1')
                                    <span class="badge bg-success">Van Sale</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $bill->customer->name ?? '-' }}</td>
                            <td>{{ number_format($bill->total_price, 2) }}</td>
                            <td>{{ number_format($bill->advance_payment, 2) }}</td>
                            <td>{{ number_format($bill->balance, 2) }}</td>
                            <td>{{ ucfirst($bill->payment_type ?? '-') }}</td>
                            <td>
                                {{ number_format($bill->installment_payment, 2) }} x {{ $bill->installments }}
                            </td>
                            <td>{{ $bill->created_at->format('Y-m-d') }}</td>
                            <td>{{ $bill->user->name ?? '-' }}</td>
                            <td>
                                @if ($bill->items->isNotEmpty())
                                    <ul class="mb-0 ps-3">
                                        @foreach ($bill->items as $item)
                                            <li>{{ $item->item_name }} ({{ $item->item_quantity }} x
                                                {{ number_format($item->item_price, 2) }})</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-muted">No Items</span>
                                @endif
                            </td>
                            <td>
                                @if ($bill->collections->isNotEmpty())
                                    <ul class="mb-0 ps-3">
                                        @foreach ($bill->collections as $collection)
                                            <li>
                                                {{ number_format($collection->payment, 2) }}
                                                ({{ ucfirst($collection->type) }})
                                                - {{ $collection->date }} by
                                                {{ $collection->user->name ?? '' }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-muted">No Payments</span>
                                @endif
                            </td>
                            <td>
                                @if ($bill->paymentSchedules->isNotEmpty())
                                    <ul class="mb-0 ps-3">
                                        @foreach ($bill->paymentSchedules as $ps)
                                            <li>{{ $ps->payment_date }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-muted">No Schedule</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="14" class="text-center text-muted">No bills found for selected filters.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="fw-bold">
                        <td colspan="3" class="text-end">Total:</td>
                        <td>{{ number_format($grandTotal, 2) }}</td>
                        <td>{{ number_format($grandAdvance, 2) }}</td>
                        <td>{{ number_format($grandBalance, 2) }}</td>
                        <td colspan="8"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        @media (max-width: 767.98px) {
            .table-responsive {
                font-size: 0.96rem;
            }

            .table th,
            .table td {
                padding: 0.5rem;
            }
        }
    </style>
@endpush
