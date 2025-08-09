@extends('frontend.layouts.master')
@section('content')
<!-- Login Start -->
<div class="container">
    <div class="row align-items-center">
        <div class="col-md-8">
            <div class="contact-form">
                {{-- Login form --}}
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <h3 class="mb-4">Login</h3>

                    <div class="form-row">
                        {{-- Phone input --}}
                        <div class="form-group col-md-12">
                            <label for="phone">Phone Number</label>
                            <input id="phone" type="phone" class="form-control @error('phone') is-invalid @enderror"
                                name="phone" value="{{ old('phone') }}" placeholder="phone" required
                                autocomplete="phone" autofocus>
                            @error('phone')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Password input --}}
                        <div class="form-group col-md-12">
                            <label for="password">Password</label>
                            <input id="password" type="password"
                                class="form-control @error('password') is-invalid @enderror" name="password"
                                placeholder="Password" required autocomplete="current-password">
                            @error('password')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Remember me checkbox --}}
                        <div class="form-group col-md-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{
                                    old('remember') ? 'checked' : '' }}>

                                <label class="form-check-label" for="remember">
                                    {{ __('Remember Me') }}
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Submit button --}}
                    <div>
                        <button class="btn" type="submit">Login</button>
                    </div>

                    {{-- Forgot password link --}}
                    <div class="mt-3">
                        @if (Route::has('password.request'))
                        <a href="{{ route('frontend.forgot.password') }}">
                            {{ __('Forgot Your Password?') }}
                        </a>
                        @endif
                    </div>

                    {{-- Register link --}}
                    <div class="m-3">
                        @if (Route::has('register'))
                        <a href="{{ route('frontend.register') }}">Don't have an account? Register</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Login End -->
@endsection