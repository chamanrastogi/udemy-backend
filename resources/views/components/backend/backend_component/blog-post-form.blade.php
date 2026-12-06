@props(['isEdit' => false, 'blogPost' => null, 'categories' => []])

<x-form.form
    :route="$isEdit ? route('blog-posts.update', $blogPost) : route('blog-posts.store')"
    :method="$isEdit ? 'PUT' : 'POST'"
    :isEdit="$isEdit"
>
    <div class="row">
        {{-- Category --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="blogcat_id" value="Category" />
            <x-form.select id="blogcat_id" name="blogcat_id" :options="$categories"
                :selected="old('blogcat_id', $blogPost?->blogcat_id)" placeholder="Select category" />
            <x-form.input-error :messages="$errors->get('blogcat_id')" class="pt-2 text-danger" />
        </div>

        {{-- Title --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="post_title" value="Title" />
            <x-form.text-input id="post_title" name="post_title" :value="old('post_title', $blogPost?->post_title)"
                placeholder="Enter post title" />
            <x-form.input-error :messages="$errors->get('post_title')" class="pt-2 text-danger" />
        </div>

        {{-- Slug --}}
        <div class="col-lg-6 mb-3">
            <x-form.input-label for="post_slug" value="Slug" />
            <x-form.text-input id="post_slug" name="post_slug" :value="old('post_slug', $blogPost?->post_slug)"
                placeholder="Leave blank to auto-generate" />
            <small class="text-muted d-block mt-1">Used in URLs. Leave blank to generate from the title.</small>
            <x-form.input-error :messages="$errors->get('post_slug')" class="pt-2 text-danger" />
        </div>

        {{-- Image --}}
        <div class="col-lg-6 mb-3">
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

        {{-- Description --}}
        <div class="col-12 mb-3">
            <x-form.input-label for="long_descp" value="Description" />
            <x-form.textarea name="long_descp" :value="old('long_descp', $blogPost?->long_descp)"
                placeholder="Enter post description" rows="6" />
            <x-form.input-error :messages="$errors->get('long_descp')" class="pt-2 text-danger" />
        </div>

        @if ($blogPost?->image_url)
            <div class="col-12 mb-3">
                <x-form.input-label for="current-image" value="Current Image" />
                <img id="current-image" src="{{ $blogPost->image_url }}" alt="{{ $blogPost->post_title }}"
                    class="rounded border" style="max-height:140px;max-width:100%;object-fit:cover;">
            </div>
        @endif
    </div>

    <div class="d-flex flex-wrap gap-2">
        <x-form.button type="submit">
            {{ $isEdit ? 'Update Blog Post' : 'Create Blog Post' }}
        </x-form.button>
        <a href="{{ route('blog-posts.index') }}" class="btn btn-light">Cancel</a>
    </div>
</x-form.form>
