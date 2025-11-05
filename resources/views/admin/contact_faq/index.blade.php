@extends('admin.layouts.master')

@section('content')
    <div class="container-fluid" style="padding-top:20px !important">

        <!-- Page Title -->
        <div class="row mb-3">
            <div class="col-12">
                <a href="{{ route('admin.contact_faq.create') }}" class="btn btn-primary">
                    {{ __('dashboard.add_new') }}
                </a>

                <a href="{{ route('admin.contact_faq.index') }}" class="btn btn-info">
                    {{ __('dashboard.refresh') }}
                </a>
            </div>
        </div>

        <!-- FAQ Table -->
        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-header">
                        <h4 class="header-title">{{ __('dashboard.list') }}</h4>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="basic-datatable" class="table table-striped table-hover table-dark nowrap full-width">
                                <thead>
                                    <tr>
                                        <th>{{ __('dashboard.no') }}</th>
                                        <th>{{ __('Question') }}</th>
                                        <th>{{ __('Answer') }}</th>
                                        <th>{{ __('dashboard.action') }}</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($rows as $key => $row)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $row->question }}</td>
                                            <td>{{ Str::limit($row->answer, 100) }}</td>

                                            <td>
                                                <a href="{{ route($route . '.show', [$row->id]) }}" class="btn btn-success btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                <a href="{{ route($route . '.edit', [$row->id]) }}" class="btn btn-primary btn-sm">
                                                    <i class="far fa-edit"></i>
                                                </a>

                                                <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                                    data-target="#deleteModal-{{ $row->id }}">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>

                                                @include('admin.inc.delete')
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div> <!-- end card-body -->
                </div> <!-- end card -->

            </div> <!-- end col -->
        </div> <!-- end row -->

    </div> <!-- end container -->
@endsection
