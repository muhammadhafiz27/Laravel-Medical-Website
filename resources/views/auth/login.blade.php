@extends('layouts.guest') {{-- Pastikan ini mengarah ke guest.blade.php yang baru --}}

@section('content')
<div class="col-xl-4 col-lg-5 col-md-7 d-flex flex-column mx-lg-0 mx-auto">
  <div class="card card-plain">
    <div class="card-header pb-0 text-start">
      <h4 class="font-weight-bolder">Sign In</h4>
      <p class="mb-0">Enter your email and password to sign in</p>
    </div>
    <div class="card-body">
      <form role="form" method="POST" action="{{ route('login') }}">
        @csrf {{-- Penting untuk keamanan Laravel --}}

        <div class="mb-3">
          <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" placeholder="Email" aria-label="Email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
          @error('email')
              <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
              </span>
          @enderror
        </div>
        <div class="mb-3">
          <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" placeholder="Password" aria-label="Password" name="password" required autocomplete="current-password">
          @error('password')
              <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
              </span>
          @enderror
        </div>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" id="rememberMe" name="remember" {{ old('remember') ? 'checked' : '' }}>
          <label class="form-check-label" for="rememberMe">Remember me</label>
        </div>
        <div class="text-center">
          <button type="submit" class="btn btn-lg btn-primary btn-lg w-100 mt-4 mb-0">Sign in</button>
        </div>
      </form>
    </div>
    <div class="card-footer text-center pt-0 px-lg-2 px-1">
      <p class="mb-4 text-sm mx-auto">
        Don't have an account?
        <a href="{{ route('register') }}" class="text-primary text-gradient font-weight-bold">Sign up</a> {{-- Menggunakan route('register') Laravel --}}
        @if (Route::has('password.request'))
            <br><a href="{{ route('password.request') }}" class="text-primary text-gradient font-weight-bold"><small>Forgot password?</small></a>
        @endif
      </p>
    </div>
  </div>
</div>
@endsection