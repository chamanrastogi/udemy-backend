<x-dashboard-layout>
    @section('title', breadcrumb())

    @php
        $name = 'blog_category';
        $routeName = 'blog-categories';
        $title = Str::headline($name);
    @endphp

    <div class="seperator-header layout-top-spacing">
        <a href="{{ route($routeName . '.index') }}">
            <h4 class="">Show {{ $title }}</h4>
        </a>
    </div>

    <div class="page-content">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="card-title fw-bold mb-0">Blog Category Details</h6>
                            <div class="d-flex gap-2">
                                <a href="{{ route('blog-categories.edit', $blogCategory) }}" class="btn btn-primary btn-sm">
                                    <i data-feather="edit" class="icon-xs"></i> Edit
                                </a>
                                <a href="{{ route('blog-categories.index') }}" class="btn btn-light btn-sm">
                                    <i data-feather="arrow-left" class="icon-xs"></i> Back
                                </a>
                            </div>
                        </div>

                        <table class="table table-borderless align-middle mb-0">
                            <tbody>
                                <tr>
                                    <th class="ps-0" style="width:180px;">Blog Category</th>
                                    <td>{{ $blogCategory->blog_category }}</td>
                                </tr>
                                <tr>
                                    <th class="ps-0">Slug</th>
                                    <td><code>{{ $blogCategory->slug }}</code></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
