@extends('layouts.app')

@section('title', 'Financial Data Report')

@section('content')
<div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
        <h4><i class="fas fa-list-alt"></i> Financial Report</h4>
        <div class="d-flex flex-column flex-sm-row gap-2">
            <a href="{{ route('reports.printFinancialList', request()->all()) }}"
                class="btn btn-secondary btn-sm w-200 w-sm-auto" target="_blank">
                <i class="fas fa-print"></i> Print
            </a>
            <a href="{{ route('reports.exportFinancialList', request()->all()) }}"
                class="btn btn-sm btn-create w-200 w-sm-auto">
                <i class="fas fa-download"></i> Export Data to CSV
            </a>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <i class="fas fa-filter"></i> Filter Financial Data
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('reports.financialList') }}">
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
                            <option value="{{ $user->id }}" @selected(request('user_id')==$user->id)>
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
                            <option value="{{ $t }}" @selected(request('type')==$t)>
                                {{ ucfirst($t) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="source" class="form-label">Source</label>
                        <select name="source" id="source" class="form-select">
                            <option value="">-- Both --</option>
                            <option value="collection" @selected(request('source')=='collection' )>Collection Only</option>
                            <option value="bill" @selected(request('source')=='bill' )>Bill Only</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="category" class="form-label">Sale Type</label>
                        <select name="category" id="category" class="form-select">
                            <option value="">-- All Types --</option>
                            <option value="0" @selected(request('category')==='0' )>Showroom Sale</option>
                            <option value="1" @selected(request('category')==='1' )>Van Sale</option>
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
                    <a href="{{ route('reports.financialList') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Filtered summary info -->
    @if (request()->anyFilled(['start_date', 'end_date', 'user_id', 'type', 'payment_method', 'bill']))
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
        @if (request('source'))
        <span class="badge bg-secondary">
            Source:
            @if (request('source') == 'collection')
            Collection Only
            @elseif (request('source') == 'bill')
            Bill Only
            @endif
        </span>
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
                    <th>Source</th>
                    <th>Sale Type</th>
                    <th>Bill No</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Payment Method</th>
                    <th>Date</th>
                    <th>User</th>
                </tr>
            </thead>
            <tbody>
                @php $grandTotal = 0; @endphp
                @forelse($allData as $row)
                @php $grandTotal += $row['amount']; @endphp
                <tr>
                    <td>
                        @if ($row['source'] === 'collection')
                        <span class="badge bg-info">Collection</span>
                        @else
                        <span class="badge bg-warning">Bill</span>
                        @endif
                    </td>
                    <td>
                        @if ($row['category'] === 0 || $row['category'] === '0')
                        <span class="badge bg-primary">Showroom Sale</span>
                        @elseif($row['category'] === 1 || $row['category'] === '1')
                        <span class="badge bg-success">Van Sale</span>
                        @else
                        -
                        @endif
                    </td>
                    <td>
                        @if ($row['bill_number'])
                        <b><a href="{{ route('bills.show', $row['bill_id']) }}"
                                class="text-reset text-decoration-none">{{ $row['bill_number'] }}</a></b>
                        @else
                        <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $row['customer_name'] ?? '-' }}</td>
                    <td>{{ number_format($row['amount'], 2) }}</td>
                    <td>{{ ucfirst($row['payment_method'] ?? '-') }}</td>
                    <td>{{ $row['date'] ?? '-' }}</td>
                    <td>{{ $row['user_name'] ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">No data found for selected filters.</td>
                </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="fw-bold">
                    <td colspan="3" class="text-end">Total:</td>
                    <td>{{ number_format($grandTotal, 2) }}</td>
                    <td colspan="3"></td>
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