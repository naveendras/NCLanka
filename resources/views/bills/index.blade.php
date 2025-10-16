@extends('layouts.app')

@section('title', 'All Bills')

@section('content')
    <div class="container">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h4 class="mb-3"><i class="fas fa-file-invoice"></i> Bills</h4>
            <a href="{{ route('bills.create') }}" class="btn btn-sm btn-create">
                <i class="fas fa-plus"></i> Create Bill
            </a>
        </div>

        <!-- Include Alerts -->
        @include('components.alerts')

        <!-- Filter and Applied Filters Section -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <i class="fas fa-filter"></i> Filter Bills
            </div>
            <div class="card-body">
                <form action="{{ route('bills.index') }}" method="GET">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="customer_name" class="form-label">Customer Name</label>
                            <input type="text" name="customer_name" id="customer_name" class="form-control"
                                value="{{ request('customer_name') }}" placeholder="Enter customer name">
                        </div>
                        <div class="col-md-3">
                            <label for="customer_nic" class="form-label">Customer NIC</label>
                            <input type="text" name="customer_nic" id="customer_nic" class="form-control"
                                value="{{ request('customer_nic') }}" placeholder="Enter customer NIC">
                        </div>
                        <div class="col-md-3">
                            <label for="customer_mobile" class="form-label">Customer Mobile</label>
                            <input type="text" name="customer_mobile" id="customer_mobile" class="form-control"
                                value="{{ request('customer_mobile') }}" placeholder="Enter customer mobile">
                        </div>
                        <div class="col-md-3">
                            <label for="bill_number" class="form-label">Bill Number</label>
                            <input type="text" name="bill_number" id="bill_number" class="form-control"
                                value="{{ request('bill_number') }}" placeholder="Enter bill number">
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12 d-flex justify-content-between align-items-center">
                            <div>
                                <!-- Applied Filters Display -->
                                @if (request()->filled('customer_name') ||
                                        request()->filled('customer_nic') ||
                                        request()->filled('customer_mobile') ||
                                        request()->filled('bill_number'))
                                    <div>
                                        <span class="badge bg-danger me-1">Filters Applied:</span>
                                        @if (request()->filled('customer_name'))
                                            <span class="badge bg-danger">Customer Name:
                                                {{ request('customer_name') }}</span>
                                        @endif
                                        @if (request()->filled('customer_nic'))
                                            <span class="badge bg-danger">Customer NIC: {{ request('customer_nic') }}</span>
                                        @endif
                                        @if (request()->filled('customer_mobile'))
                                            <span class="badge bg-danger">Customer Mobile:
                                                {{ request('customer_mobile') }}</span>
                                        @endif
                                        @if (request()->filled('bill_number'))
                                            <span class="badge bg-danger">Bill Number: {{ request('bill_number') }}</span>
                                        @endif
                                    </div>
                                @endif
                            </div>
                            <div>
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="fas fa-search"></i> Apply Filters
                                </button>
                                <a href="{{ route('bills.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Reset
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Bills Table -->
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="table-header">Bill Number</th>
                        <th class="table-header"><i class="fas fa-user"></i> Customer</th>
                        <th class="table-header"><i class="fas fa-dollar-sign"></i> Total Price</th>
                        <th class="table-header"><i class="fas fa-dollar-sign"></i> Advance Payment</th>
                        <th class="table-header"><i class="fas fa-dollar-sign"></i> Balance</th>
                        <th class="table-header">Items</th>
                        <th class="table-header text-end"><i class="fas fa-tools"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bills as $bill)
                        <tr>
                            <td><b
                                    class="{{ $bill->category == 0 ? 'text-primary' : 'text-success' }}">{{ $bill->bill_number }}</b>
                            </td>
                            <td>{{ $bill->customer->name }}</td>
                            <td>{{ number_format($bill->total_price, 2) }}</td>
                            <td>{{ number_format($bill->advance_payment, 2) }}</td>
                            <td>{{ number_format($bill->balance, 2) }}</td>
                            <td>
                                <span class="badge bg-info" data-bs-toggle="tooltip" data-bs-placement="top"
                                    title="{{ $bill->items->pluck('item_name')->join(', ') }}">
                                    {{ $bill->items->count() }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('bills.paymentPage', $bill) }}" class="btn btn-sm btn-success">
                                    <i class="fas fa-money-bill-alt"></i> Pay Now
                                </a>
                                <a href="{{ route('bills.show', $bill) }}" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="{{ route('bills.edit', $bill) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('bills.destroy', $bill) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No bills found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Links -->
        <div class="d-flex justify-content-center mt-4">
            {{ $bills->appends(request()->all())->links() }}
        </div>

    </div>

    <!-- Tooltip Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            tooltipTriggerList.forEach(function(tooltipTriggerEl) {
                new bootstrap.Tooltip(tooltipTriggerEl)
            })
        });
    </script>
@endsection
