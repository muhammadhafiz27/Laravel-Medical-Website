@extends('layouts.guest')

@section('content')
<div class="col-xl-4 col-lg-5 col-md-7 d-flex flex-column mx-lg-0 mx-auto mt-6">
  <div class="card card-plain">
    <div class="card-header pb-0 text-start">
      <h4 class="font-weight-bolder">Sign Up</h4>
      <p class="mb-0">Enter your username, email and password to register</p> {{-- Sedikit modifikasi pada teks ini juga --}}
    </div>
    <div class="card-body">
      <form role="form" method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
          <input id="name" type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" placeholder="Name" aria-label="Name" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
          @error('name')
              <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
              </span>
          @enderror
        </div>

        {{-- BARIS INI YANG DITAMBAHKAN UNTUK USERNAME --}}
        <div class="mb-3">
          <input id="username" type="text" class="form-control form-control-lg @error('username') is-invalid @enderror" placeholder="Username" aria-label="Username" name="username" value="{{ old('username') }}" required autocomplete="username">
          @error('username')
              <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
              </span>
          @enderror
        </div>
        {{-- AKHIR DARI BARIS YANG DITAMBAHKAN --}}

        <div class="mb-3">
          <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" placeholder="Email" aria-label="Email" name="email" value="{{ old('email') }}" required autocomplete="email">
          @error('email')
              <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
              </span>
          @enderror
        </div>

        <div class="mb-3">
          <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" placeholder="Password" aria-label="Password" name="password" required autocomplete="new-password">
          @error('password')
              <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
              </span>
          @enderror
        </div>

        <div class="mb-3">
          <input id="password-confirm" type="password" class="form-control form-control-lg" placeholder="Confirm Password" aria-label="Confirm Password" name="password_confirmation" required autocomplete="new-password">
        </div>

        <div class="text-center">
          <button type="submit" class="btn btn-lg btn-primary btn-lg w-100 mt-4 mb-0">Sign Up</button>
        </div>
      </form>
    </div>
    <div class="card-footer text-center pt-0 px-lg-2 px-1">
      <p class="mb-4 text-sm mx-auto">
        Already have an account?
        <a href="{{ route('login') }}" class="text-primary text-gradient font-weight-bold">Sign in</a>
      </p>
    </div>
  </div>
</div>
@endsection