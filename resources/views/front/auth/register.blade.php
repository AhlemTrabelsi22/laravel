@extends('front.layouts.template')

@section('title', 'Sign Up')
@section('meta_description', 'Create your Waste2Product account')

@section('content')
    <!-- Start Breadcrumbs -->
    <div class="breadcrumbs">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 offset-lg-3 col-md-12 col-12">
                    <div class="breadcrumbs-content">
                        <h1 class="page-title">Sign Up</h1>
                        <ul class="breadcrumb-nav">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>Sign Up</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumbs -->

    <!-- Start Account Signup Area -->
    <div class="account-login section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3 col-md-10 offset-md-1 col-12">
                    <form class="card login-form inner-content" method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="card-body">
                            <div class="title">
                                <h3>Sign Up Now</h3>
                                <p>Use the form below to create your account.</p>
                            </div>

                            <!-- Errors -->
                            @if ($errors->any())
                                <div class="alert alert-danger mb-3">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="input-head">
                                <div class="row">
                                    <div class="col-lg-12 col-12">
                                        <div class="form-group input-group">
                                            <label><i class="lni lni-user"></i></label>
                                            <input class="form-control" type="text" name="name" id="name"
                                                placeholder="Your full name" value="{{ old('name') }}" required autofocus>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-12">
                                        <div class="form-group input-group">
                                            <label><i class="lni lni-envelope"></i></label>
                                            <input class="form-control" type="email" name="email" id="email"
                                                placeholder="Your email" value="{{ old('email') }}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group input-group">
                                    <label><i class="lni lni-lock-alt"></i></label>
                                    <input class="form-control" type="password" name="password" id="password"
                                        placeholder="Your password" required>
                                </div>
                                <div class="form-group input-group">
                                    <label><i class="lni lni-lock-alt"></i></label>
                                    <input class="form-control" type="password" name="password_confirmation" id="password_confirmation"
                                        placeholder="Confirm password" required>
                                </div>
                            </div>
                            <div class="button">
                                <button class="btn" type="submit">Create Account</button>
                            </div>
                            <h4 class="create-account">Already have an account? 
                                <a href="{{ route('login') }}">Sign In</a>
                            </h4>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- End Account Signup Area -->
@endsection
