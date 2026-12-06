@props(['isEdit' => false, 'slider' => null])

<x-form.form
    :route="$isEdit ? route('sliders.update', $slider) : route('sliders.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
    <div class="row">
        {{-- Heading --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="heading" value="Heading" />
            <x-form.text-input id="heading" name="heading" :value="old('heading', $slider?->heading)"
                placeholder="Enter slider heading" required />
            <x-form.input-error :messages="$errors->get('heading')" class="pt-2 text-danger" />
        </div>

        {{-- Link --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="link" value="Link" />
            <x-form.text-input id="link" name="link" :value="old('link', $slider?->link)"
                placeholder="https://example.com" />
            <x-form.input-error :messages="$errors->get('link')" class="pt-2 text-danger" />
        </div>

        {{-- Description --}}
        <div class="col-12 mb-3">
            <x-form.input-label for="description" value="Description" />
            <x-form.textarea name="description" :value="old('description', $slider?->description)"
                placeholder="Enter slider description" rows="3" />
            <x-form.input-error :messages="$errors->get('description')" class="pt-2 text-danger" />
        </div>

        {{-- Status --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="status" value="Status" />
            <x-form.select name="status" :options="[0 => 'Active', 1 => 'Inactive']"
                :selected="old('status', $slider?->status ?? 0)" placeholder="Select status" />
            <x-form.input-error :messages="$errors->get('status')" class="pt-2 text-danger" />
        </div>

        {{-- Image --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="image" value="Image" />
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
                class="form-control @error('image') is-invalid @enderror" @required(! $isEdit)>
            @error('image')
                <span class="invalid-feedback d-block">{{ $message }}</span>
            @enderror
            <small class="text-muted d-block mt-1">
                JPG, PNG or WebP, max 4 MB. Images are resized and optimized automatically.
            </small>
        </div>

        @if ($slider?->image_url)
            <div class="col-12 mb-3">
                <x-form.input-label for="current-image" value="Current Image" />
                <img id="current-image" src="{{ $slider->image_url }}" alt="{{ $slider->heading }}"
                    class="rounded border" style="max-height:140px;max-width:100%;object-fit:cover;">
            </div>
        @endif
    </div>

    <div class="d-flex flex-wrap gap-2">
        <x-form.button type="submit">
            {{ $isEdit ? 'Update Slider' : 'Create Slider' }}
        </x-form.button>
        <a href="{{ route('sliders.index') }}" class="btn btn-light">Cancel</a>
    </div>
</x-form.form>
