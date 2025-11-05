@extends('web.layouts.master')
@section('content')
    {{-- top image section --}}
    <div class="container-fluid bredcrumb-bg-image"
        style="background: url('{{ asset('uploads/section/' . $section->image_path) }}'); position: relative; overflow: hidden; width: auto; height: 637px; background-position: center center; background-repeat: no-repeat; background-size: cover; padding: 140px 0 60px 0; transition: 0.5s;">
        <div class="container text-center py-5 bredcrumb-bg-img-text" style="max-width: 900px">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">
                {{ session('lang') == 'en' ? 'Features' : 'ফিচার' }}
            </h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ session('lang') == 'en' ? 'Home' : 'হোম' }}</a></li>
                <li class="breadcrumb-item"><a href="#">{{$features->title}}</a></li>
            </ol>
        </div>
        <div class="bredcrumb-bottom-img-div">
            <img class="bredcrumb-bottom-img" src="{{ asset('/web/img/Group 52 (1).png') }}" alt=""
                style="width: 100%;">
        </div>
    </div>


    {{-- detasils section --}}
    <div class="container-fluid ">
        <div class="text-center crops-margin mb-3">
            <h2>{{ session('lang') == 'en' ? 'Explore This Features' : 'এই বৈশিষ্ট্যগুলি অন্বেষণ করুন' }}</h2>
        </div>

        <div>
            <img src="img/service-2-shape-2 1.png" alt="" class="img-fluid img-right-small">
        </div>
        <div class="row">
            @forelse ($crops as $crop)
                <div class="col-md-3">
                    <a href="{{ route('cropsdetailspage', $crop->slug) }}">
                        <div class="card crops-card-bg border-0 position-relative card-hover">
                            <img src="{{ asset('/uploads/service/' . $crop->image_path) }}" class="card-img-top p-2"
                                alt="...">
                            <div class="card-body">
                                <h5 class="card-title text-center text-danger">
                                    @if(session('lang'))
                                         @if(session('lang') == 'en')
                                            {{ $crop->title }}
                                        @else
                                           {{ getTranslatedValue('services', 'title', $crop->id) }}
                                        @endif
                                    @endif
                                    <!--{{ $crop->title }}-->
                                </h5>
                                <p class="card-text mb-4">
                                    @if(session('lang'))
                                         @if(session('lang') == 'en')
                                            {{ strip_tags($crop->short_desc) }}
                                        @else
                                            {{ strip_tags(getTranslatedValue('services', 'short_desc', $crop->id)) }}
                                        @endif
                                    @endif
                                    <!--{{ strip_tags($crop->short_desc) }}-->
                                </p>
                            </div>
                            <!-- Circle positioned at the bottom and centered -->
                            <div
                                class="circle-bg position-absolute bottom-0 start-50 translate-middle-x d-flex justify-content-center align-items-center">
                                <i class="bi bi-arrow-up-left"></i>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
            @endforelse
        </div>
    @endsection
