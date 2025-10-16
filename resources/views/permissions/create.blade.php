@extends('layouts.app')

@section('title', 'Create Permission')

@section('content')
    <div class="container">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h4 class="mb-3"><i class="fas fa-plus-circle"></i> Create Permission</h4>
            <a href="{{ route('permissions.index') }}" class="btn btn-sm btn-back">
                <i class="fas fa-arrow-left"></i> Cancel & Back
            </a>
        </div>

        <!-- Include Alerts -->
        @include('components.alerts')

        <!-- Create Permission Form -->
        <div class="card">
            <div class="card-header card-header-custom">
                <i class="fas fa-key"></i> New Permission Details
            </div>
            <div class="card-body">
                <form action="{{ route('permissions.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label"><i class="fas fa-tag"></i> Permission Name</label>
                        <input type="text" name="name" id="name" class="form-control"
                            placeholder="Enter permission name" required>
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-save">
                        <i class="fas fa-check-circle"></i> Create & Save
                    </button>
                    <a href="{{ route('permissions.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times-circle"></i> Cancel
                    </a>
                </form>
            </div>
        </div>
    </div>
@endsection
