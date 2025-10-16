@extends('layouts.app')

@section('title', 'Create Role')

@section('content')
    <div class="container">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h4 class="mb-3"><i class="fas fa-plus-circle"></i> Create Role</h4>
            <a href="{{ route('roles.index') }}" class="btn btn-sm btn-back">
                <i class="fas fa-arrow-left"></i> Cancel & Back
            </a>
        </div>

        <!-- Include Alerts -->
        @include('components.alerts')

        <!-- Create Role Form -->
        <div class="card">
            <div class="card-header card-header-custom">
                <i class="fas fa-user-tag"></i> New Role Details
            </div>
            <div class="card-body">
                <form action="{{ route('roles.store') }}" method="POST">
                    @csrf
                    <!-- Role Name -->
                    <div class="mb-3">
                        <label for="name" class="form-label"><i class="fas fa-tag"></i> Role Name</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Enter role name" required>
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
                                        id="permission-{{ $permission->id }}" class="form-check-input">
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
                    <button type="submit" class="btn btn-save">
                        <i class="fas fa-check-circle"></i> Create & Save
                    </button>
                    <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times-circle"></i> Cancel
                    </a>
                </form>
            </div>
        </div>
    </div>
@endsection
