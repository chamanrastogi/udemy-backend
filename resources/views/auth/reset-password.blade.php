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

                                <h4 class="mb-2">Reset Password</h4>
                                <p class="text-muted mb-4">
                                    Enter your email and choose a new password.
                                </p>

                                {{-- Reset Password Form --}}
                                <form method="POST"
                                      action="{{ route('password.store') }}"
                                      class="my-4">
                                    @csrf

                                    {{-- Password Reset Token --}}
                                    <input type="hidden"
                                           name="token"
                                           value="{{ $request->route('token') }}">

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
                                            value="{{ old('email', $request->email) }}"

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

                                    {{-- Password --}}
                                    <div class="form-group mb-3">
                                        <label for="password" class="form-label">
                                            Password
                                        </label>

                                        <input
                                            class="form-control @error('password') is-invalid @enderror"
                                            type="password"
                                            id="password"
                                            name="password"

                                            autocomplete="new-password"
                                            placeholder="Enter your new password"
                                        >

                                        @error('password')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    {{-- Confirm Password --}}
                                    <div class="form-group mb-3">
                                        <label for="password_confirmation" class="form-label">
                                            Confirm Password
                                        </label>

                                        <input
                                            class="form-control @error('password_confirmation') is-invalid @enderror"
                                            type="password"
                                            id="password_confirmation"
                                            name="password_confirmation"

                                            autocomplete="new-password"
                                            placeholder="Confirm your new password"
                                        >

                                        @error('password_confirmation')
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
                                                    Reset Password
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
