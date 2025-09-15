<!doctype html>
<html lang="en" class="light-style layout-wide customizer-hide" dir="ltr" data-theme="theme-default"
    data-assets-path="{{ asset('assets') }}/" data-template="vertical-menu-template-no-customizer" data-style="light">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Register Cover - Pages | Materialize</title>

    <meta name="description" content="" />
    <meta name="csrf-token" content="{{ csrf_token() }}">


    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/remixicon/remixicon.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/flag-icons.css') }}" />

    <!-- Menu waves for no-customizer fix -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/node-waves/node-waves.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/rtl/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/rtl/theme-default.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/typeahead-js/typeahead.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/@form-validation/form-validation.css') }}" />

    <!-- Page CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-auth.css') }}" />

    <!-- Helpers -->
    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>

    <!-- Theme Config -->
    <script src="{{ asset('assets/js/config.js') }}"></script>

    @once
        {!! NoCaptcha::renderJs() !!}
    @endonce
</head>

<body>
    <div class="authentication-wrapper authentication-cover">
        <!-- Logo -->
        <a href="{{ url('/') }}" class="auth-cover-brand d-flex align-items-center gap-2">
            <span class="app-brand-logo demo">
                <!-- SVG logo code here (unchanged) -->
            </span>
            <span class="app-brand-text demo text-heading fw-semibold">Materialize</span>
        </a>
        <!-- /Logo -->

        <div class="authentication-inner row m-0">
            <!-- Left Image -->
            <div class="d-none d-lg-flex col-lg-7 col-xl-8 align-items-center justify-content-center p-12 pb-2">
                <img src="{{ asset('assets/img/illustrations/auth-register-illustration-light.png') }}"
                    class="auth-cover-illustration w-100" alt="auth-illustration" />
                <img src="{{ asset('assets/img/illustrations/auth-cover-register-mask-light.png') }}"
                    class="authentication-image" alt="mask" />
            </div>

            <!-- Register Form -->
            <div
                class="d-flex col-12 col-lg-5 col-xl-4 align-items-center authentication-bg position-relative py-sm-12 px-12 py-6">
                <div class="w-px-400 mx-auto pt-5 pt-lg-0">



                    <h4 class="mb-1">Adventure starts here 🚀</h4>
                    <p class="mb-5">Make your app management easy and fun!</p>

                    {{-- Show global registration error --}}
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif

                    <form id="registerForm" class="form-ajax-submit mb-5" action="{{ route('register.store') }}"
                        method="POST">
                        @csrf

                        <div class="form-floating form-floating-outline mb-5">
                            <input type="text" class="form-control" id="username" name="username"
                                value="{{ old('username') }}" placeholder="Enter your username" autofocus />
                            <label for="username">Username</label>
                            <small id="username_error" class="invalid-feedback"></small>
                        </div>

                        <div class="form-floating form-floating-outline mb-5">
                            <input type="email" class="form-control" id="email" name="email"
                                value="{{ old('email') }}" placeholder="Enter your email" />
                            <label for="email">Email</label>
                            <small id="email_error" class="invalid-feedback"></small>
                        </div>

                        <div class="mb-5 form-password-toggle">
                            <div class="input-group input-group-merge">
                                <div class="form-floating form-floating-outline">
                                    <input type="password" id="password" class="form-control" name="password"
                                        placeholder="••••••••" />
                                    <label for="password">Password</label>
                                    <small id="password_error" class="invalid-feedback"></small>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5 form-password-toggle">
                            <div class="form-floating form-floating-outline">
                                <input type="password" id="password_confirmation" class="form-control"
                                    name="password_confirmation" placeholder="Confirm password" />
                                <label for="password_confirmation">Confirm Password</label>
                                <small id="password_confirmation_error" class="invalid-feedback"></small>
                            </div>
                        </div>

                        <div class="mb-3" id="recaptcha_wrapper">
                            {!! NoCaptcha::display() !!}
                            <small id="g-recaptcha-response_error" class="invalid-feedback"></small>
                        </div>


                        <button type="submit" class="btn btn-primary d-grid w-100">Sign up</button>
                    </form>


                    <!-- Inline message container -->
                    <div class="form-messages mt-3"></div>


                    <p class="text-center">
                        <span>Already have an account?</span>
                        <a href="{{ route('login') }}" class="">
                            <span>Sign in instead</span>
                        </a>
                    </p>

                    <div class="divider my-5">
                        <div class="divider-text">or</div>
                    </div>

                    <div class="d-flex justify-content-center gap-2">
                        <a href="#" class="btn btn-icon rounded-circle btn-text-facebook"><i
                                class="tf-icons ri-facebook-fill"></i></a>
                        <a href="#" class="btn btn-icon rounded-circle btn-text-twitter"><i
                                class="tf-icons ri-twitter-fill"></i></a>
                        <a href="#" class="btn btn-icon rounded-circle btn-text-github"><i
                                class="tf-icons ri-github-fill"></i></a>
                        <a href="#" class="btn btn-icon rounded-circle btn-text-google-plus"><i
                                class="tf-icons ri-google-fill"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Core JS -->
    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/node-waves/node-waves.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/hammer/hammer.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/i18n/i18n.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/typeahead-js/typeahead.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>

    <!-- Vendor JS -->
    <script src="{{ asset('assets/vendor/libs/@form-validation/popular.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/@form-validation/bootstrap5.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/@form-validation/auto-focus.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <!-- Page JS -->
    <script src="{{ asset('assets/js/pages-auth.js') }}"></script>
    <script src="{{ asset('assets/js/common-ajax.js') }}"></script>
</body>

</html>
