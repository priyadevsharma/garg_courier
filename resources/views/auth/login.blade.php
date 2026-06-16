@extends('layouts.app')
@section('content')
<div class="container login_page">
    <div class="row">
        <div class="col-md-4">
            <div class="login_form">
                <h5>Login</h5>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="admin_login active" id="div2">
                        <div class="login_email_input " >
                            <label for="email" class="form-label">Admin ID</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"  name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="login_password_input">
                            <label for="password" class="form-label">Password</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="login_button">
                            <button type="submit" class="btn login_button">
                                        {{ __('Login') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-md-8">
            <div class="title">
                <h4>{{ env('APP_NAME') }}</h4>
                <h5>{{ env('APP_SUBTITLE') }}</h5>
            </div>
        </div>
    </div>
</div>
@endsection
