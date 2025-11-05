@extends('admin.layouts.master')

@section('content')
    <div class="container-fluid" style="padding-top:20px !important">

        <!-- Page Title and Breadcrumb -->
        <div class="row mb-3">
            <div class="col-12">
                <a href="{{ route($route . '.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> {{ __('dashboard.back') }}
                </a>
            </div>
        </div>

        <!-- Create FAQ Form -->
        <div class="row">
            <div class="col-lg-8 offset-lg-2">

                <div class="card">
                    <div class="card-header">
                        <h4 class="header-title">{{ __('Add New FAQ') }}</h4>
                    </div>

                    <div class="card-body">
                        <form action="{{ route($route . '.store') }}" method="POST">
                            @csrf

                            <div class="form-group mb-3">
                                <label for="question">{{ __('Question') }} <span class="text-danger">*</span></label>
                                <input type="text" name="question" id="question"
                                    class="form-control @error('question') is-invalid @enderror"
                                    placeholder="Enter FAQ question" value="{{ old('question') }}" required>

                                @error('question')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="answer">{{ __('Answer') }} <span class="text-danger">*</span></label>
                                <textarea name="answer" id="answer" rows="4"
                                    class="form-control @error('answer') is-invalid @enderror"
                                    placeholder="Enter FAQ answer" required>{{ old('answer') }}</textarea>

                                @error('answer')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> {{ __('dashboard.save') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div> <!-- end col -->
        </div> <!-- end row -->

    </div> <!-- end container -->
@endsection
