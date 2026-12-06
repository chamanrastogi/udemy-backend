@props(['isEdit' => false, 'testimonial' => null])

<x-form.form
    :route="$isEdit ? route('testimonials.update', $testimonial) : route('testimonials.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
    <div class="row">
        {{-- Name --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="name" value="Name" />
            <x-form.text-input id="name" name="name" :value="old('name', $testimonial?->name)"
                placeholder="Enter person name" required />
            <x-form.input-error :messages="$errors->get('name')" class="pt-2 text-danger" />
        </div>

        {{-- Position --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="position" value="Position" />
            <x-form.text-input id="position" name="position" :value="old('position', $testimonial?->position)"
                placeholder="e.g. CEO, Acme Inc." required />
            <x-form.input-error :messages="$errors->get('position')" class="pt-2 text-danger" />
        </div>

        {{-- Message --}}
        <div class="col-12 mb-3">
            <x-form.input-label for="message" value="Message" />
            <x-form.textarea name="message" :value="old('message', $testimonial?->message)"
                placeholder="Enter testimonial message" rows="4" />
            <x-form.input-error :messages="$errors->get('message')" class="pt-2 text-danger" />
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <x-form.button type="submit">
            {{ $isEdit ? 'Update Testimonial' : 'Create Testimonial' }}
        </x-form.button>
        <a href="{{ route('testimonials.index') }}" class="btn btn-light">Cancel</a>
    </div>
</x-form.form>
