<!doctype html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title', config('app.name'))</title>

  @if (file_exists(resource_path('js/app.js')))
    @vite(['resources/css/app.css','resources/js/app.js'])
  @else
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  @endif

  @stack('styles')
</head>
<body class="antialiased">
  <main>
    @yield('content')
  </main>

  @if (file_exists(resource_path('js/app.js')))
    @vite(['resources/js/app.js'])
  @endif

  @stack('scripts')
</body>
</html>