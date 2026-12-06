<x-guest-layout>

<!-- Begin page -->
<div class="account-page">
    <div class="container-fluid p-0">
        <div class="row align-items-center g-0">

            {{-- Left Side Form --}}
            <div class="col-xl-5">
                <div class="row">
                    <div class="col-md-7 mx-auto">
                        <div class="mb-0 border-0 p-md-5 p-lg-0 p-4">

                            {{-- Logo --}}
                            <div class="mb-4 p-0">
                                <a href="{{ url('/') }}" class="auth-logo">
                                    <img src="{{ asset('backend/assets/images/logo-dark.png') }}"
                                         alt="logo-dark"
                                         class="mx-auto"
                                         height="28" />
                                </a>
                            </div>

                            <div class="pt-0">

                                <h4 class="mb-2">Forgot Password?</h4>

                                <p class="text-muted mb-4">
                                    {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
                                </p>

                                {{-- Session Status --}}
                                @if (session('status'))
                                    <div class="alert alert-success mb-3" role="alert">
                                        {{ session('status') }}
                                    </div>
                                @endif

                                {{-- Forgot Password Form --}}
                                <form method="POST"
                                      action="{{ route('password.email') }}"
                                      class="my-4">
                                    @csrf

                                    {{-- Email Address --}}
                                    <div class="form-group mb-3">
                                        <label for="email" class="form-label">
                                            Email address
                                        </label>

                                        <input
                                            class="form-control @error('email') is-invalid @enderror"
                                            type="email"
                                            id="email"
                                            name="email"
                                            value="{{ old('email') }}"

                                            autofocus
                                            autocomplete="username"
                                            placeholder="Enter your email"
                                        >

                                        @error('email')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    {{-- Submit Button --}}
                                    <div class="form-group mb-0 row">
                                        <div class="col-12">
                                            <div class="d-grid">
                                                <button class="btn btn-primary" type="submit">
                                                    Email Password Reset Link
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                </form>

                                {{-- Back to Login --}}
                                <div class="text-center text-muted">
                                    <p class="mb-0">
                                        Remember your password?
                                        <a href="{{ route('login') }}"
                                           class="text-primary ms-2 fw-medium">
                                            Back to Login
                                        </a>
                                    </p>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Side Image --}}
            <div class="col-xl-7">
                <div class="account-page-bg p-md-5 p-4">
                    <div class="text-center">

                        <h3 class="text-dark mb-3 pera-title">
                            Quick, Effective, and Productive With Tapeli Admin Dashboard
                        </h3>

                        <div class="auth-image">
                            <img
                                src="{{ asset('backend/assets/images/authentication.svg') }}"
                                class="mx-auto img-fluid"
                                alt="Authentication"
                            >
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- END wrapper -->

</x-guest-layout>
