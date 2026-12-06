<x-dashboard-layout>
    @section('title', 'Site Settings')

    <div class="seperator-header layout-top-spacing">
        <a href="{{ route('settings.edit') }}">
            <h4 class="">Site Settings</h4>
        </a>
    </div>

    <div class="content-page">
        <div class="content">
            <div class="container-xxl">
                <div class="row">
                    <div class="col-md-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title fw-bold">Update Site Settings</h6>

                                <x-backend.backend_component.site-setting-form :$siteSetting />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
