@extends('admin.layouts.master')

@section('content')
    <div class="container-fluid" style="padding-top:20px !important">

        <!-- Back Button -->
        <div class="row mb-3">
            <div class="col-12">
                <a href="{{ route($route . '.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> {{ __('dashboard.back') }}
                </a>
            </div>
        </div>

        <!-- FAQ Details Card -->
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card">
                    <div class="card-header">
                        <h4 class="header-title mb-0">{{ __('FAQ Details') }}</h4>
                    </div>

                    <div class="card-body">

                        <div class="mb-3">
                            <h5 class="text-success">{{ __('Question:') }}</h5>
                            <p class="text-dark fs-5">{{ $row->question }}</p>
                        </div>

                        <div class="mb-3">
                            <h5 class="text-success">{{ __('Answer:') }}</h5>
                            <p class="text-muted" style="white-space: pre-line;">{{ $row->answer }}</p>
                        </div>

                        <div class="mt-4 text-end">
                            <a href="{{ route($route . '.edit', $row->id) }}" class="btn btn-primary">
                                <i class="far fa-edit"></i> {{ __('dashboard.edit') }}
                            </a>

                            <button type="button" class="btn btn-danger" data-toggle="modal"
                                data-target="#deleteModal-{{ $row->id }}">
                                <i class="fas fa-trash-alt"></i> {{ __('dashboard.delete') }}
                            </button>

                            <!-- Include Delete Modal -->
                            @include('admin.inc.delete')
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
