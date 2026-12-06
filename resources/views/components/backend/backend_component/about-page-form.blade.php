@props(['aboutPage' => null])

<x-form.form :route="route('about.update')" method="PUT" :isEdit="true">
    <div class="row">
        {{-- Title --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="title" value="Title" />
            <x-form.text-input id="title" name="title" :value="old('title', $aboutPage?->title)"
                placeholder="Enter page title" />
            <x-form.input-error :messages="$errors->get('title')" class="pt-2 text-danger" />
        </div>

        {{-- Phone --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="phone" value="Phone" />
            <x-form.text-input id="phone" name="phone" :value="old('phone', $aboutPage?->phone)"
                placeholder="Enter phone number" />
            <x-form.input-error :messages="$errors->get('phone')" class="pt-2 text-danger" />
        </div>

        {{-- Description --}}
        <div class="col-12 mb-3">
            <x-form.input-label for="description" value="Description" />
            <x-form.textarea name="description" :value="old('description', $aboutPage?->description)"
                placeholder="Enter page description" rows="5" />
            <x-form.input-error :messages="$errors->get('description')" class="pt-2 text-danger" />
        </div>

        {{-- Highlights --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="setup_growth" value="Setup Growth" />
            <x-form.text-input id="setup_growth" name="setup_growth"
                :value="old('setup_growth', $aboutPage?->setup_growth)" placeholder="Enter setup growth value" />
            <x-form.input-error :messages="$errors->get('setup_growth')" class="pt-2 text-danger" />
        </div>

        <div class="col-lg-6 mb-3">
            <x-form.input-label for="problem_solving" value="Problem Solving" />
            <x-form.text-input id="problem_solving" name="problem_solving"
                :value="old('problem_solving', $aboutPage?->problem_solving)" placeholder="Enter problem solving value" />
            <x-form.input-error :messages="$errors->get('problem_solving')" class="pt-2 text-danger" />
        </div>

        <div class="col-lg-6 mb-3">
            <x-form.input-label for="passive_income" value="Passive Income" />
            <x-form.text-input id="passive_income" name="passive_income"
                :value="old('passive_income', $aboutPage?->passive_income)" placeholder="Enter passive income value" />
            <x-form.input-error :messages="$errors->get('passive_income')" class="pt-2 text-danger" />
        </div>

        <div class="col-lg-6 mb-3">
            <x-form.input-label for="goal_achiever" value="Goal Achiever" />
            <x-form.text-input id="goal_achiever" name="goal_achiever"
                :value="old('goal_achiever', $aboutPage?->goal_achiever)" placeholder="Enter goal achiever value" />
            <x-form.input-error :messages="$errors->get('goal_achiever')" class="pt-2 text-danger" />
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

        @if ($aboutPage?->image_url)
            <div class="col-12 mb-3">
                <x-form.input-label for="current-image" value="Current Image" />
                <img id="current-image" src="{{ $aboutPage->image_url }}" alt="{{ $aboutPage->title }}"
                    class="rounded border" style="max-height:160px;max-width:100%;object-fit:cover;">
            </div>
        @endif
    </div>

    <div class="d-flex flex-wrap gap-2">
        <x-form.button type="submit">Update About Page</x-form.button>
    </div>
</x-form.form>
