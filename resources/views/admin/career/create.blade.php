@extends('admin.layouts.master')
@section('title', $title)
@section('content')

    <!-- Start Content-->
    <div class="container-fluid">

        <!-- start page title -->
        <!-- Include page breadcrumb -->
        @include('admin.inc.breadcrumb')
        <!-- end page title -->


        <div class="row">
            <div class="col-12">
                <a href="{{ route($route . '.index') }}" class="btn btn-info">{{ __('dashboard.back') }}</a>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="header-title">{{ __('dashboard.add') }} {{ $title }}</h4>
                    </div>
                    <form class="needs-validation" novalidate action="{{ route($route . '.store') }}" method="post"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">

                            <!-- Form Start -->
                            <div class="form-group">
                                <label for="title">{{ __('dashboard.title') }} <span>*</span></label>
                                <input type="text" class="form-control" name="title" id="title"
                                    value="{{ old('title') }}" required>

                                <div class="invalid-feedback">
                                    {{ __('dashboard.please_provide') }} {{ __('dashboard.title') }}
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="job_description">{{ __('dashboard.description') }} <span>*</span></label>
                                <textarea class="form-control summernote" name="job_description" id="job_description" rows="8" required>{{ old('job_description') }}</textarea>
                                <div class="invalid-feedback">
                                    {{ __('dashboard.please_provide') }} {{ __('dashboard.description') }}
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="title">Location <span>*</span></label>
                                <input type="text" class="form-control" name="location" id="location"
                                    value="{{ old('location') }}" required>

                                <div class="invalid-feedback">
                                    {{ __('dashboard.location') }} {{ __('dashboard.location') }}
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="title">Department<span>*</span></label>
                                <input type="text" class="form-control" name="department" id="department"
                                    value="{{ old('department') }}" required>

                                <div class="invalid-feedback">
                                    {{ __('dashboard.please_provide') }} {{ __('dashboard.department') }}
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="title">Type</label>
                                <input type="text" class="form-control" name="type" id="type"
                                    value="{{ old('type') }}" required>

                                <div class="invalid-feedback">
                                    {{ __('dashboard.please_provide') }} {{ __('dashboard.type') }}
                                </div>
                            </div>




                        </div>
                        <div class="card-footer">
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">{{ __('dashboard.save') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div><!-- end col-->
        </div>
        <!-- end row-->


    </div> <!-- container -->
    <!-- End Content-->

@endsection
