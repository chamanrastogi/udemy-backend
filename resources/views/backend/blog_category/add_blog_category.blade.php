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

    <div class="content-page">
        <div class="content">
            <div class="container-xxl">

                <div class="row">
                    <div class="col-md-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title fw-bold">Add {{ $title }}</h6>
                                <x-backend.backend_component.blog-category-form :isEdit="false" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
