<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">
<head>
    <meta charset="utf-8" />
    <title>@yield('title') | Kotha's Phani</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('assets/logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="{{ asset('admin-theme/assets/js/layout.js') }}"></script>
    <link href="{{ asset('admin-theme/assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-theme/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-theme/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-theme/assets/css/custom.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('dairy-admin/dairy-admin.css') }}" rel="stylesheet" type="text/css" />
</head>
<body data-flash="{{ session('success') ?: ($errors->first() ?: '') }}">
    <div class="auth-page-wrapper pt-5">
        <div class="auth-one-bg-position auth-one-bg" id="auth-particles">
            <div class="bg-overlay"></div>
            <div class="shape">
                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 1440 120">
                    <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40L1440 140L0 140z"></path>
                </svg>
            </div>
        </div>
        <div class="auth-page-content">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center mt-sm-5 mb-4 text-white-50">
                            <div>
                                <a href="{{ route('admin.login') }}" class="d-inline-block auth-logo">
                                    <img src="{{ asset('assets/logo.jpg') }}" alt="Kotha's Phani" class="dairy-auth-logo">
                                </a>
                            </div>
                            <p class="mt-3 fs-15 fw-medium">Kotha's Phani • Admin Control Panel</p>
                        </div>
                    </div>
                </div>
                @yield('content')
            </div>
        </div>
        <footer class="footer">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center">
                            <p class="mb-0 text-muted">&copy; {{ date('Y') }} Kotha's Phani. Field Sales Admin</p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>
    <div id="dairyToast" class="dairy-toast"><div class="alert alert-dark shadow mb-0" role="alert"></div></div>
    <script src="{{ asset('admin-theme/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin-theme/assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('admin-theme/assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('admin-theme/assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('admin-theme/assets/js/pages/plugins/lord-icon-2.1.0.js') }}"></script>
    <script src="{{ asset('admin-theme/assets/js/plugins.js') }}"></script>
    <script src="{{ asset('admin-theme/assets/libs/particles.js/particles.js') }}"></script>
    <script src="{{ asset('admin-theme/assets/js/pages/particles.app.js') }}"></script>
    @stack('scripts')
    <script src="{{ asset('dairy-admin/dairy-admin.js') }}"></script>
</body>
</html>
