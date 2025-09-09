<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('argon/assets/img/Logo.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('argon/assets/img/Logo.png') }}">
    <title>
        {{ config('app.name', 'Medical App') }} - @yield('title', 'Dashboard')
    </title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <link href="{{ asset('argon/assets/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('argon/assets/css/nucleo-svg.css') }}" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/js/all.min.js"></script>
    <link id="pagestyle" href="{{ asset('argon/assets/css/argon-dashboard.css?v=2.1.0') }}" rel="stylesheet" />

    <style>
        body.g-sidenav-show main.main-content {
            margin-left: 280px !important;
            transition: margin-left .2s ease-in-out !important;
        }

        @media (max-width: 1199.98px) {
            body.g-sidenav-show main.main-content {
                margin-left: 0px !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="g-sidenav-show bg-gray-100">
    <div id="app">
        {{-- Menggunakan @auth untuk memastikan pengguna login sebelum menampilkan sidebar --}}
            @include('layouts.sidebar') {{-- Pisahkan sidebar ke file terpisah --}}

        <main class="main-content position-relative border-radius-lg ">
                @include('layouts.navbar') {{-- Pisahkan navbar ke file terpisah --}}

            <div class="container-fluid py-4">
                @yield('content') {{-- Ini adalah tempat konten spesifik halaman akan di-inject --}}
            </div>
        </main>
    </div>

    {{-- Script JS --}}
    <script src="{{ asset('argon/assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('argon/assets/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('argon/assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('argon/assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
    <script src="{{ asset('argon/assets/js/plugins/chartjs.min.js') }}"></script>
    <script>
        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = {
                damping: '0.5'
            }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }
    </script>
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <script src="{{ asset('argon/assets/js/argon-dashboard.min.js?v=2.1.0') }}"></script>
    {{-- Tambahan untuk JS halaman spesifik (jika ada) --}}
    @stack('scripts')
</body>
</html>