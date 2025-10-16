@extends('layouts.app')

@section('title', 'Role Details')

@section('content')
    <div class="container">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h4 class="mb-3"><i class="fas fa-eye"></i> View Role</h4>
            <div>
                <a href="{{ route('roles.edit', $role) }}" class="btn btn-sm btn-edit me-2">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('roles.destroy', $role) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger"
                        onclick="return confirm('Are you sure you want to delete this role?');">
                        <i class="fas fa-trash-alt"></i> Delete
                    </button>
                </form>
            </div>
        </div>

        <!-- Include Alerts -->
        @include('components.alerts')

        <!-- Role Details -->
        <div class="card">
            <div class="card-header card-header-custom">
                <i class="fas fa-info-circle"></i> Role Details
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary"><strong>ID:</strong></div>
                    <div class="col-sm-8">{{ $role->id }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary"><strong>Name:</strong></div>
                    <div class="col-sm-8">{{ $role->name }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary"><strong>Permissions:</strong></div>
                    <div class="col-sm-8">
                        @if ($role->permissions->isEmpty())
                            <span class="badge bg-danger">No Permissions Assigned</span>
                        @else
                            @foreach ($role->permissions as $permission)
                                <span class="badge bg-primary">{{ $permission->name }}</span>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>
    </div>
@endsection
