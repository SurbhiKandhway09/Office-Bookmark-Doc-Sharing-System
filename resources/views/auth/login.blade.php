@extends('layouts.layout')

@section('title')
    Login
@endsection

@section('content')
    <div class="container bg-color">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="login-card">
                    <form action="{{route('login')}}" method="POST" autocomplete="off">
                        @csrf
                        <h3>Welcome back!</h3>
                        <h2>Login to your account</h2>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" name="email"
                                   class="form-control @error('email') border-danger @enderror"
                                   placeholder="Enter email" required>
                            @if($errors->any())
                                @if($errors->has('email'))
                                    <div class="error text-left">{{$errors->first('email')}}</div>
                                @endif
                            @endif
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" name="password"
                                   class="form-control @error('password') border-danger @enderror"
                                   placeholder="Enter password" id="password" required>
                            <span class="eye">
                                <i id="eye" class="fa fa-eye"></i>
                                <i id="hideEye" class="fas fa-eye-slash"></i>
                            </span>
                            @if($errors->any())
                                @if($errors->has('password'))
                                    <div class="error text-left">{{$errors->first('password')}}</div>
                                @endif
                            @endif
                            <p class="text-right"><a href="{{url('reset-password')}}" class="forget-password">Forget
                                    Password?</a></p>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn" id="togglePassword">Login</button>
                        </div>
                        <p class="text-center">Not registered?<a href="{{url('register')}}"> Create an account</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        // password-toggler.js
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('hideEye');
        const hideEyeIcon = document.getElementById('eye');

        eyeIcon.addEventListener('click', () => {
            passwordInput.type = 'text';
            eyeIcon.style.display = 'none';
            hideEyeIcon.style.display = 'block';
        });

        hideEyeIcon.addEventListener('click', () => {
            passwordInput.type = 'password';
            eyeIcon.style.display = 'block';
            hideEyeIcon.style.display = 'none';
        });
    </script>
@endsection
