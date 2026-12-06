@props(['isEdit' => false, 'service' => null])

<x-form.form
    :route="$isEdit ? route('services.update', $service) : route('services.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
    <div class="row">
        {{-- Service Name --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="service_name" value="Service Name" />
            <x-form.text-input id="service_name" name="service_name" :value="old('service_name', $service?->service_name)"
                placeholder="Enter service name" required />
            <x-form.input-error :messages="$errors->get('service_name')" class="pt-2 text-danger" />
        </div>

        {{-- Slug --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="slug" value="Slug" />
            <x-form.text-input id="slug" name="slug" :value="old('slug', $service?->slug)"
                placeholder="Leave blank to auto-generate" />
            <small class="text-muted d-block mt-1">Used in URLs. Leave blank to generate from the service name.</small>
            <x-form.input-error :messages="$errors->get('slug')" class="pt-2 text-danger" />
        </div>

        {{-- Description --}}
        <div class="col-12 mb-3">
            <x-form.input-label for="service_desc" value="Description" />
            <x-form.textarea name="service_desc" :value="old('service_desc', $service?->service_desc)"
                placeholder="Enter service description" rows="3" />
            <x-form.input-error :messages="$errors->get('service_desc')" class="pt-2 text-danger" />
        </div>

        {{-- Icon --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="icon" value="Icon Class" />
            <x-form.text-input id="icon" name="icon" :value="old('icon', $service?->icon)"
                placeholder="e.g. mdi mdi-wrench" />
            <small class="text-muted d-block mt-1">Optional icon class from the theme icon set.</small>
            <x-form.input-error :messages="$errors->get('icon')" class="pt-2 text-danger" />
        </div>

        {{-- Status --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="status" value="Status" />
            <x-form.select name="status" :options="[0 => 'Active', 1 => 'Inactive']"
                :selected="old('status', $service?->status ?? 0)" placeholder="Select status" />
            <x-form.input-error :messages="$errors->get('status')" class="pt-2 text-danger" />
        </div>

        {{-- Image --}}
        <div class="col-12 mb-3">
            <x-form.input-label for="image" value="Image" />
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
                class="form-control @error('image') is-invalid @enderror">
            @error('image')
                <span class="invalid-feedback d-block">{{ $message }}</span>
            @enderror
            <small class="text-muted d-block mt-1">
                JPG, PNG or WebP, max 4 MB. Images are resized and optimized automatically.
            </small>
        </div>

        @if ($service?->image_url)
            <div class="col-12 mb-3">
                <x-form.input-label for="current-image" value="Current Image" />
                <img id="current-image" src="{{ $service->image_url }}" alt="{{ $service->service_name }}"
                    class="rounded border" style="max-height:140px;max-width:100%;object-fit:cover;">
            </div>
        @endif
    </div>

    <div class="d-flex flex-wrap gap-2">
        <x-form.button type="submit">
            {{ $isEdit ? 'Update Service' : 'Create Service' }}
        </x-form.button>
        <a href="{{ route('services.index') }}" class="btn btn-light">Cancel</a>
    </div>
</x-form.form>
