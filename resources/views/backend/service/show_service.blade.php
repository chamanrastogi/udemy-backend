<x-dashboard-layout>
    @section('title', breadcrumb())

    @php
        $name = 'service';
        $routeName = 'services';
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
                            <h6 class="card-title fw-bold mb-0">Service Details</h6>
                            <div class="d-flex gap-2">
                                <a href="{{ route('services.edit', $service) }}" class="btn btn-primary btn-sm">
                                    <i data-feather="edit" class="icon-xs"></i> Edit
                                </a>
                                <a href="{{ route('services.index') }}" class="btn btn-light btn-sm">
                                    <i data-feather="arrow-left" class="icon-xs"></i> Back
                                </a>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-5 mb-3">
                                @if ($service->image_url)
                                    <img src="{{ $service->image_url }}" alt="{{ $service->service_name }}"
                                        class="img-fluid rounded border w-100" style="object-fit:cover;">
                                @else
                                    <div class="border rounded d-flex align-items-center justify-content-center text-muted"
                                        style="height:220px;">
                                        No image uploaded
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-7">
                                <table class="table table-borderless align-middle mb-0">
                                    <tbody>
                                        <tr>
                                            <th class="ps-0" style="width:140px;">Service Name</th>
                                            <td>{{ $service->service_name }}</td>
                                        </tr>
                                        <tr>
                                            <th class="ps-0">Slug</th>
                                            <td><code>{{ $service->slug }}</code></td>
                                        </tr>
                                        <tr>
                                            <th class="ps-0">Description</th>
                                            <td>{{ $service->service_desc ?: '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th class="ps-0">Icon</th>
                                            <td>
                                                @if ($service->icon)
                                                    <i class="{{ $service->icon }}"></i>
                                                    <code>{{ $service->icon }}</code>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="ps-0">Status</th>
                                            <td>
                                                <span class="badge badge-light-{{ $service->status == 0 ? 'success' : 'danger' }}">
                                                    {{ $service->status == 0 ? 'Active' : 'Deactive' }}
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
