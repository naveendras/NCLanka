@extends('layouts.app')

@section('title', 'Roles')

@section('content')
    <div class="container">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h4 class="mb-3"><i class="fas fa-users-cog"></i> Roles</h4>
            <a href="{{ route('roles.create') }}" class="btn btn-sm btn-create">
                <i class="fas fa-plus"></i> Create New Role
            </a>
        </div>

        <!-- Include Alerts -->
        @include('components.alerts')

        <!-- Search and Sort Form -->
        <form action="{{ route('roles.index') }}" method="GET" class="mb-4">
            <div class="row g-2 align-items-center">
                <!-- Search Field -->
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Search roles..."
                        value="{{ request('search') }}">
                </div>

                <!-- Sort Options -->
                <div class="col-md-4">
                    <select name="sort" class="form-select" onchange="this.form.submit()">
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name (A-Z)</option>
                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Name (Z-A)</option>
                    </select>
                </div>

                <!-- Submit and Clear Buttons -->
                <div class="col-md-4 d-flex justify-content-end">
                    <button type="submit" class="btn btn-search me-2">
                        <i class="fas fa-search"></i> Apply
                    </button>
                    <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i> Clear
                    </a>
                </div>
            </div>
        </form>

        <!-- Roles Table -->
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($roles as $role)
                        <tr>
                            <td>{{ $role->id }}</td>
                            <td>{{ $role->name }}</td>
                            <td class="text-end">
                                <a href="{{ route('roles.show', $role) }}" class="btn btn-sm btn-view">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">No roles found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Links -->
        <div class="d-flex justify-content-center mt-4">
            {{ $roles->appends(request()->all())->links() }}
        </div>
    </div>
@endsection
