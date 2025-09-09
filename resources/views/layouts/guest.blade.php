<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('argon/assets/img/Logo.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('argon/assets/img/Logo.png') }}">
    <title>
        {{ config('app.name', 'Medical-Web') }} - Sign In
    </title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    {{-- Perhatikan path Nucleo Icons ini di HTML Anda, dia mengarah ke CDN. --}}
    {{-- Jika Anda punya di lokal public/argon/assets/css/nucleo-icons.css, gunakan itu: --}}
    {{-- <link href="{{ asset('argon/assets/css/nucleo-icons.css') }}" rel="stylesheet" /> --}}
    <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-icons.css" rel="stylesheet" />
    <link href="{{ asset('argon/assets/css/nucleo-svg.css') }}" rel="stylesheet" />
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link id="pagestyle" href="{{ asset('argon/assets/css/argon-dashboard.css?v=2.1.0') }}" rel="stylesheet" />

    {{-- Vite untuk JS kustom Anda, jika ada --}}
    @vite(['resources/js/app.js'])
</head>

<body class="">
  <div class="container position-sticky z-index-sticky top-0">
    <div class="row">
      <div class="col-12">
        <nav class="navbar navbar-expand-lg blur border-radius-lg top-0 z-index-3 shadow position-absolute mt-4 py-2 start-0 end-0 mx-4">
          <div class="container-fluid">
            <a class="navbar-brand font-weight-bolder ms-lg-0 ms-3 " href="{{ url('/') }}"> {{-- Menggunakan url('/') untuk home --}}
              {{ config('app.name', 'Medical-Web') }}
            </a>
            <button class="navbar-toggler shadow-none ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#navigation" aria-controls="navigation" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon mt-2">
                <span class="navbar-toggler-bar bar1"></span>
                <span class="navbar-toggler-bar bar2"></span>
                <span class="navbar-toggler-bar bar3"></span>
              </span>
            </button>
            <div class="collapse navbar-collapse" id="navigation">
              <ul class="navbar-nav mx-auto">
                {{-- Anda bisa mengatur menu ini sesuai kebutuhan Anda di halaman login --}}
                <li class="nav-item">
                  <a class="nav-link me-2" href="{{ route('login') }}"> {{-- Menggunakan route('login') Laravel --}}
                    <i class="fas fa-key opacity-6 text-dark me-1"></i>
                    Sign In
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link me-2" href="{{ route('register') }}"> {{-- Menggunakan route('register') Laravel --}}
                    <i class="fas fa-user-circle opacity-6 text-dark me-1"></i>
                    Sign Up
                  </a>
                </li>
              </ul> 
            </div>
          </div>
        </nav>
        </div>
    </div>
  </div>
  <main class="main-content  mt-0">
    <section>
      <div class="page-header min-vh-100">
        <div class="container">
          <div class="row">
            {{-- Bagian ini akan diisi oleh @yield('content') --}}
            @yield('content')
            
            {{-- Bagian kanan dengan gambar background --}}
            <div class="col-6 d-lg-flex d-none h-100 my-auto pe-0 position-absolute top-0 end-0 text-center justify-content-center flex-column">
              <div class="position-relative bg-gradient-primary h-100 m-3 px-7 border-radius-lg d-flex flex-column justify-content-center overflow-hidden" style="background-image: url('{{ asset('argon/assets/img/Sign in.png') }}'); background-size: cover;">
                <span class="mask bg-gradient-primary opacity-6"></span>
                <h4 class="mt-5 text-white font-weight-bolder position-relative">Masuk untuk melanjutkan perjalanan kesehatan Anda.</h4>
                <p class="text-white position-relative">Medical-Web, kesehatan di ujung jari Anda.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
  {{-- Perhatikan bahwa Argon Dashboard 3 menggunakan Bootstrap 5 dan mungkin tidak memerlukan jQuery atau Popper.js secara eksplisit jika sudah di-bundle. --}}
  {{-- Cek kembali folder public/argon/assets/js/core Anda untuk memastikan file-file ini ada dan sesuai. --}}
  <script src="{{ asset('argon/assets/js/core/popper.min.js') }}"></script>
  <script src="{{ asset('argon/assets/js/core/bootstrap.min.js') }}"></script>
  <script src="{{ asset('argon/assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
  <script src="{{ asset('argon/assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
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
</body>

</html>