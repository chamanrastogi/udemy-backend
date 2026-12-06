<x-guest-layout>

<!-- Begin page -->
<div class="account-page">
    <div class="container-fluid p-0">
        <div class="row align-items-center g-0">

            {{-- Left Side --}}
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

                                <h4 class="mb-2">Verify Your Email</h4>

                                <p class="text-muted mb-4">
                                    {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
                                </p>

                                {{-- Verification Status --}}
                                @if (session('status') == 'verification-link-sent')
                                    <div class="alert alert-success mb-4" role="alert">
                                        {{ __('A new verification link has been sent to the email address you provided during registration.') }}
                                    </div>
                                @endif

                                {{-- Resend Verification Email --}}
                                <form method="POST" action="{{ route('verification.send') }}" class="my-4">
                                    @csrf

                                    <div class="form-group mb-3">
                                        <div class="d-grid">
                                            <button class="btn btn-primary" type="submit">
                                                Resend Verification Email
                                            </button>
                                        </div>
                                    </div>
                                </form>

                                {{-- Logout --}}
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <div class="text-center text-muted">
                                        <button
                                            type="submit"
                                            class="btn btn-link text-muted text-decoration-none p-0"
                                        >
                                            <i class="fa-solid fa-arrow-right-from-bracket me-1"></i>
                                            Log Out
                                        </button>
                                    </div>
                                </form>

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
