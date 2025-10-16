@extends('layouts.app')

@section('title', 'Customer')

@section('content')
    <div class="container">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h4 class="mb-3"><i class="fas fa-eye"></i> View Customer</h4>
            <div>
                <a href="{{ route('bills.create', ['customer_id' => $customer->id]) }}" class="btn btn-sm btn-secondary me-2">
                    <i class="fas fa-plus"></i> Create a Bill
                </a>
                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-edit me-2">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('customers.destroy', $customer) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger"
                        onclick="return confirm('Are you sure you want to delete this customer?');">
                        <i class="fas fa-trash-alt"></i> Delete
                    </button>
                </form>
            </div>
        </div>

        <!-- Include Alerts -->
        @include('components.alerts')

        <!-- Customer Details -->
        <div class="card">
            <div class="card-header card-header-custom">
                <i class="fas fa-info-circle"></i> Customer Details
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary"><strong>ID:</strong></div>
                    <div class="col-sm-8">{{ $customer->id }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary"><strong>Name:</strong></div>
                    <div class="col-sm-8">{{ $customer->name }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary"><strong>Category:</strong></div>
                    <div class="col-sm-8">{{ $customer->category === 0 ? 'Showroom Sale' : 'Van Sale' }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary"><strong>Email:</strong></div>
                    <div class="col-sm-8">{{ $customer->email }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary"><strong>Mobile:</strong></div>
                    <div class="col-sm-8">{{ $customer->mobile }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary"><strong>Alternate Contact:</strong></div>
                    <div class="col-sm-8">{{ $customer->mobile_2 }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary"><strong>Address:</strong></div>
                    <div class="col-sm-8">{{ $customer->address }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary"><strong>NIC:</strong></div>
                    <div class="col-sm-8">{{ $customer->nic }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary"><strong>Gender:</strong></div>
                    <div class="col-sm-8">{{ ucfirst($customer->gender) }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary"><strong>Hometown:</strong></div>
                    <div class="col-sm-8">
                        {{ $customer->hometownValue ? $customer->hometownValue->value : 'N/A' }}
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary"><strong>Remark:</strong></div>
                    <div class="col-sm-8">{{ $customer->remark }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary"><strong>Photo:</strong></div>
                    <div class="col-sm-8">
                        @if ($customer->photo)
                            <img src="{{ asset($customer->photo) }}" alt="Customer Photo" class="img-thumbnail"
                                style="max-width: 200px;">
                        @else
                            <span class="text-muted">No photo available</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>

        <!-- Customer Bills -->
        <div class="card mt-4">
            <div class="card-header card-header-custom">
                <i class="fas fa-file-invoice-dollar"></i> Customer Bills
            </div>
            <div class="card-body">
                @if ($customer->bills->isNotEmpty())
                    <ul class="list-group">
                        @foreach ($customer->bills as $bill)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <a href="{{ route('bills.show', $bill->id) }}">
                                    Bill #{{ $bill->bill_number }} - {{ $bill->created_at->format('d M Y') }}
                                </a>
                                <span class="badge bg-primary text-white">
                                    {{ $bill->status ?? 'N/A' }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted">No bills available for this customer.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
