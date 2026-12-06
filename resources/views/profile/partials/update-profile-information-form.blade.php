<div class="card border mb-0">

    @php
        $fallbackFirstName = \Illuminate\Support\Str::before($user->name, ' ');
        $fallbackLastName = \Illuminate\Support\Str::contains($user->name, ' ')
            ? \Illuminate\Support\Str::after($user->name, ' ')
            : '';
    @endphp

    <div class="card-header">
        <div class="row align-items-center">
            <div class="col">
                <h4 class="card-title mb-0">Personal Information</h4>
            </div><!--end col-->
        </div>
    </div>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="card-body mb-0">
        @csrf
        @method('patch')

        @if (session('status') === 'profile-updated')
            <div class="alert alert-success py-2 mb-3">{{ __('Profile updated.') }}</div>
        @endif

        <div class="form-group mb-3 row">
            <label class="form-label" for="avatar">{{ __('Profile Photo') }}</label>
            <div class="col-lg-12 col-xl-12">
                <div class="d-flex align-items-center">
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->display_name }}" class="rounded-circle me-3" style="height: 64px; width: 64px; object-fit: cover;">

                    <div class="flex-grow-1">
                        <input id="avatar" name="avatar" type="file" accept="image/*" class="form-control @error('avatar') is-invalid @enderror">
                        @error('avatar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">{{ __('JPG, PNG or WEBP up to 2 MB. Leave empty to keep the current photo.') }}</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group mb-3 row">
            <label class="form-label" for="first_name">{{ __('First Name') }}</label>
            <div class="col-lg-12 col-xl-12">
                <input id="first_name" name="first_name" type="text" value="{{ old('first_name', $user->first_name ?? $fallbackFirstName) }}" class="form-control @error('first_name') is-invalid @enderror" required autofocus autocomplete="given-name">
                @error('first_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group mb-3 row">
            <label class="form-label" for="last_name">{{ __('Last Name') }}</label>
            <div class="col-lg-12 col-xl-12">
                <input id="last_name" name="last_name" type="text" value="{{ old('last_name', $user->last_name ?? $fallbackLastName) }}" class="form-control @error('last_name') is-invalid @enderror" autocomplete="family-name">
                @error('last_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group mb-3 row">
            <label class="form-label" for="phone">{{ __('Contact Phone') }}</label>
            <div class="col-lg-12 col-xl-12">
                <div class="input-group">
                    <span class="input-group-text"><i class="mdi mdi-phone-outline"></i></span>
                    <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" class="form-control @error('phone') is-invalid @enderror" placeholder="{{ __('Phone') }}" autocomplete="tel">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="form-group mb-3 row">
            <label class="form-label" for="email">{{ __('Email Address') }}</label>
            <div class="col-lg-12 col-xl-12">
                <div class="input-group">
                    <span class="input-group-text"><i class="mdi mdi-email"></i></span>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" placeholder="{{ __('Email') }}" required autocomplete="username">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="form-group mb-3 row">
            <label class="form-label" for="company">{{ __('Company') }}</label>
            <div class="col-lg-12 col-xl-12">
                <input id="company" name="company" type="text" value="{{ old('company', $user->company) }}" class="form-control @error('company') is-invalid @enderror" autocomplete="organization">
                @error('company')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group mb-3 row">
            <label class="form-label" for="city">{{ __('City') }}</label>
            <div class="col-lg-12 col-xl-12">
                <input id="city" name="city" type="text" value="{{ old('city', $user->city) }}" class="form-control @error('city') is-invalid @enderror" autocomplete="address-level2">
                @error('city')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group mb-3 row">
            <label class="form-label" for="address">{{ __('Address') }}</label>
            <div class="col-lg-12 col-xl-12">
                <input id="address" name="address" type="text" value="{{ old('address', $user->address) }}" class="form-control @error('address') is-invalid @enderror" autocomplete="street-address">
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group row mb-0">
            <div class="col-lg-12 col-xl-12">
                <button type="submit" class="btn btn-primary">{{ __('Save Changes') }}</button>
            </div>
        </div>
    </form><!--end card-body-->
</div>
