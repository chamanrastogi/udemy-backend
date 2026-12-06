<x-dashboard-layout>
    @section('title', breadcrumb())

    @php
        $name = 'gateway_two';
        $routeName = 'gateway-twos';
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
                            <h6 class="card-title fw-bold mb-0">Gateway Two Details</h6>
                            <div class="d-flex gap-2">
                                <a href="{{ route('gateway-twos.edit', $gatewayTwo) }}" class="btn btn-primary btn-sm">
                                    <i data-feather="edit" class="icon-xs"></i> Edit
                                </a>
                                <a href="{{ route('gateway-twos.index') }}" class="btn btn-light btn-sm">
                                    <i data-feather="arrow-left" class="icon-xs"></i> Back
                                </a>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-5 mb-3">
                                @if ($gatewayTwo->image_url)
                                    <img src="{{ $gatewayTwo->image_url }}" alt="{{ $gatewayTwo->title }}"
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
                                            <th class="ps-0" style="width:140px;">Title</th>
                                            <td>{{ $gatewayTwo->title }}</td>
                                        </tr>
                                        <tr>
                                            <th class="ps-0">Project</th>
                                            <td>{{ $gatewayTwo->project }}</td>
                                        </tr>
                                        <tr>
                                            <th class="ps-0">Review</th>
                                            <td>{{ $gatewayTwo->review }}</td>
                                        </tr>
                                        <tr>
                                            <th class="ps-0">Experience</th>
                                            <td>{{ $gatewayTwo->exerience }}</td>
                                        </tr>
                                        <tr>
                                            <th class="ps-0">Description</th>
                                            <td>{!! nl2br(e($gatewayTwo->description ?: '-')) !!}</td>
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
