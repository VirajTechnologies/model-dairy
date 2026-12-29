<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', "Kotha's Phani")</title>
  <link rel="shortcut icon" href="{{ asset('assets/logo.jpg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ public_asset('assets/mobile.css') }}" />
  @stack('styles')
</head>
<body data-flash="{{ session('success') ?: ($errors->first() ?: '') }}" @auth('employee') data-location-url="{{ route('employee.location.store') }}" @endauth>
  <div class="phone-stage">
    <div class="phone-frame">
      @yield('content')
      <div id="toast" class="toast"></div>
    </div>
  </div>
  <script src="{{ public_asset('assets/mobile.js') }}"></script>
  <script src="{{ public_asset('assets/bt-printer.js') }}"></script>
  @auth('employee')
    <script src="{{ public_asset('assets/location-tracker.js') }}"></script>
  @endauth
  @stack('scripts')
</body>
</html>
