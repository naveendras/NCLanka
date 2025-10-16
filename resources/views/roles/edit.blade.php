@extends('layouts.app')

@section('title', 'Update Role')

@section('content')
    <div class="container">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h4 class="mb-3"><i class="fas fa-edit"></i> Edit Role</h4>
            <a href="{{ route('roles.index') }}" class="btn btn-sm btn-back">
                <i class="fas fa-arrow-left"></i> Cancel & Back
            </a>
        </div>

        <!-- Include Alerts -->
        @include('components.alerts')

        <!-- Edit Role Form -->
        <div class="card">
            <div class="card-header card-header-custom">
                <i class="fas fa-user-tag"></i> Edit Role Details
            </div>
            <div class="card-body">
                <form action="{{ route('roles.update', $role) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Role Name -->
                    <div class="mb-3">
                        <label for="name" class="form-label"><i class="fas fa-tag"></i> Role Name</label>
                        <input type="text" name="name" id="name" class="form-control"
                            value="{{ $role->name }}" placeholder="Enter role name" required>
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Permissions Checkbox -->
                    <div class="mb-3">
                        <label for="permissions" class="form-label"><i class="fas fa-key"></i> Assign Permissions</label>
                        <div class="form-check-group">
                            @foreach ($permissions as $permission)
                                <div class="form-check">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                        id="permission-{{ $permission->id }}" class="form-check-input"
                                        @if ($role->permissions->contains($permission->id)) checked @endif>
                                    <label class="form-check-label" for="permission-{{ $permission->id }}">
                                        {{ $permission->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @error('permissions')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Submit Buttons -->
                    <button type="submit" class="btn btn-update">
                        <i class="fas fa-save"></i> Update & Save
                    </button>
                    <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times-circle"></i> Cancel
                    </a>
                </form>
            </div>
        </div>
    </div>
@endsection
