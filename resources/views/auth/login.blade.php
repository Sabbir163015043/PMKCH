@extends('frontend.layouts.master')

@section('meta')
@endsection
@section('content')

<div class="wrapper">
  <div class="login_box">

    <div class="login-header">
      <span>Login</span>
    </div>

    <form method="POST" action="{{ route('login') }}">
      @csrf

      {{-- login --}}
      <div class="input_box">
        <input
           type="text"
            id="login"
            class="input-field @error('login') is-invalid @enderror"
            name="login"
            value="{{ old('login') }}"
            required
        >
        <label for="login" class="label">Email/UserName</label>
        <i class="bx bx-user icon"></i>

        @error('login')
          <small class="text-danger">{{ $message }}</small>
        @enderror
      </div>

      {{-- Password --}}
      <div class="input_box">
        <input
          type="password"
          id="password"
          class="input-field @error('password') is-invalid @enderror"
          name="password"
          required
        >
        <label for="password" class="label">Password</label>
        <i class="bx bx-lock-alt icon"></i>

        @error('password')
          <small class="text-danger">{{ $message }}</small>
        @enderror
      </div>

      {{-- Remember + Forgot --}}
      <div class="remember-forgot">
        <div class="remember-me">
          <input
            type="checkbox"
            id="remember"
            name="remember"
            {{ old('remember') ? 'checked' : '' }}
          >
          <label for="remember">Remember me</label>
        </div>

        <div class="forgot">
          <a href="{{ route('password.request') }}">Forgot Password?</a>
        </div>
      </div>

      {{-- Submit --}}
      <div class="input_box">
        <input type="submit" class="input-submit" value="Login">
      </div>

    </form>

  </div>
</div>

@endsection

@section('script')
@endsection
