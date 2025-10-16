@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <!-- Profile Header -->
                <div class="card">
                    <div class="card-header text-center">
                        <h5><i class="fas fa-user"></i> My Profile</h5>
                    </div>
                    <div class="card-body">
                        <!-- User Details -->
                        <div class="mb-3">
                            <label for="name" class="form-label"><strong>Name:</strong></label>
                            <p id="name">{{ Auth::user()->name }}</p>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label"><strong>Email:</strong></label>
                            <p id="email">{{ Auth::user()->email }}</p>
                        </div>

                        <!-- Update Password Form -->
                        <form method="POST" action="{{ route('profile.updatePassword') }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="new_password" class="form-label">New Password</label>
                                <input type="password" class="form-control" id="new_password" name="new_password" required>
                            </div>

                            <div class="mb-3">
                                <label for="new_password_confirmation" class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" id="new_password_confirmation"
                                    name="new_password_confirmation" required>
                            </div>

                            <button type="submit" class="btn btn-primary">Update Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
