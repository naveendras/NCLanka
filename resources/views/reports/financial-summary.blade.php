@extends('layouts.app')

@section('title', 'Financial Summary Report')

@section('content')
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
            <h4><i class="fas fa-chart-line"></i> Financial Summary</h4>
            <a href="{{ route('home') }}" class="btn btn-secondary btn-sm"> <i class="fas fa-home"></i> Back to Home</a>
        </div>

        <!-- Filter Form -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <i class="fas fa-filter"></i> Filter Collections
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('reports.financialSummary') }}">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" name="start_date" id="start_date" class="form-control"
                                value="{{ $startDate ?? \Carbon\Carbon::now()->toDateString() }}">
                        </div>
                        <div class="col-md-3">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="date" name="end_date" id="end_date" class="form-control"
                                value="{{ $endDate ?? \Carbon\Carbon::now()->toDateString() }}">
                        </div>
                        <div class="col-md-3">
                            <label for="user_id" class="form-label">User</label>
                            <select name="user_id" id="user_id" class="form-select">
                                <option value="">-- All Users --</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" @if ($userId == $user->id) selected @endif>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="type" class="form-label">Type</label>
                            <select name="type" id="type" class="form-select">
                                <option value="">-- All Types --</option>
                                @foreach ($types as $t)
                                    <option value="{{ $t }}" @if ($type == $t) selected @endif>
                                        {{ ucfirst($t) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mt-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Apply Filters</button>
                        <a href="{{ route('reports.financialSummary') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Filtered summary info -->
        @if ($startDate || $endDate || $userId || $type)
            <div class="mb-4">
                <span class="badge bg-info">Filters:</span>
                @if ($startDate)
                    <span class="badge bg-secondary">Start Date: {{ $startDate }}</span>
                @endif
                @if ($endDate)
                    <span class="badge bg-secondary">End Date: {{ $endDate }}</span>
                @endif
                @if ($userId)
                    <span class="badge bg-secondary">
                        User: {{ $users->firstWhere('id', $userId)->name ?? 'Unknown' }}
                    </span>
                @endif
                @if ($type)
                    <span class="badge bg-secondary">Type: {{ ucfirst($type) }}</span>
                @endif
            </div>
        @endif

        <div class="row g-3">
            <div class="col-md-3">
                <div class="card border-primary">
                    <div class="card-body">
                        <h6 class="card-title text-primary">Total Advance Payments</h6>
                        <p class="card-text fs-4">{{ number_format($totalAdvance, 2) }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-success">
                    <div class="card-body">
                        <h6 class="card-title text-success">Total Collections</h6>
                        <p class="card-text fs-4">{{ number_format($totalCollections, 2) }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-info">
                    <div class="card-body">
                        <h6 class="card-title text-info">Total (Collections + Advance)</h6>
                        <p class="card-text fs-4">{{ number_format($total, 2) }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-warning">
                    <div class="card-body">
                        <h6 class="card-title text-warning">Total Sales</h6>
                        <p class="card-text fs-4">{{ number_format($totalSales, 2) }}</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
