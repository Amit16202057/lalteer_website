@extends('web.layouts.master')
@section('content')

{{-- top image section --}}
    <div class="container-fluid bredcrumb-bg-image"
        style="background: url('{{ asset('uploads/section/' . $section->image_path) }}'); position: relative; overflow: hidden; width: auto; height: 596px; background-position: center center; background-repeat: no-repeat; background-size: cover; padding: 140px 0 60px 0; transition: 0.5s;">
        <div class="container text-center py-5 bredcrumb-bg-img-text" style="max-width: 900px">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">
                {{ session('lang') == 'en' ? 'Job Details ' : 'চাকরির বিবরণী' }}
            </h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ session('lang') == 'en' ? 'Home' : 'হোম '}}</a></li>
                <li class="breadcrumb-item active text-primary">{{ session('lang') == 'en' ? 'Job Details' : 'চাকরির বিবরণী' }}</li>
            </ol>
        </div>
        <div class="bredcrumb-bottom-img-div">
            <img class="bredcrumb-bottom-img" src="{{ asset('/web/img/Group 52 (1).png') }}" alt=""
                style="width: 100%;">
        </div>
    </div>
    
    <div class="text-center crops-margin mb-3 wow fadeInUp">
            <h3 class="text-success fw-bold pb-2">
                {{ session('lang') == 'en' ? 'Job Details Description' : 'কাজের বিবরণ বিবরণ   '}}
            </h3>
    </div>
    
    <div class="container mt-3">
        @if(session('lang'))
                                         @if(session('lang') == 'en')
                                            {!! $career->job_description !!}
                                        @else
                                           {!! getTranslatedValue('careers', 'job_description', $career->id) !!}
                                        @endif
        @endif
        <!--<p>{!! $career->job_description !!}</p>-->
    </div>
    
    <div class="text-center mt-4">
        <a href="{{route('apply-now',$career->slug)}}" class="btn btn-danger btn-sm ms-2">{{ session('lang') == 'en' ? 'APPLY NOW' : 'আবেদন করুন' }}</a></
    </div>

@endsection
