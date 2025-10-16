@extends('layouts.app')

@section('title', 'Update User')

@section('content')
    <div class="container">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h4 class="mb-3"><i class="fas fa-edit"></i> Edit User</h4>
            <a href="{{ route('users.index') }}" class="btn btn-sm btn-back">
                <i class="fas fa-arrow-left"></i> Cancel & Back
            </a>
        </div>

        <!-- Include Alerts -->
        @include('components.alerts')

        <!-- Edit User Form -->
        <div class="card">
            <div class="card-header card-header-custom">
                <i class="fas fa-user-edit"></i> Edit User Details
            </div>
            <div class="card-body">
                <form action="{{ route('users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- User Name -->
                    <div class="mb-3">
                        <label for="name" class="form-label"><i class="fas fa-user"></i> Full Name</label>
                        <input type="text" name="name" id="name" class="form-control"
                               value="{{ $user->name }}" placeholder="Enter full name" required>
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- User Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label"><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" name="email" id="email" class="form-control"
                               value="{{ $user->email }}" placeholder="Enter email" required>
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Assign Roles -->
                    <div class="mb-3">
                        <label for="roles" class="form-label"><i class="fas fa-user-tag"></i> Assign Roles</label>
                        <div class="form-check-group">
                            @foreach ($roles as $role)
                                @if ($role->name !== 'Admin' || auth()->user()->hasRole('Admin'))
                                    <div class="form-check">
                                        <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                                               id="role-{{ $role->id }}" class="form-check-input"
                                               @if ($user->roles->contains($role->id)) checked @endif>
                                        <label class="form-check-label" for="role-{{ $role->id }}">
                                            {{ $role->name }}
                                        </label>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                        @error('roles')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Submit Buttons -->
                    <button type="submit" class="btn btn-update">
                        <i class="fas fa-save"></i> Update & Save
                    </button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times-circle"></i> Cancel
                    </a>
                </form>
            </div>
        </div>
    </div>
@endsection
