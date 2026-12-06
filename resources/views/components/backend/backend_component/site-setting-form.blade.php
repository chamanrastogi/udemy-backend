@props(['siteSetting' => null])

<x-form.form :route="route('settings.update')" method="PUT" :isEdit="true">
    <div class="row">
        {{-- Email --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="email" value="Email" />
            <x-form.text-input id="email" name="email" type="email" :value="old('email', $siteSetting?->email)"
                placeholder="info@example.com" />
            <x-form.input-error :messages="$errors->get('email')" class="pt-2 text-danger" />
        </div>

        {{-- Phone --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="phone" value="Phone" />
            <x-form.text-input id="phone" name="phone" :value="old('phone', $siteSetting?->phone)"
                placeholder="+1 234 567 890" />
            <x-form.input-error :messages="$errors->get('phone')" class="pt-2 text-danger" />
        </div>

        {{-- Facebook --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="facebook" value="Facebook" />
            <x-form.text-input id="facebook" name="facebook" :value="old('facebook', $siteSetting?->facebook)"
                placeholder="https://facebook.com/your-page" />
            <x-form.input-error :messages="$errors->get('facebook')" class="pt-2 text-danger" />
        </div>

        {{-- YouTube --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="youtube" value="YouTube" />
            <x-form.text-input id="youtube" name="youtube" :value="old('youtube', $siteSetting?->youtube)"
                placeholder="https://youtube.com/@your-channel" />
            <x-form.input-error :messages="$errors->get('youtube')" class="pt-2 text-danger" />
        </div>

        {{-- Footer Message --}}
        <div class="col-12 mb-3">
            <x-form.input-label for="footer_message" value="Footer Message" />
            <x-form.textarea name="footer_message" :value="old('footer_message', $siteSetting?->footer_message)"
                placeholder="Enter footer message" rows="3" />
            <x-form.input-error :messages="$errors->get('footer_message')" class="pt-2 text-danger" />
        </div>

        {{-- Address --}}
        <div class="col-12 mb-3">
            <x-form.input-label for="address" value="Address" />
            <x-form.textarea name="address" :value="old('address', $siteSetting?->address)"
                placeholder="Enter address" rows="3" />
            <x-form.input-error :messages="$errors->get('address')" class="pt-2 text-danger" />
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <x-form.button type="submit">Update Settings</x-form.button>
    </div>
</x-form.form>
