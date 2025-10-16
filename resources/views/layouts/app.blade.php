<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', config('app.name', 'Laravel')) | {{ config('app.name', 'Laravel') }} </title>

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/favicon.png') }}">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{ asset('css/sasinna.css') }}" rel="stylesheet">

    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <!-- Additional Styles -->
    @stack('styles')

</head>

<body>
    <div id="app">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container">
                <a class="navbar-brand sasinna" href="{{ url('/') }}">
                    <i class="fas fa-shop"></i> {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
                    aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarContent">
                    <!-- Left Side of Navbar -->
                    <ul class="navbar-nav me-auto">
                        <!-- Show Cusromers Menu if User Has 'view Cusromers' Permission -->
                        @can('view customers')
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('customers*') ? 'active' : '' }}"
                                    href="{{ route('customers.index') }}">
                                    <i class="fas fa-user"></i> Customers
                                </a>
                            </li>
                        @endcan

                        @can('view bills')
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('bills*') ? 'active' : '' }}"
                                    href="{{ route('bills.index') }}">
                                    <i class="fas fa-file-invoice"></i> Bills
                                </a>
                            </li>
                        @endcan

                        <!-- Added this block for the new menu item -->
                        @can('view bills')
                            <!-- Reports Dropdown Menu -->
                            <li class="nav-item dropdown">
                                <a class="nav-link {{ Request::is('reports*') ? 'active' : '' }} dropdown-toggle"
                                    href="#" id="navbarDropdownReports" role="button" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="fas fa-tachometer-alt"></i> Reports
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="navbarDropdownReports">
                                    <li>
                                        <a class="dropdown-item"
                                            href="{{ route('reports.allBills', [
                                                'start_date' => \Carbon\Carbon::now()->toDateString(),
                                                'end_date' => \Carbon\Carbon::now()->toDateString(),
                                            ]) }}">
                                            All Bills
                                        </a>
                                    </li>
                                    @can('view finance')
                                        <li>
                                            <a class="dropdown-item"
                                                href="{{ route('reports.financialSummary', [
                                                    'start_date' => \Carbon\Carbon::now()->toDateString(),
                                                    'end_date' => \Carbon\Carbon::now()->toDateString(),
                                                ]) }}">
                                                Financial Summary
                                            </a>
                                        </li>
                                    @endcan
                                    <li>
                                        <a class="dropdown-item"
                                            href="{{ route('reports.overdue', array_merge(request()->all(), ['sort_by' => 'bill_number', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}">
                                            Overdue Bills
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item"
                                            href="{{ route('reports.collections', array_merge(request()->all(), ['sort_by' => 'bill_number', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}">
                                            To be Collected
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item"
                                            href="{{ route('reports.collected', array_merge(request()->all(), ['sort_by' => 'bill_number', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}">
                                            Collected Report
                                        </a>
                                    </li>
                                    @can('view finance')
                                        <li>
                                            <a class="dropdown-item"
                                                href="{{ route('reports.financialList', [
                                                    'start_date' => \Carbon\Carbon::now()->toDateString(),
                                                    'end_date' => \Carbon\Carbon::now()->toDateString(),
                                                ]) }}">
                                                Financial Report
                                            </a>
                                        </li>
                                    @endcan
                                </ul>
                            </li>
                        @endcan

                        <!-- Show Users Menu if User Has 'view users' Permission -->
                        @can('view users')
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('users*') ? 'active' : '' }}"
                                    href="{{ route('users.index') }}">
                                    <i class="fas fa-users"></i> Users
                                </a>
                            </li>
                        @endcan

                        <!-- Show Roles Menu if User Has 'view roles' Permission -->
                        @can('view roles')
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('roles*') ? 'active' : '' }}"
                                    href="{{ route('roles.index') }}">
                                    <i class="fas fa-users-cog"></i> Roles
                                </a>
                            </li>
                        @endcan


                        <!-- Show Permissions Menu if User Has 'view permissions' Permission -->
                        @can('view attributes')
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('attribute-values*') ? 'active' : '' }}"
                                    href="{{ route('attribute-values.index') }}">
                                    <i class="fas fa-list"></i> Attributes
                                </a>
                            </li>
                        @endcan

                        <!-- Show Permissions Menu if User Has 'view permissions' Permission -->
                        @can('view permissions')
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('permissions*') ? 'active' : '' }}"
                                    href="{{ route('permissions.index') }}">
                                    <i class="fas fa-key"></i> Permissions
                                </a>
                            </li>
                        @endcan
                    </ul>

                    <!-- Right Side of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        @guest
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">
                                    <i class="fas fa-sign-in-alt"></i> Login
                                </a>
                            </li>
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">
                                        <i class="fas fa-user-plus"></i> Register
                                    </a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-user"></i> {{ Auth::user()->name }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('profile.index') }}">
                                        <i class="fas fa-user-circle"></i> My Profile
                                    </a>
                                    <a class="dropdown-item" href="{{ route('logs.index') }}">
                                        <i class="fas fa-file-alt"></i> Logs
                                    </a>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                        onclick="event.preventDefault();
                                             document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                        class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="py-4">
            <div class="container">

                <!-- Breadcrumb (Centered) -->
                <nav aria-label="breadcrumb" class="d-flex justify-content-center">
                    <ol class="breadcrumb bg-light p-2 rounded">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none"> <i
                                    class="fas fa-home"></i> Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">@yield('title')</li>
                    </ol>
                </nav>

                @yield('content')
            </div>
        </main>

        <!-- Footer -->
       <footer class="footer bg-light text-dark py-4">
            <div class="container text-center">
                <p class="mb-0">
                    <strong>Powered by</strong>: <a href="" target="_blank"
                        class="text-decoration-none">
                        </a>
                </p>
                <p class="mb-0"></p>
                <p class="mb-0">&copy; {{ date('Y') }} naveendra</p>
            </div>
        </footer>



    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <!-- Additional Scripts -->
    @stack('scripts')
</body>

</html>
