@extends('layouts.app')

@section('title', 'User Details')
@
@section('content')
    <div class="container">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h4 class="mb-3"><i class="fas fa-eye"></i> View User</h4>
            <div>
                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-edit me-2">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger"
                        onclick="return confirm('Are you sure you want to delete this user?');">
                        <i class="fas fa-trash-alt"></i> Delete
                    </button>
                </form>
            </div>
        </div>

        <!-- Include Alerts -->
        @include('components.alerts')

        <!-- User Details -->
        <div class="card">
            <div class="card-header card-header-custom">
                <i class="fas fa-info-circle"></i> User Details
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary"><strong>ID:</strong></div>
                    <div class="col-sm-8">{{ $user->id }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary"><strong>Name:</strong></div>
                    <div class="col-sm-8">{{ $user->name }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary"><strong>Email:</strong></div>
                    <div class="col-sm-8">{{ $user->email }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary"><strong>Created At:</strong></div>
                    <div class="col-sm-8">{{ $user->created_at->format('Y-m-d H:i') }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary"><strong>Updated At:</strong></div>
                    <div class="col-sm-8">{{ $user->updated_at->format('Y-m-d H:i') }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary"><strong>Roles:</strong></div>
                    <div class="col-sm-8">
                        @if ($user->roles->isEmpty())
                            <span class="badge bg-danger">No Roles Assigned</span>
                        @else
                            @foreach ($user->roles as $role)
                                <span class="badge bg-primary">{{ $role->name }}</span>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('users.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>
    </div>
@endsection
