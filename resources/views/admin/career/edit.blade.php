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
                        <h4 class="header-title">{{ __('dashboard.edit') }} {{ $title }}</h4>
                    </div>
                    <form class="needs-validation" novalidate action="{{ route($route . '.update', $row->id) }}"
                        method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <!-- Language Selection Dropdown -->
                            <div class="form-group">
                                <label for="language">{{ __('dashboard.select_language') }}</label>
                                <select class="form-control" id="language">
                                    <option value="en" selected>English</option>
                                    <option value="bn">বাংলা</option>
                                </select>
                            </div>
                    
                           <!-- Form Start -->
                            <div class="form-group lang-content lang-en">
                                <label for="title">{{ __('dashboard.title') }} <span>*</span></label>
                                <input type="text" class="form-control" name="title" id="title" value="{{$row->title}}"
                                    value="{{ old('title') }}" required>

                                <div class="invalid-feedback">
                                    {{ __('dashboard.please_provide') }} {{ __('dashboard.title') }}
                                </div>
                            </div>
                            
                            <div class="form-group lang-content lang-bn d-none">
                                <label for="title_bn"> শিরোনাম</label>
                                <input type="text" class="form-control" name="title_bn" id="title_bn"
                                    value="{{ getTranslatedValue('careers', 'title', $row->id, 'bn') }}">
                            </div>
                            
                            <div class="form-group lang-content lang-en">
                                <label for="job_description">{{ __('dashboard.description') }} <span>*</span></label>
                                <textarea class="form-control summernote" name="job_description" id="job_description" rows="8" required>{!! $row->job_description !!}</textarea>
                                <div class="invalid-feedback">
                                    {{ __('dashboard.please_provide') }} {{ __('dashboard.description') }}
                                </div>
                            </div>
                            
                            <div class="form-group lang-content lang-bn d-none">
                                <label for="job_description_bn">{{ __('dashboard.বিবরণ') }} <span>*</span></label>
                                <textarea class="form-control summernote" name="job_description_bn" id="job_description_bn" rows="8" required>{!! getTranslatedValue('careers', 'job_description', $row->id, 'bn') !!}</textarea>
                                <div class="invalid-feedback">
                                    {{ __('dashboard.please_provide') }} {{ __('dashboard.description') }}
                                </div>
                            </div>
                            
                            <div class="form-group lang-content lang-en">
                                <label for="title">Location <span>*</span></label>
                                <input type="text" class="form-control" name="location" id="location" value="{{$row->location}}"
                                    value="{{ old('location') }}" required>

                                <div class="invalid-feedback">
                                    {{ __('dashboard.location') }} {{ __('dashboard.location') }}
                                </div>
                            </div>
                            
                            <div class="form-group lang-content lang-bn d-none">
                                <label for="location_bn"> স্থান</label>
                                <input type="text" class="form-control" name="location_bn" id="location_bn"
                                    value="{{ getTranslatedValue('careers', 'location', $row->id, 'bn') }}">
                            </div>
                            
                            <div class="form-group lang-content lang-en">
                                <label for="title">Department<span>*</span></label>
                                <input type="text" class="form-control" name="department" id="department" value="{{$row->department}}"
                                    value="{{ old('department') }}" required>

                                <div class="invalid-feedback">
                                    {{ __('dashboard.please_provide') }} {{ __('dashboard.department') }}
                                </div>
                            </div>
                            
                            <div class="form-group lang-content lang-bn d-none">
                                <label for="department_bn"> বিভাগ</label>
                                <input type="text" class="form-control" name="department_bn" id="department_bn"
                                    value="{{ getTranslatedValue('careers', 'department', $row->id, 'bn') }}">
                            </div>
                            
                            <div class="form-group lang-content lang-en">
                                <label for="title">Type</label>
                                <input type="text" class="form-control" name="type" id="type" value="{{$row->type}}"
                                    value="{{ old('type') }}" required>

                                <div class="invalid-feedback">
                                    {{ __('dashboard.please_provide') }} {{ __('dashboard.type') }}
                                </div>
                            </div>
                            
                            <div class="form-group lang-content lang-bn d-none">
                                <label for="type_bn"> টাইপ</label>
                                <input type="text" class="form-control" name="type_bn" id="type_bn"
                                    value="{{ getTranslatedValue('careers', 'type', $row->id, 'bn') }}">
                            </div>

                          

                        </div>
                        <div class="card-footer">
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">{{ __('dashboard.update') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div><!-- end col-->
        </div>
        <!-- end row-->


    </div> <!-- container -->
    <!-- End Content-->
    
    <!-- JavaScript for Language Switching -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const langSelect = document.getElementById("language");
            const langContents = document.querySelectorAll(".lang-content");
    
            langSelect.addEventListener("change", function () {
                const selectedLang = this.value;
    
                langContents.forEach((element) => {
                    if (element.classList.contains(`lang-${selectedLang}`)) {
                        element.classList.remove("d-none");
                    } else {
                        element.classList.add("d-none");
                    }
                });
            });
        });
    </script>

@endsection
