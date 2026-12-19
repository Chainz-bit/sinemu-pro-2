<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Sinemu') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('img/favicon-48.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('img/favicon-192.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('img/apple-touch-icon.png') }}">

    {{-- Anti-FOUC: hide body until CSS is loaded --}}
    <style>body{opacity:0}body.page-transition{opacity:1}[x-cloak]{display:none!important}</style>
    @vite('resources/js/entries/app-layout.js')
</head>
<body>
    @php
        /** @var \Illuminate\Support\ViewErrorBag $errors */
        $sinemuFlashMessages = [];
        $statusMessage = session('status');
        if (!empty($statusMessage)) {
            $sinemuFlashMessages[] = [
                'type' => 'success',
                'message' => (string) $statusMessage,
            ];
        }
        $errorMessage = session('error');
        if (!empty($errorMessage)) {
            $sinemuFlashMessages[] = ['type' => 'error', 'message' => (string) $errorMessage];
        }
        if ($errors->any()) {
            $sinemuFlashMessages[] = ['type' => 'error', 'message' => (string) $errors->first()];
        }
    @endphp
    <script id="sinemuFlashMessagesData" type="application/json">@json($sinemuFlashMessages)</script>
    <script>window.__SINEMU_FLASH_MESSAGES = JSON.parse(document.getElementById('sinemuFlashMessagesData')?.textContent || '[]');</script>

    <!-- Navbar Bootstrap -->
  <nav class="navbar navbar-expand-lg bg-body-tertiary shadow-sm py-3 mb-4">
  <div class="container-fluid">
     <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                <img src="{{ asset('') }}" alt="Sinemu" height="50" class="d-inline-block align-text-top me-2 ps-5">
            </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item mx-2">
          <a class="nav-link active" aria-current="page" href="#">Pencarian</a>
        </li>
        <li class="nav-item mx-2">
          <a class="nav-link" href="#">Hilang</a>
        </li>
        <li class="nav-item mx-2">
          <a class="nav-link" href="#">Temuan</a>  
        </li>
        <li class="nav-item mx-2">
          <a class="nav-link" href="#">Tutorial</a>  
        </li>
        <li class="nav-item mx-2">
          <a class="nav-link" href="#">{{ \App\Support\RoleLabels::manager() }}</a>  
        </li>
        <li class="nav-item mx-2">
          <a class="nav-link" href="#">Lokasi</a>  
        </li>

      </ul>
    
    </div>
  </div>
</nav>
    <!-- Navbar Bootstrap end-->

    <!-- Konten Utama -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">© 2024 SINEMU INDONESIA - BUILD FOR COMMUNITY</p>
        </div>
    </footer>
</body>
</html>
