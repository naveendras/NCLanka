@extends('layouts.app')

@section('title', 'Navigation')

@section('content')
<section class="hero-section">
    <div class="container">
        <h1>Welcome to {{ config('app.name', 'Laravel') }}</h1>
        <p class="lead">Streamline your shop operations with our comprehensive management system.</p>
        <a href="#features" class="btn btn-light btn-lg">Explore Features</a>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card feature-card h-100 p-4">
                    <div class="card-body">
                        <i class="fas fa-user-tie feature-icon"></i>
                        <h3 class="card-title mt-3">People Management</h3>
                        <p class="card-text">
                            Efficiently manage your employees and customers. Track roles, permissions, and customer interactions seamlessly.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card feature-card h-100 p-4">
                    <div class="card-body">
                        <i class="fas fa-file-invoice-dollar feature-icon"></i>
                        <h3 class="card-title mt-3">Bill Management</h3>
                        <p class="card-text">
                            Generate and manage invoices effortlessly. Keep track of payments, dues, and financial records in one place.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card feature-card h-100 p-4">
                    <div class="card-body">
                        <i class="fas fa-boxes feature-icon"></i>
                        <h3 class="card-title mt-3">Stock Management</h3>
                        <p class="card-text">
                            Monitor your inventory in real-time. Receive alerts for low stock and manage suppliers effectively.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->


@endsection