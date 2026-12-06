<div class="card border mb-0">

    <div class="card-header">
        <div class="row align-items-center">
            <div class="col">
                <h4 class="card-title mb-0">Change Password</h4>
            </div><!--end col-->
        </div>
    </div>

    <form method="post" action="{{ route('password.update') }}" class="card-body mb-0">
        @csrf
        @method('put')

        @if (session('status') === 'password-updated')
            <div class="alert alert-success py-2 mb-3">{{ __('Password updated.') }}</div>
        @endif

        <div class="form-group mb-3 row">
            <label class="form-label" for="update_password_current_password">{{ __('Old Password') }}</label>
            <div class="col-lg-12 col-xl-12">
                <input id="update_password_current_password" name="current_password" type="password" class="form-control @if ($errors->updatePassword->has('current_password')) is-invalid @endif" placeholder="{{ __('Old Password') }}" autocomplete="current-password">
                @if ($errors->updatePassword->has('current_password'))
                    <div class="invalid-feedback">{{ $errors->updatePassword->first('current_password') }}</div>
                @endif
            </div>
        </div>

        <div class="form-group mb-3 row">
            <label class="form-label" for="update_password_password">{{ __('New Password') }}</label>
            <div class="col-lg-12 col-xl-12">
                <input id="update_password_password" name="password" type="password" class="form-control @if ($errors->updatePassword->has('password')) is-invalid @endif" placeholder="{{ __('New Password') }}" autocomplete="new-password">
                @if ($errors->updatePassword->has('password'))
                    <div class="invalid-feedback">{{ $errors->updatePassword->first('password') }}</div>
                @endif
            </div>
        </div>

        <div class="form-group mb-3 row">
            <label class="form-label" for="update_password_password_confirmation">{{ __('Confirm Password') }}</label>
            <div class="col-lg-12 col-xl-12">
                <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" placeholder="{{ __('Confirm Password') }}" autocomplete="new-password">
            </div>
        </div>

        <div class="form-group row mb-0">
            <div class="col-lg-12 col-xl-12">
                <button type="submit" class="btn btn-primary">{{ __('Change Password') }}</button>
                <button type="reset" class="btn btn-danger">{{ __('Cancel') }}</button>
            </div>
        </div>
    </form><!--end card-body-->
</div>
