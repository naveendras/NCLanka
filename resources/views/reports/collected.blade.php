@extends('layouts.app')

@section('title', 'Collected Details Summary Report')

@section('content')
    <div class="container">
        <!-- Page Header -->
        <div
            class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center flex-wrap gap-2 mb-4">
            <h4 class="mb-2 mb-md-0"><i class="fas fa-money-bill-wave-alt"></i> Collected Details Summary</h4>
            <div class="d-flex flex-column flex-sm-row gap-2">
                <a href="{{ route('reports.printCollected', request()->all()) }}"
                    class="btn btn-secondary btn-sm w-200 w-sm-auto">
                    <i class="fas fa-print"></i> Print
                </a>
                <a href="{{ route('reports.exportCollected', request()->all()) }}"
                    class="btn btn-sm btn-create w-200 w-sm-auto">
                    <i class="fas fa-download"></i> Export Data to CSV
                </a>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <i class="fas fa-filter"></i> Filter Collected Details
            </div>
            <div class="card-body">
                <form action="{{ route('reports.collected') }}" method="GET">
                    <div class="row g-3">
                        <!-- Date Filters -->
                        <div class="col-12 col-md-3">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" name="start_date" id="start_date" class="form-control"
                                value="{{ $startDate }}">
                        </div>
                        <div class="col-12 col-md-3">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="date" name="end_date" id="end_date" class="form-control"
                                value="{{ $endDate }}">
                        </div>

                        <!-- Search Filters -->
                        <div class="col-12 col-md-3">
                            <label for="customer_name" class="form-label">Customer Name</label>
                            <input type="text" name="customer_name" id="customer_name" class="form-control"
                                value="{{ request('customer_name') }}" placeholder="Enter customer name">
                        </div>
                        <div class="col-12 col-md-3">
                            <label for="bill_number" class="form-label">Bill Number</label>
                            <input type="text" name="bill_number" id="bill_number" class="form-control"
                                value="{{ request('bill_number') }}" placeholder="Enter bill number">
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div
                            class="col-12 d-flex flex-column flex-md-row justify-content-between align-items-stretch gap-2">
                            <div class="mb-2 mb-md-0">
                                @if (request()->filled('start_date'))
                                    <span class="badge bg-secondary mb-1 mb-md-0">Start Date:
                                        {{ request('start_date') }}</span>
                                @endif
                                @if (request()->filled('end_date'))
                                    <span class="badge bg-secondary mb-1 mb-md-0">End Date: {{ request('end_date') }}</span>
                                @endif
                                @if (request()->filled('customer_name') || request()->filled('bill_number'))
                                    <span class="badge bg-danger me-1">Filters Applied:</span>
                                    @if (request()->filled('customer_name'))
                                        <span class="badge bg-danger">Customer Name: {{ request('customer_name') }}</span>
                                    @endif
                                    @if (request()->filled('bill_number'))
                                        <span class="badge bg-danger">Bill Number: {{ request('bill_number') }}</span>
                                    @endif
                                @endif
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary w-200 w-md-auto">
                                    <i class="fas fa-search"></i> Apply Filters
                                </button>
                                <a href="{{ route('reports.collected') }}" class="btn btn-secondary w-200 w-md-auto">
                                    <i class="fas fa-times"></i> Reset
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Collections Table -->
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="table-header">
                            <a href="{{ route('reports.collected', array_merge(request()->all(), ['sort_by' => 'bill_number', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}"
                                class="text-decoration-none text-dark">
                                Bill Number <i class="fas fa-sort"></i>
                            </a>
                        </th>
                        <th class="table-header"><i class="fas fa-user"></i> Customer</th>
                        <th class="table-header"><i class="fas fa-phone"></i> Mobile</th>
                        <th class="table-header"><i class="fas fa-dollar-sign"></i> Amount</th>
                        <th class="table-header"><i class="fas fa-calendar-day"></i> Date</th>
                        <th class="table-header"><i class="fas fa-dollar-sign"></i> Total Price</th>
                        <th class="table-header"><i class="fas fa-dollar-sign"></i> Balance</th>
                        <th class="table-header"><i class="fas fa-calendar-day"></i> Next Date</th>
                        <th class="table-header"><i class="fas fa-money-bill-wave-alt"></i> Next Amount</th>
                        <th class="table-header text-end"><i class="fas fa-users"></i> User</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($collections as $collection)
                        <tr>
                            <td><b class="{{ $collection->bill->category == 0 ? 'text-primary' : 'text-success' }}">
                                    <a href="{{ route('bills.show', $collection->bill->id) }}"
                                        class="text-decoration-none text-reset">
                                        {{ $collection->bill->bill_number }}
                                    </a>
                                </b>
                            </td>
                            <td>
                                <b><a href="{{ route('customers.show', $collection->bill->customer->id) }}"
                                        class="text-decoration-none text-reset">
                                        {{ $collection->bill->customer->name }}
                                    </a></b>
                            </td>
                            <td>{{ $collection->bill->customer->mobile ?? 'N/A' }}</td>
                            <td>
                                <span class="{{ $collection->bill->category == 0 ? 'text-primary' : 'text-success' }}">
                                    {{ number_format($collection->payment, 2) }}
                                </span>
                            </td>
                            <td>{{ $collection->date }}</td>
                            <td>{{ number_format($collection->bill->total_price, 2) }}</td>
                            <td>{{ number_format($collection->bill->balance, 2) }}</td>
                            <td>{{ $collection->bill->next_bill ?? 'N/A' }}</td>
                            <td>{{ number_format($collection->bill->next_payment, 2) }}</td>
                            <td>{{ $collection->user->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted">No collections found for the selected filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Links -->
        <div class="d-flex justify-content-center mt-4">
            {{ $collections->appends(request()->all())->links() }}
        </div>
    </div>

    <style>
        /* Responsive tweaks for smaller screens */
        @media (max-width: 767.98px) {
            .table-responsive {
                font-size: 0.95rem;
            }

            .table thead {
                display: none;
            }

            .table tbody tr {
                display: block;
                margin-bottom: 1rem;
                border-bottom: 2px solid #dee2e6;
            }

            .table tbody td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: .5rem 0;
                border: none;
            }

            .table tbody td:before {
                content: attr(data-label);
                flex-basis: 45%;
                font-weight: 600;
                color: #495057;
                text-align: left;
            }

            .table tbody td:last-child {
                justify-content: flex-end;
            }
        }
    </style>
    <script>
        // Add data-label attribute for mobile table view
        document.addEventListener('DOMContentLoaded', function() {
            if (window.innerWidth < 768) {
                const headers = Array.from(document.querySelectorAll('.table thead th')).map(th => th.innerText
                    .trim());
                document.querySelectorAll('.table tbody tr').forEach(tr => {
                    tr.querySelectorAll('td').forEach((td, i) => {
                        td.setAttribute('data-label', headers[i] || '');
                    });
                });
            }
        });
    </script>
@endsection
