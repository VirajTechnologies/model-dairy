<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">
<head>
    <meta charset="utf-8" />
    <title>@yield('title', "Admin") | Kotha's Phani</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('assets/logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @stack('head')
    <script src="{{ asset('admin-theme/assets/js/layout.js') }}"></script>
    <link href="{{ asset('admin-theme/assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-theme/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-theme/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-theme/assets/css/custom.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ public_asset('dairy-admin/dairy-admin.css') }}" rel="stylesheet" type="text/css" />
</head>
<body data-page="@yield('page')" data-flash="{{ session('success') ?: ($errors->first() ?: '') }}" data-flash-type="{{ session('success') ? 'success' : ($errors->any() ? 'danger' : '') }}">
    <div id="layout-wrapper">
        <header id="page-topbar">
            <div class="layout-width">
                <div class="navbar-header">
                    <div class="d-flex">
                        <div class="navbar-brand-box horizontal-logo">
                            <a href="{{ route('admin.dashboard') }}" class="logo logo-dark dairy-logo">
                                <span class="logo-sm"><img src="{{ asset('assets/logo.jpg') }}" alt="Kotha's Phani"></span>
                                <span class="logo-lg dairy-logo"><img src="{{ asset('assets/logo.jpg') }}" alt="Kotha's Phani"><span class="brand-text text-dark">Kotha's Phani</span></span>
                            </a>
                            <a href="{{ route('admin.dashboard') }}" class="logo logo-light dairy-logo">
                                <span class="logo-sm"><img src="{{ asset('assets/logo.jpg') }}" alt="Kotha's Phani"></span>
                                <span class="logo-lg dairy-logo"><img src="{{ asset('assets/logo.jpg') }}" alt="Kotha's Phani"><span class="brand-text">Kotha's Phani</span></span>
                            </a>
                        </div>
                        <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger" id="topnav-hamburger-icon">
                            <span class="hamburger-icon"><span></span><span></span><span></span></span>
                        </button>
                        <div class="d-none d-md-flex align-items-center ms-2">
                            <span class="badge bg-primary-subtle text-primary">Admin Control Panel</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="dropdown ms-sm-3 header-item topbar-user">
                            <button type="button" class="btn" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="d-flex align-items-center">
                                    <img class="rounded-circle header-profile-user" src="{{ asset('assets/logo.jpg') }}" alt="Kotha's Phani">
                                    <span class="text-start ms-xl-2">
                                        <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">{{ auth()->user()->name }}</span>
                                        <span class="d-none d-xl-block ms-1 fs-12 user-name-sub-text">Kotha's Phani</span>
                                    </span>
                                </span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <h6 class="dropdown-header">Welcome Admin!</h6>
                                <a class="dropdown-item" href="{{ route('admin.settings') }}"><i class="mdi mdi-cog-outline text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Settings</span></a>
                                <div class="dropdown-divider"></div>
                                <form method="POST" action="{{ route('admin.logout') }}">
                                    @csrf
                                    <button class="dropdown-item" type="submit"><i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Logout</span></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="app-menu navbar-menu">
            <div class="navbar-brand-box">
                <a href="{{ route('admin.dashboard') }}" class="logo logo-dark dairy-logo">
                    <span class="logo-sm"><img src="{{ asset('assets/logo.jpg') }}" alt="Kotha's Phani"></span>
                    <span class="logo-lg dairy-logo"><img src="{{ asset('assets/logo.jpg') }}" alt="Kotha's Phani"><span class="brand-text text-dark">Kotha's Phani</span></span>
                </a>
                <a href="{{ route('admin.dashboard') }}" class="logo logo-light dairy-logo">
                    <span class="logo-sm"><img src="{{ asset('assets/logo.jpg') }}" alt="Kotha's Phani"></span>
                    <span class="logo-lg dairy-logo"><img src="{{ asset('assets/logo.jpg') }}" alt="Kotha's Phani"><span class="brand-text">Kotha's Phani</span></span>
                </a>
                <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
                    <i class="ri-record-circle-line"></i>
                </button>
            </div>
            <div id="scrollbar">
                <div class="container-fluid">
                    <div id="two-column-menu"></div>
                    <ul class="navbar-nav" id="navbar-nav">
                        <li class="menu-title"><span>Menu</span></li>
                        @php
                            $menu = [
                                ['dashboard', 'admin.dashboard', 'ri-dashboard-2-line', 'Dashboard'],
                                ['categories', 'admin.categories', 'ri-price-tag-3-line', 'Category Master'],
                                ['units', 'admin.units', 'ri-ruler-line', 'Unit Master'],
                                ['employees', 'admin.employees', 'ri-team-line', 'Employees'],
                                ['locations', 'admin.locations', 'ri-map-pin-line', 'Employee Locations'],
                                ['products', 'admin.products', 'ri-shopping-bag-3-line', 'Products & Pricing'],
                                ['shops', 'admin.shops', 'ri-store-2-line', 'Retail Shops'],
                                ['orders', 'admin.orders', 'ri-file-list-3-line', 'Orders & Receipts'],
                                ['collections', 'admin.collections', 'ri-wallet-3-line', 'Credit & Collections'],
                                ['reports', 'admin.reports', 'ri-bar-chart-2-line', 'Reports & Excel'],
                                ['settings', 'admin.settings', 'ri-settings-3-line', 'Settings'],
                            ];
                        @endphp
                        @foreach ($menu as [$id, $route, $icon, $label])
                            <li class="nav-item">
                                <a class="nav-link menu-link {{ trim($__env->yieldContent('page')) === $id ? 'active' : '' }}" href="{{ route($route) }}">
                                    <i class="{{ $icon }}"></i> <span>{{ $label }}</span>
                                </a>
                            </li>
                        @endforeach
                        <li class="menu-title"><span>Quick Links</span></li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <button class="nav-link menu-link btn btn-link text-start w-100" type="submit"><i class="ri-logout-box-r-line"></i> <span>Sign Out</span></button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="sidebar-background"></div>
        </div>
        <div class="vertical-overlay"></div>

        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">{{ date('Y') }} © Kotha's Phani.</div>
                        <div class="col-sm-6"><div class="text-sm-end d-none d-sm-block">Field Sales Admin</div></div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <button onclick="topFunction()" class="btn btn-danger btn-icon" id="back-to-top"><i class="ri-arrow-up-line"></i></button>
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1090">
        <div id="adminToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <img src="{{ asset('assets/logo.jpg') }}" class="rounded me-2" alt="" height="18">
                <strong class="me-auto" id="adminToastTitle">Success</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body" id="adminToastMessage"></div>
        </div>
    </div>

    <script src="{{ asset('admin-theme/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin-theme/assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('admin-theme/assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('admin-theme/assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('admin-theme/assets/js/plugins.js') }}"></script>
    <script src="{{ asset('admin-theme/assets/js/app.js') }}"></script>
    @stack('scripts')
    <script src="{{ public_asset('dairy-admin/dairy-admin.js') }}"></script>
    @stack('page-scripts')
</body>
</html>
