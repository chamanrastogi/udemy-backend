<x-dashboard-layout>
    @section('title', 'Profile')

    @php
        $activeTab = $errors->any() || session('status') ? 'setting' : 'about';
    @endphp

    <div class="content-page">
        <div class="content">

            <!-- Start Content-->
            <div class="container-xxl">
                <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                    <div class="flex-grow-1">
                        <h4 class="fs-18 fw-semibold m-0">Profile</h4>
                    </div>

                    <div class="text-end">
                        <ol class="breadcrumb m-0 py-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Profile</li>
                        </ol>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">

                            <div class="card-body">

                                <div class="align-items-center">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $user->avatar_url }}" class="rounded-circle avatar-xxl img-thumbnail float-start" alt="{{ $user->display_name }}">

                                        <div class="overflow-hidden ms-4">
                                            <h4 class="m-0 text-dark fs-20">{{ $user->display_name }}</h4>
                                            <p class="my-1 text-muted fs-16">
                                                {{ $user->company ?: __('Member since :date', ['date' => $user->created_at?->format('F Y')]) }}
                                            </p>
                                            <span class="fs-15"><i class="mdi mdi-email me-2 align-middle"></i>{{ $user->email }}</span>
                                            @if ($user->phone)
                                                <span class="fs-15 ms-3"><i class="mdi mdi-phone me-2 align-middle"></i>{{ $user->phone }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <ul class="nav nav-underline border-bottom pt-2" id="pills-tab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link p-2 {{ $activeTab === 'about' ? 'active' : '' }}" id="profile_about_tab" data-bs-toggle="tab" href="#profile_about" role="tab">
                                            <span class="d-block d-sm-none"><i class="mdi mdi-information"></i></span>
                                            <span class="d-none d-sm-block">About</span>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link p-2 {{ $activeTab === 'setting' ? 'active' : '' }}" id="setting_tab" data-bs-toggle="tab" href="#profile_setting" role="tab">
                                            <span class="d-block d-sm-none"><i class="mdi mdi-cog"></i></span>
                                            <span class="d-none d-sm-block">Setting</span>
                                        </a>
                                    </li>
                                </ul>

                                <div class="tab-content text-muted bg-white">
                                    <div class="tab-pane pt-4 {{ $activeTab === 'about' ? 'active show' : '' }}" id="profile_about" role="tabpanel">
                                        <div class="row">
                                            <div class="col-md-6 col-sm-6 mb-4">
                                                <div class="">
                                                    <h5 class="fs-16 text-dark fw-semibold mb-3 text-capitalize">About me</h5>
                                                    <p>
                                                        {{ __('Hi, I am :name. Use the Setting tab to keep your personal information, contact details and profile photo up to date.', ['name' => $user->display_name]) }}
                                                    </p>
                                                </div>

                                                <div class="skills-details mt-3">
                                                    <h6 class="text-uppercase fs-13">Skills</h6>

                                                    <div class="d-flex flex-wrap gap-2">
                                                        <span class="badge bg-light px-3 text-dark py-2 fw-semibold">User Interface</span>
                                                        <span class="badge bg-light px-3 text-dark py-2 fw-semibold">User Experience</span>
                                                        <span class="badge bg-light px-3 text-dark py-2 fw-semibold">Interaction Design </span>
                                                        <span class="badge bg-light px-3 text-dark py-2 fw-semibold">3D Design</span>
                                                        <span class="badge bg-light px-3 text-dark py-2 fw-semibold">Information Architecture</span>
                                                        <span class="badge bg-light px-3 text-dark py-2 fw-semibold">User Research</span>
                                                        <span class="badge bg-light px-3 text-dark py-2 fw-semibold">Wireframing</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6 col-sm-6 mb-4">
                                                <h5 class="fs-16 text-dark fw-semibold mb-3 text-capitalize">Contact Details</h5>

                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <div class="profile-email">
                                                            <h6 class="text-uppercase fs-13">Email Address</h6>
                                                            <a href="mailto:{{ $user->email }}" class="text-primary fs-14 text-decoration-underline">{{ $user->email }}</a>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="profile-email">
                                                            <h6 class="text-uppercase fs-13">Phone</h6>
                                                            @if ($user->phone)
                                                                <a href="tel:{{ $user->phone }}" class="fs-14">{{ $user->phone }}</a>
                                                            @else
                                                                <span class="fs-14 text-muted">{{ __('Not provided') }}</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="profile-email">
                                                            <h6 class="text-uppercase fs-13">Location</h6>
                                                            <span class="fs-14">{{ $user->city ?: __('Not provided') }}</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row mt-3">
                                                    <div class="col-sm-6">
                                                        <div class="profile-email">
                                                            <h6 class="text-uppercase fs-13">Company</h6>
                                                            <span class="fs-14">{{ $user->company ?: __('Not provided') }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="profile-email">
                                                            <h6 class="text-uppercase fs-13">Address</h6>
                                                            <span class="fs-14">{{ $user->address ?: __('Not provided') }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="profile-email">
                                                            <h6 class="text-uppercase fs-13">Social Media</h6>
                                                            <ul class="social-list list-inline mt-0 mb-0">
                                                                <li class="list-inline-item">
                                                                    <a href="javascript: void(0);" class="social-item border-primary text-primary justify-content-center align-content-center"><i class="mdi mdi-facebook fs-14"></i></a>
                                                                </li>
                                                                <li class="list-inline-item">
                                                                    <a href="javascript: void(0);" class="social-item border-danger text-danger justify-content-center align-content-center"><i class="mdi mdi-google fs-14"></i></a>
                                                                </li>
                                                                <li class="list-inline-item">
                                                                    <a href="javascript: void(0);" class="social-item border-info text-info justify-content-center align-content-center"><i class="mdi mdi-twitter fs-14"></i></a>
                                                                </li>
                                                                <li class="list-inline-item">
                                                                    <a href="javascript: void(0);" class="social-item border-secondary text-secondary justify-content-center align-content-center"><i class="mdi mdi-github fs-14"></i></a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="skills-details mt-3">
                                                    <h6 class="text-uppercase fs-13">Fluent In</h6>

                                                    <div class="d-flex flex-wrap gap-2">
                                                        <span class="badge bg-light px-3 py-2 text-dark fw-semibold">English</span>
                                                        <span class="badge bg-light px-3 py-2 text-dark fw-semibold">Madrian</span>
                                                        <span class="badge bg-light px-3 py-2 text-dark fw-semibold">Spanish</span>
                                                        <span class="badge bg-light px-3 py-2 text-dark fw-semibold">French</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                                <div class="row">
                                                    <div class="col-md-6 col-sm-6 col-md-6 mb-0">
                                                        <div class="">
                                                            <h5 class="fs-16 text-dark fw-semibold mb-3 text-capitalize">Projects</h5>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-6">
                                                                <div class="card border">
                                                                    <div class="card-body">
                                                                        <h4 class="m-0 fw-semibold text-dark fs-16">Website Developing</h4>
                                                                        <div class="row mt-2 d-flex align-items-center">
                                                                            <div class="col">
                                                                                <h5 class="fs-20 mt-1 fw-bold">$12,000</h5>
                                                                                <p class="mb-0 text-muted">Total Budget</p>
                                                                            </div>
                                                                            <div class="col-auto">
                                                                                <a href="#" class="btn btn-sm btn-outline-dark px-3">More Details</a>
                                                                            </div>
                                                                        </div>
                                                                    </div><!--end card-body-->
                                                                </div>
                                                            </div>

                                                            <div class="col-6">
                                                                <div class="card border">
                                                                    <div class="card-body">
                                                                        <h4 class="m-0 fw-semibold text-dark fs-16">Algorithm Developing</h4>
                                                                        <div class="row mt-2 d-flex align-items-center">
                                                                            <div class="col">
                                                                                <h5 class="fs-20 mt-1 fw-bold">$35,800</h5>
                                                                                <p class="mb-0 text-muted">Total Budget</p>
                                                                            </div>
                                                                            <div class="col-auto">
                                                                                <a href="#" class="btn btn-sm btn-outline-dark px-3">More Details</a>
                                                                            </div>
                                                                        </div>
                                                                    </div><!--end card-body-->
                                                                </div>
                                                            </div>

                                                            <div class="col-6">
                                                                <div class="card border mb-0">
                                                                    <div class="card-body ">
                                                                        <h4 class="m-0 fw-semibold text-dark fs-16">Digital Marketing</h4>
                                                                        <div class="row mt-2 d-flex align-items-center">
                                                                            <div class="col">
                                                                                <h5 class="fs-20 mt-1 fw-bold">$8,000</h5>
                                                                                <p class="mb-0 text-muted">Total Budget</p>
                                                                            </div>
                                                                            <div class="col-auto">
                                                                                <a href="#" class="btn btn-sm btn-outline-dark px-3">More Details</a>
                                                                            </div>
                                                                        </div>
                                                                    </div><!--end card-body-->
                                                                </div>
                                                            </div>

                                                            <div class="col-6">
                                                                <div class="card border mb-0">
                                                                    <div class="card-body">
                                                                        <h4 class="m-0 fw-semibold text-dark fs-16">Mobile Developing</h4>
                                                                        <div class="row mt-2 d-flex align-items-center">
                                                                            <div class="col">
                                                                                <h5 class="fs-20 mt-1 fw-bold">$16,000</h5>
                                                                                <p class="mb-0 text-muted">Total Budget</p>
                                                                            </div>
                                                                            <div class="col-auto align-content-end">
                                                                                <a href="#" class="btn btn-sm btn-outline-dark px-3">More Details</a>
                                                                            </div>
                                                                        </div>
                                                                    </div><!--end card-body-->
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div><!-- end project -->

                                                    <div class="col-md-6 col-sm-6 col-md-6 mb-0">
                                                        <div class="">
                                                            <h5 class="fs-16 text-dark fw-semibold mb-3 text-capitalize">Expertise</h5>
                                                        </div>

                                                        <div class="row align-items-center g-0">
                                                            <div class="col-sm-3">
                                                                <p class="text-truncate mt-1 mb-0"><i class="mdi mdi-circle-medium text-primary me-2"></i> Photoshop </p>
                                                            </div>

                                                            <div class="col-sm-9">
                                                                <div class="progress mt-1" style="height: 8px;">
                                                                    <div class="progress-bar progress-bar bg-primary rounded" role="progressbar" style="width: 72%" aria-valuenow="52" aria-valuemin="0" aria-valuemax="52">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row align-items-center g-0 mt-3">
                                                            <div class="col-sm-3">
                                                                <p class="text-truncate mt-1 mb-0"><i class="mdi mdi-circle-medium text-primary me-2"></i> illustrator </p>
                                                            </div>
                                                            <div class="col-sm-9">
                                                                <div class="progress mt-1" style="height: 8px;">
                                                                    <div class="progress-bar progress-bar bg-primary rounded" role="progressbar" style="width: 45%" aria-valuenow="45" aria-valuemin="0" aria-valuemax="45">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row align-items-center g-0 mt-3">
                                                            <div class="col-sm-3">
                                                                <p class="text-truncate mt-1 mb-0"><i class="mdi mdi-circle-medium text-primary me-2"></i> HTML </p>
                                                            </div>
                                                            <div class="col-sm-9">
                                                                <div class="progress mt-1" style="height: 8px;">
                                                                    <div class="progress-bar progress-bar bg-primary rounded" role="progressbar" style="width: 68%" aria-valuenow="48" aria-valuemin="0" aria-valuemax="48">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row align-items-center g-0 mt-3">
                                                            <div class="col-sm-3">
                                                                <p class="text-truncate mt-1 mb-0"><i class="mdi mdi-circle-medium text-primary me-2"></i> CSS </p>
                                                            </div>
                                                            <div class="col-sm-9">
                                                                <div class="progress mt-1" style="height: 8px;">
                                                                    <div class="progress-bar progress-bar bg-primary rounded" role="progressbar" style="width: 78%" aria-valuenow="78" aria-valuemin="0" aria-valuemax="78">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row align-items-center g-0 mt-3">
                                                            <div class="col-sm-3">
                                                                <p class="text-truncate mt-1 mb-0"><i class="mdi mdi-circle-medium text-primary me-2"></i> Javascript </p>
                                                            </div>
                                                            <div class="col-sm-9">
                                                                <div class="progress mt-1" style="height: 8px;">
                                                                    <div class="progress-bar progress-bar bg-primary rounded" role="progressbar" style="width: 63%" aria-valuenow="63" aria-valuemin="0" aria-valuemax="63">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row align-items-center g-0 mt-3">
                                                            <div class="col-sm-3">
                                                                <p class="text-truncate mt-1 mb-0"><i class="mdi mdi-circle-medium text-primary me-2"></i> Php </p>
                                                            </div>
                                                            <div class="col-sm-9">
                                                                <div class="progress mt-1" style="height: 8px;">
                                                                    <div class="progress-bar progress-bar bg-primary rounded" role="progressbar" style="width: 48%" aria-valuenow="48" aria-valuemin="0" aria-valuemax="48">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div><!-- end skill -->
                                                </div>

                                    </div><!-- end About -->


                                    <div class="tab-pane pt-4 {{ $activeTab === 'setting' ? 'active show' : '' }}" id="profile_setting" role="tabpanel">
                                        <div class="row">

                                            <div class="col-lg-6 col-xl-6 mb-4 mb-lg-0">
                                                @include('profile.partials.update-profile-information-form')
                                            </div>

                                            <div class="col-lg-6 col-xl-6">
                                                @include('profile.partials.update-password-form')
                                            </div>

                                        </div>

                                        <div class="row mt-3">
                                            <div class="col-12">
                                                @include('profile.partials.delete-user-form')
                                            </div>
                                        </div>
                                    </div> <!-- end Setting -->

                                </div> <!-- Tab panes -->
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!-- container-fluid -->
        </div>
        <!-- content -->
    </div>
    <!-- ============================================================== -->
    <!-- End Page content -->
    <!-- ============================================================== -->
</x-dashboard-layout>
