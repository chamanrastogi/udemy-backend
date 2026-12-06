@props(['contactPage' => null])

<x-form.form :route="route('contact.update')" method="PUT" :isEdit="true">
    <div class="row">
        {{-- Name --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="name" value="Name" />
            <x-form.text-input id="name" name="name" :value="old('name', $contactPage?->name)"
                placeholder="Enter name" />
            <x-form.input-error :messages="$errors->get('name')" class="pt-2 text-danger" />
        </div>

        {{-- Subject --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="subject" value="Subject" />
            <x-form.text-input id="subject" name="subject" :value="old('subject', $contactPage?->subject)"
                placeholder="Enter subject" />
            <x-form.input-error :messages="$errors->get('subject')" class="pt-2 text-danger" />
        </div>

        {{-- Email --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="email" value="Email" />
            <x-form.text-input id="email" name="email" type="email" :value="old('email', $contactPage?->email)"
                placeholder="info@example.com" />
            <x-form.input-error :messages="$errors->get('email')" class="pt-2 text-danger" />
        </div>

        {{-- Message --}}
        <div class="col-12 mb-3">
            <x-form.input-label for="message" value="Message" />
            <x-form.textarea name="message" :value="old('message', $contactPage?->message)"
                placeholder="Enter message" rows="5" />
            <x-form.input-error :messages="$errors->get('message')" class="pt-2 text-danger" />
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <x-form.button type="submit">Update Contact Page</x-form.button>
    </div>
</x-form.form>
