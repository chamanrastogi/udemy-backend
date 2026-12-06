<x-dashboard-layout>
    @section('title', 'About Us')

    <div class="seperator-header layout-top-spacing">
        <a href="{{ route('about.edit') }}">
            <h4 class="">About Us</h4>
        </a>
    </div>

    <div class="content-page">
        <div class="content">
            <div class="container-xxl">
                <div class="row">
                    <div class="col-md-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title fw-bold">Update About Us Page</h6>

                                <x-backend.backend_component.about-page-form :$aboutPage />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
