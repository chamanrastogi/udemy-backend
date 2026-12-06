<x-guest-layout>

<!-- Begin page -->
<div class="account-page">
    <div class="container-fluid p-0">
        <div class="row align-items-center g-0">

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

                                {{-- Heading --}}
                                <div class="mb-4">
                                    <h4 class="mb-2">Confirm Your Password</h4>
                                    <p class="text-muted">
                                        {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
                                    </p>
                                </div>

                                {{-- Confirm Password Form --}}
                                <form method="POST" action="{{ route('password.confirm') }}" class="my-4">
                                    @csrf

                                    <div class="form-group mb-3">
                                        <label for="password" class="form-label">
                                            Password
                                        </label>

                                        <input
                                            class="form-control @error('password') is-invalid @enderror"
                                            type="password"
                                            id="password"
                                            name="password"

                                            autofocus
                                            autocomplete="current-password"
                                            placeholder="Enter your password"
                                        >

                                        @error('password')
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
                                                    Confirm Password
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                </form>

                                {{-- Back to Dashboard --}}
                                <div class="text-center text-muted">
                                    <p class="mb-0">
                                        <a href="{{ url('/dashboard') }}"
                                           class="text-primary ms-2 fw-medium">
                                            Back to Dashboard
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
