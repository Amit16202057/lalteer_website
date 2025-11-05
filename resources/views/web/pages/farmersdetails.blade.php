@extends('web.layouts.master')
@section('content')
    {{-- top image section --}}
    <div class="container-fluid bredcrumb-bg-image"
        style="background: url('{{ asset('uploads/section/' . $section->image_path) }}'); position: relative; overflow: hidden; width: auto; height: 637px; background-position: center center; background-repeat: no-repeat; background-size: cover; padding: 140px 0 60px 0; transition: 0.5s;">
        <div class="container text-center py-5 bredcrumb-bg-img-text" style="max-width: 900px">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">
                {{ session('lang') == 'en' ? 'Farmer`s Success Story' : 'কৃষকদের সাফল্যের গল্প'}}
            </h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ session('lang') == 'en' ? 'Home' : 'হোম' }}</a></li>
                <li class="breadcrumb-item"><a href="#">{{ session('lang') == 'en' ? 'Farmer' : 'কৃষক' }}</a></li>
                <li class="breadcrumb-item"><a href="#">{{ session('lang') == 'en' ? 'Success Stories' : 'সাফল্যের গল্প' }}</a></li>
            </ol>
        </div>
        <div class="bredcrumb-bottom-img-div">
            <img class="bredcrumb-bottom-img" src="{{ asset('/web/img/Group 52 (1).png') }}" alt=""
                style="width: 100%;">
        </div>
    </div>

    {{-- 🌾 Farmer Success Story Section --}}
    <section class="farmer-story container-fluid py-5">
        <div class="row align-items-center">
            {{-- Image Grid --}}
                <div class="farmer-heading d-flex align-items-center justify-content-center gap-3 mb-4">
                    <img src="{{ asset('/web/img/loader 2.png') }}" alt="" class="img-fluid small-icon">
                    <h2 class="farmer-title text-success text-center">
                        @if(session('lang'))
                            @if(session('lang') == 'en')
                                {{ $data->title }}
                            @else
                                {{ getTranslatedValue('farmers', 'title', $data->id) }}
                            @endif
                        @endif
                    </h2>
                    <img src="{{ asset('/web/img/loader 2.png') }}" alt="" class="img-fluid small-icon">
                </div>
            <div class="col-md-6">
                <div class="farmer-images-grid">
                    @php
                        $images = json_decode(@$data->multiple_images, true);
                    @endphp
                    @if (!empty($images) && is_array($images))
                        @foreach ($images as $image)
                            <div class="farmer-image-item">
                                <img src="{{ asset('uploads/farmer/' . $image) }}" alt="Farmer Image" class="img-fluid">
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            {{-- Text Content --}}
            <div class="col-md-6 farmer-text">
                <p class="farmer-description">
                    @if(session('lang'))
                        @if(session('lang') == 'en')
                            {{ strip_tags(@$data->description2) }}
                        @else
                            {{ strip_tags(getTranslatedValue('farmers', 'description2', $data->id)) }}
                        @endif
                    @endif
                </p>
            </div>
        </div>
    </section>

    {{-- 🌱 Second Section --}}
    <section class="farmer-success container-fluid py-5">
        <div class="row align-items-center">
            {{-- Text --}}
            <div class="col-md-7 order-2 order-md-1">
                <h2 class="mb-3">
                    @if(session('lang'))
                        @if(session('lang') == 'en')
                            {{ @$data->title2 }}
                        @else
                            {{ getTranslatedValue('farmers', 'title2', $data->id) }}
                        @endif
                    @endif
                </h2>
                <p>
                    @if(session('lang'))
                        @if(session('lang') == 'en')
                            {{ strip_tags(@$data->description) }}
                        @else
                            {{ strip_tags(getTranslatedValue('farmers', 'description', $data->id)) }}
                        @endif
                    @endif
                </p>
            </div>

            {{-- Image --}}
            <div class="col-md-5 order-1 order-md-2 text-center">
                <img src="{{ asset('uploads/farmer/' . @$data->image_path) }}" alt="Farmer Story"
                    class="img-fluid farmer-main-img">
            </div>
        </div>
    </section>

@endsection

<style>
    @media (min-width: 768px) {
    .order-md-1 {
        order: 1 !important;
        padding: 0px 0px 0px 100px !important;
    }
}
</style>