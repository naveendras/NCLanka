@extends('layouts.app')

@section('title', 'All Customers')

@section('content')
    <div class="container">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h4 class="mb-3"><i class="fas fa-users"></i> Customers</h4>
            <a href="{{ route('customers.create') }}" class="btn btn-sm btn-create">
                <i class="fas fa-plus"></i> Add New Customer
            </a>
        </div>

        <!-- Include Alerts -->
        @include('components.alerts')

        <!-- Filters Collapse Button (Only on Mobile) -->
        <div class="mb-3 d-md-none">
            <button class="btn btn-outline-primary w-100 d-flex justify-content-between align-items-center" type="button"
                data-bs-toggle="collapse" data-bs-target="#filtersCollapse" aria-expanded="false"
                aria-controls="filtersCollapse">
                <i class="fas fa-filter"></i> View Filter Options
                <i class="fas fa-chevron-down"></i>
            </button>
        </div>

        <!-- Filters Form -->
        <div id="filtersCollapse" class="collapse d-md-block">
            <form action="{{ route('customers.index') }}" method="GET" class="mb-4">
                <div class="row g-2 align-items-end">
                    <!-- Search Field -->
                    <div class="col-12 col-md-6">
                        <label for="search" class="form-label"><i class="fas fa-search"></i> Search</label>
                        <div class="input-group">
                            <input type="text" name="search" id="search" class="form-control"
                                placeholder="Search Customers..." value="{{ request('search') }}" autocomplete="off">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>
                        <div id="suggestions" class="list-group mt-2 d-none"></div>
                    </div>

                    <!-- Show "Clear" Button Only If Filters Exist -->
                    @if (request()->has('search') || request()->has('start_date') || request()->has('end_date'))
                        <div class="col-12 col-md-3 d-flex flex-column flex-md-row align-items-start">
                            <a href="{{ route('customers.index') }}" class="btn btn-outline-danger w-100 w-md-auto">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        </div>
                    @endif
                </div>
            </form>
        </div>

        <!-- Filter Details -->
        @if (request('search') || request('start_date') || request('end_date'))
            <div class="mb-4">
                <p><strong>Active Filters:</strong></p>
                <ul class="list-inline">
                    @if (request('search'))
                        <li class="list-inline-item">
                            <span class="badge bg-info text-white">Search: "{{ request('search') }}"</span>
                        </li>
                    @endif
                    @if (request('start_date'))
                        <li class="list-inline-item">
                            <span class="badge bg-secondary text-white">Start Date: {{ request('start_date') }}</span>
                        </li>
                    @endif
                    @if (request('end_date'))
                        <li class="list-inline-item">
                            <span class="badge bg-secondary text-white">End Date: {{ request('end_date') }}</span>
                        </li>
                    @endif
                </ul>
            </div>
        @endif

        <!-- Customers Table -->
        <div class="table-responsive">
            <table class="table table-hover align-middle d-none d-md-table">
                <!-- Desktop Table Headers -->
                <thead>
                    <tr>
                        <th class="table-header">ID</th>
                        <th class="table-header"><i class="fas fa-user"></i> Name</th>
                        <th class="table-header"><i class="fas fa-phone"></i> Mobile</th>
                        <th class="table-header"><i class="fas fa-home"></i> Home Town</th>
                        <th class="table-header"><i class="fas fa-check-circle"></i> Category</th>
                        <th class="table-header text-end"><i class="fas fa-tools"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                        <tr>
                            <td>{{ $customer->id }}</td>
                            <td><b
                                    class="{{ $customer->category == 0 ? 'text-primary' : 'text-success' }}">{{ $customer->name }}</b>
                            </td>
                            <td>{{ $customer->mobile }}</td>
                            <td>{{ $customer->hometownValue ? $customer->hometownValue->value : 'N/A' }}</td>
                            <td><span
                                    class="badge {{ $customer->category == 0 ? 'bg-primary' : 'bg-success' }} text-white">{{ $customer->category == 0 ? 'Showroom Sale' : 'Van Sale' }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('bills.create', ['customer_id' => $customer->id]) }}"
                                    class="btn btn-sm btn-success">
                                    <i class="fas fa-file-invoice"></i> Add New Bill
                                </a>
                                <a href="{{ route('customers.show', $customer) }}" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">No customers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Mobile-Friendly List -->
            <div class="d-md-none">
                @forelse ($customers as $customer)
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">{{ $customer->name }}</h5>
                            <p class="card-text">
                                <strong>ID:</strong> {{ $customer->id }}<br>
                                <strong>Mobile:</strong> {{ $customer->mobile }}<br>
                                <strong>Home Town:</strong>
                                {{ $customer->hometownValue ? $customer->hometownValue->value : 'N/A' }}
                            </p>
                            <div class="text-end">
                                <a href="{{ route('bills.create', ['customer_id' => $customer->id]) }}"
                                    class="btn btn-sm btn-success">
                                    <i class="fas fa-file-invoice"></i> Add New Bill
                                </a>
                                <a href="{{ route('customers.show', $customer) }}" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted">No customers found.</div>
                @endforelse
            </div>
        </div>

        <!-- Pagination Links -->
        <div class="d-flex justify-content-center mt-4">
            {{ $customers->appends(request()->all())->links() }}
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('search');
            const suggestionsContainer = document.getElementById('suggestions');

            searchInput.addEventListener('input', function() {
                const query = this.value.trim();

                if (query.length >= 2) { // Fetch suggestions only if the query has at least 2 characters
                    fetchSuggestions(query);
                } else {
                    suggestionsContainer.style.display =
                        'none'; // Hide suggestions if the query is too short
                }
            });

            function fetchSuggestions(query) {
                fetch(`{{ route('customers.suggestions') }}?query=${query}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.length > 0) {
                            const suggestionsHtml = data.map(customer => `
                            <a href="#" class="list-group-item list-group-item-action" data-name="${customer.name}">
                                ${customer.name} (${customer.mobile})
                            </a>
                        `).join('');

                            suggestionsContainer.innerHTML = suggestionsHtml;
                            suggestionsContainer.style.display = 'block';
                        } else {
                            suggestionsContainer.style.display = 'none';
                        }
                    });
            }

            // Handle suggestion selection
            suggestionsContainer.addEventListener('click', function(e) {
                if (e.target.classList.contains('list-group-item')) {
                    searchInput.value = e.target.getAttribute('data-name');
                    suggestionsContainer.style.display = 'none';
                }
            });

            // Hide suggestions when clicking outside
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !suggestionsContainer.contains(e.target)) {
                    suggestionsContainer.style.display = 'none';
                }
            });
        });
    </script>
@endpush
