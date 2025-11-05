@extends('web.layouts.master')
@section('content')
    {{-- top image section --}}
    <div class="container-fluid bredcrumb-bg-image"
        style="background: url('{{ asset('uploads/section/' . $section->image_path) }}'); position: relative; overflow: hidden; width: auto; height: 637px; background-position: center center; background-repeat: no-repeat; background-size: cover; padding: 140px 0 60px 0; transition: 0.5s;">
        <div class="container text-center py-5 bredcrumb-bg-img-text" style="max-width: 900px">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">
                {{ session('lang') == 'en' ? 'Research and Development' : 'গবেষণা ও উন্নয়ন'}}
            </h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="index.html">{{ session('lang') == 'en' ? 'Home' : 'হোম' }}</a></li>
                <li class="breadcrumb-item"><a href="#">{{ session('lang') == 'en' ? 'R & D' : 'গবেষণা ও উন্নয়ন' }}</a></li>
            </ol>
        </div>
        <div class="bredcrumb-bottom-img-div">
            <img class="bredcrumb-bottom-img" src="{{ asset('/web/img/Group 52 (1).png') }}" alt=""
                style="width: 100%;">
        </div>
    </div>


    {{-- research and development area --}}
<div class="container-fluid py-5" style="margin-top: 70px;">
    <div class="row px-4">
        <!-- Left: Images -->
        <div class="col-lg-6 mb-4 mb-lg-0 position-relative">
            <div class="position-relative">
                <div class="row g-3">
                    @php
                        $images = json_decode($data->multiple_images, true);
                    @endphp

                    @if (!empty($images) && is_array($images))
                        @foreach ($images as $index => $image)
                            <div class="col-6">
                                <img src="{{ asset('/uploads/research/' . $image) }}" alt="Research Image {{ $index + 1 }}"
                                    class="img-fluid rounded-3 shadow-sm w-100 h-100 object-fit-cover"
                                    style="aspect-ratio: 4 / 3;">
                            </div>
                        @endforeach
                    @endif
                </div>
                <img src="{{ asset('/web/img/Ellipse 4.png') }}" 
                    alt="" 
                    class="position-absolute bottom-0 translate-middle-x opacity-25"
                    style="width: 420px; z-index: -1;">
            </div>
        </div>

        <!-- Right: Text -->
        <div class="col-lg-6 rd-details-research-textcontent">
            <div class="mb-4">
                <h2 class="text-success mb-3 fw-bold">
                    {{ session('lang') == 'en' ? 'RESEARCH AND DEVELOPMENT AREA' : 'গবেষণা ও উন্নয়ন ক্ষেত্র' }}
                </h2>

                <p class="text-secondary" style="text-align: justify;">
                    @if(session('lang'))
                        @if(session('lang') == 'en')
                            {!! strip_tags($data->description2) !!}
                        @else
                            {!! getTranslatedValue('research_and_develops', 'description2', $data->id) !!}
                        @endif
                    @endif

                    {{-- @dd(strip_tags(getTranslatedValue('research_and_develops', 'description2', $data->id))) --}}
                </p>
            </div>
        </div>
    </div>
</div>


    {{-- ESTABLISHMENT OF SALINE R&D CENTER AT RAMPAL, BAGERHAT --}}
    <div class="container-fluid" style="margin-top: 100px">
        <div class="row px-4 align-items-stretch equal-height">
            <!-- First Column -->
            <div class="col-md-6 about-org-content d-flex">
                <div class="w-100">
                    <div class="wow fadeInLeft">
                        <div class="d-flex flex-column">
                            <div>
                                <h2 class="">
                                    @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ $data->title }}
                                        @else
                                            {{ getTranslatedValue('research_and_develops', 'title', $data->id) }}
                                        @endif
                                    @endif
                                    <!--{{ $data->title }}-->
                                </h2>
                            </div>
                        </div>
                    </div>
                    <div class="wow fadeInLeft">
                        <div style="text-align: justify !important;">
                            <p>
                                 @if(session('lang'))
                                    @if(session('lang') == 'en')
                                        {!! strip_tags($data->description, '<b><i><p><br><ul><li><strong>') !!}
                                    @else
                                        {!! strip_tags(getTranslatedValue('research_and_develops', 'description', $data->id), '<b><i><p><br><ul><li><strong>') !!}
                                    @endif
                                @endif
                                <!--{!! strip_tags($data->description, '<b><i><p><br><ul><li><strong>') !!}-->
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Second Column -->
            <div class="col-md-6 wow fadeInRight d-flex justify-content-center align-items-center">
                <img src="{{ asset('uploads/research/' . $data->image_path) }}" alt="" class="img-fluid"
                    style="width: 802px; height: 635px; border-radius: 30px;" />
            </div>
        </div>

    </div>
@endsection
