@extends('layouts.app')

@section('title', 'Permission Details')

@section('content')
    <div class="container">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h4 class="mb-3"><i class="fas fa-eye"></i> View Permission</h4>
            <div>
                <a href="{{ route('permissions.edit', $permission) }}" class="btn btn-sm btn-edit me-2">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('permissions.destroy', $permission) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger"
                        onclick="return confirm('Are you sure you want to delete this permission?');">
                        <i class="fas fa-trash-alt"></i> Delete
                    </button>
                </form>
            </div>
        </div>

        <!-- Include Alerts -->
        @include('components.alerts')

        <!-- Permission Details -->
        <div class="card">
            <div class="card-header card-header-custom">
                <i class="fas fa-info-circle"></i> Permission Details
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary"><strong>ID:</strong></div>
                    <div class="col-sm-8">{{ $permission->id }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary"><strong>Name:</strong></div>
                    <div class="col-sm-8">{{ $permission->name }}</div>
                </div>
                <div class="row">
                    <div class="col-sm-4 text-secondary"><strong>Guard:</strong></div>
                    <div class="col-sm-8">{{ $permission->guard_name }}</div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('permissions.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>
    </div>
@endsection
