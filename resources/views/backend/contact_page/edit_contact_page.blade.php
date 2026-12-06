<x-dashboard-layout>
    @section('title', 'Contact Us')

    <div class="seperator-header layout-top-spacing">
        <a href="{{ route('contact.edit') }}">
            <h4 class="">Contact Us</h4>
        </a>
    </div>

    <div class="content-page">
        <div class="content">
            <div class="container-xxl">
                <div class="row">
                    <div class="col-md-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title fw-bold">Update Contact Us Page</h6>

                                <x-backend.backend_component.contact-page-form :$contactPage />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
