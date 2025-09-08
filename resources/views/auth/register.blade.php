@extends('layouts.layout')

@section('title')
    Register
@endsection

@section('content')
    <div class="container bg-color">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="login-card">
                    <form action="{{ route('register') }}" method="POST" autocomplete="off">
                        @csrf
                        <h3>Welcome back!</h3>
                        <h2>Get Started Now</h2>
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" name="name" class="form-control @error('name') border-danger @enderror"
                                   placeholder="Enter name" required>
                            @if($errors->any())
                                @if($errors->has('name'))
                                    <div class="error text-left">{{$errors->first('name')}}</div>
                                @endif
                            @endif
                        </div>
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

                        </div>
                        <div class="form-group">
                            <label for="password_confirmation">Re-enter Password</label>
                            <input type="password" name="password_confirmation" class="form-control"
                                   placeholder="Re-enter password" id="password_confirmation" required>
                            <span class="eye">
                                <i id="eye_confirmation" class="fa fa-eye"></i>
                                <i id="hideEye_confirmation" class="fas fa-eye-slash"></i>
                            </span>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn" id="togglePassword">Signup</button>
                        </div>
                        <p class="text-center">Have an account?<a href="{{url('login')}}"> Sign in</a></p>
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

        const passwordConfirmationInput = document.getElementById('password_confirmation');
        const eyeIconConfirmation = document.getElementById('hideEye_confirmation');
        const hideEyeIconConfirmation = document.getElementById('eye_confirmation');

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

        eyeIconConfirmation.addEventListener('click', () => {
            passwordConfirmationInput.type = 'text';
            eyeIconConfirmation.style.display = 'none';
            hideEyeIconConfirmation.style.display = 'block';
        });

        hideEyeIconConfirmation.addEventListener('click', () => {
            passwordConfirmationInput.type = 'password';
            eyeIconConfirmation.style.display = 'block';
            hideEyeIconConfirmation.style.display = 'none';
        });

        document.addEventListener('DOMContentLoaded', function () {
            hideEyeIcon.style.display = 'none';
            hideEyeIconConfirmation.style.display = 'none';
        });
    </script>

@endsection

