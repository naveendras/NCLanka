@extends('layouts.app')

@section('title', 'Make Payment')

@section('content')
    <div class="container">
        <h4 class="mb-4"><i class="fas fa-money-bill-alt"></i> Make a Payment for <i class="text-success">{{ $bill->customer->name }}</i></h4>

        @include('components.alerts')

        <form action="{{ route('bills.processPayment') }}" method="POST">
            @csrf
            <div class="form-group mb-3">
                <label for="bill_number" class="form-label"><i class="fas fa-file-invoice"></i> Bill Number</label>
                <p class="form-control">{{ $billNumber }}</p>
                <input type="hidden" name="bill_number" id="bill_number" class="form-control"
                    value="{{ $billNumber ?? old('bill_number') }}" placeholder="Enter Bill Number" required>
                @error('bill_number')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="form-group mb-3">
                <label for="payment"><i class="fas fa-dollar-sign"></i> Payment Amount (Due amount : Rs.{{ $bill->next_payment }})</label>
                <input type="number" step="0.01" name="payment" id="payment" class="form-control"
                    placeholder="Enter Payment Amount" required>
                @error('payment')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="type" class="form-label"><i class="fas fa-money-check-alt"></i> Type</label>
                <select name="type" id="type" class="form-control" required>
                    <option value="cash" selected>Cash</option>
                    <option value="card">Card</option>
                    <option value="online">Online</option>
                </select>
                @error('type')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="form-group mb-3">
                <label for="date" class="form-label"><i class="fas fa-calendar-day"></i> Date</label>
                <input type="hidden" name="date" id="date" class="form-control" value="{{ date('Y-m-d') }}"
                    required>
                <p class="form-control">{{ date('Y-m-d') }}</p>
                @error('date')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-check-circle"></i> Submit Payment
            </button>
        </form>
    </div>
@endsection
