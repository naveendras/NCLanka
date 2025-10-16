@extends('layouts.app')

@section('title', 'Password Reset')

@section('content')
    <div class="container">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h4 class="mb-3"><i class="fas fa-key"></i> Update Password - {{ $user->name }}</h4>
            <a href="{{ route('users.index') }}" class="btn btn-sm btn-back">
                <i class="fas fa-arrow-left"></i> Cancel & Back
            </a>
        </div>

        <!-- Include Alerts -->
        @include('components.alerts')

        <!-- Update Password Form -->
        <div class="card">
            <div class="card-header card-header-custom">
                <i class="fas fa-lock"></i> Change Password of <b>{{ $user->name }}</b>
            </div>
            <div class="card-body">
                <form action="{{ route('users.update-password', $user) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="password" class="form-label"><i class="fas fa-lock"></i> New Password</label>
                        <input type="password" name="password" id="password" class="form-control"
                            placeholder="Enter new password" required>
                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label"><i class="fas fa-lock"></i> Confirm Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="form-control" placeholder="Confirm new password" required>
                        @error('password_confirmation')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-update">
                        <i class="fas fa-save"></i> Update Password
                    </button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times-circle"></i> Cancel
                    </a>
                </form>
            </div>
        </div>
    </div>
@endsection
