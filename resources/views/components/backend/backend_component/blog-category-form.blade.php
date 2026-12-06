@props(['isEdit' => false, 'blogCategory' => null])

<x-form.form
    :route="$isEdit ? route('blog-categories.update', $blogCategory) : route('blog-categories.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
    <div class="row">
        {{-- Category --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="blog_category" value="Category Name" />
            <x-form.text-input id="blog_category" name="blog_category"
                :value="old('blog_category', $blogCategory?->blog_category)"
                placeholder="Enter category name" required />
            <x-form.input-error :messages="$errors->get('blog_category')" class="pt-2 text-danger" />
        </div>

        {{-- Slug --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="slug" value="Slug" />
            <x-form.text-input id="slug" name="slug" :value="old('slug', $blogCategory?->slug)"
                placeholder="Leave blank to auto-generate" />
            <small class="text-muted d-block mt-1">Used in URLs. Leave blank to generate from the category name.</small>
            <x-form.input-error :messages="$errors->get('slug')" class="pt-2 text-danger" />
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <x-form.button type="submit">
            {{ $isEdit ? 'Update Blog Category' : 'Create Blog Category' }}
        </x-form.button>
        <a href="{{ route('blog-categories.index') }}" class="btn btn-light">Cancel</a>
    </div>
</x-form.form>
