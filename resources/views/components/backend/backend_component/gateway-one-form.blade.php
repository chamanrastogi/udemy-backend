@props(['isEdit' => false, 'gatewayOne' => null])

<x-form.form
    :route="$isEdit ? route('gateway-ones.update', $gatewayOne) : route('gateway-ones.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
    <div class="row">
        {{-- Title --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="title" value="Title" />
            <x-form.text-input id="title" name="title" :value="old('title', $gatewayOne?->title)"
                placeholder="Enter title" required />
            <x-form.input-error :messages="$errors->get('title')" class="pt-2 text-danger" />
        </div>

        {{-- Phone --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="phone" value="Phone" />
            <x-form.text-input id="phone" name="phone" :value="old('phone', $gatewayOne?->phone)"
                placeholder="Enter phone number" required />
            <x-form.input-error :messages="$errors->get('phone')" class="pt-2 text-danger" />
        </div>

        {{-- Image --}}
        <div class="col-12 mb-3">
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

        {{-- Description --}}
        <div class="col-12 mb-3">
            <x-form.input-label for="description" value="Description" />
            <x-form.textarea name="description" :value="old('description', $gatewayOne?->description)"
                placeholder="Enter description" rows="4" />
            <x-form.input-error :messages="$errors->get('description')" class="pt-2 text-danger" />
        </div>

        @if ($gatewayOne?->image_url)
            <div class="col-12 mb-3">
                <x-form.input-label for="current-image" value="Current Image" />
                <img id="current-image" src="{{ $gatewayOne->image_url }}" alt="{{ $gatewayOne->title }}"
                    class="rounded border" style="max-height:140px;max-width:100%;object-fit:cover;">
            </div>
        @endif
    </div>

    <div class="d-flex flex-wrap gap-2">
        <x-form.button type="submit">
            {{ $isEdit ? 'Update Gateway One' : 'Create Gateway One' }}
        </x-form.button>
        <a href="{{ route('gateway-ones.index') }}" class="btn btn-light">Cancel</a>
    </div>
</x-form.form>
