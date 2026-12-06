@props(['isEdit' => false, 'gatewayTwo' => null])

<x-form.form
    :route="$isEdit ? route('gateway-twos.update', $gatewayTwo) : route('gateway-twos.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
    <div class="row">
        {{-- Title --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="title" value="Title" />
            <x-form.text-input id="title" name="title" :value="old('title', $gatewayTwo?->title)"
                placeholder="Enter title" required />
            <x-form.input-error :messages="$errors->get('title')" class="pt-2 text-danger" />
        </div>

        {{-- Project --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="project" value="Project" />
            <x-form.text-input id="project" name="project" :value="old('project', $gatewayTwo?->project)"
                placeholder="Enter project" required />
            <x-form.input-error :messages="$errors->get('project')" class="pt-2 text-danger" />
        </div>

        {{-- Review --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="review" value="Review" />
            <x-form.text-input id="review" name="review" :value="old('review', $gatewayTwo?->review)"
                placeholder="Enter review" required />
            <x-form.input-error :messages="$errors->get('review')" class="pt-2 text-danger" />
        </div>

        {{-- Experience --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="exerience" value="Experience" />
            <x-form.text-input id="exerience" name="exerience" :value="old('exerience', $gatewayTwo?->exerience)"
                placeholder="Enter experience" required />
            <x-form.input-error :messages="$errors->get('exerience')" class="pt-2 text-danger" />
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
            <x-form.textarea name="description" :value="old('description', $gatewayTwo?->description)"
                placeholder="Enter description" rows="4" />
            <x-form.input-error :messages="$errors->get('description')" class="pt-2 text-danger" />
        </div>

        @if ($gatewayTwo?->image_url)
            <div class="col-12 mb-3">
                <x-form.input-label for="current-image" value="Current Image" />
                <img id="current-image" src="{{ $gatewayTwo->image_url }}" alt="{{ $gatewayTwo->title }}"
                    class="rounded border" style="max-height:140px;max-width:100%;object-fit:cover;">
            </div>
        @endif
    </div>

    <div class="d-flex flex-wrap gap-2">
        <x-form.button type="submit">
            {{ $isEdit ? 'Update Gateway Two' : 'Create Gateway Two' }}
        </x-form.button>
        <a href="{{ route('gateway-twos.index') }}" class="btn btn-light">Cancel</a>
    </div>
</x-form.form>
