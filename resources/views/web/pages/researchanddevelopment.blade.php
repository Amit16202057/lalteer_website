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
    @php
        $count = 1;
    @endphp
    @foreach ($data as $item)
        @if ($count % 2 == 1)
            {{-- R & D at lal teer seed limited --}}
            <div class="container-fluid organization-top-margin">
                <div class="row px-4">

                    <div class="col-md-7 about-org-content">
                        <div>
                            <div class="wow fadeInUp">
                                <div class="d-flex flex-row justify-content-between align-items-center m-Leaves-responsiveness-rd">
                                    <div>
                                        <img src="{{ asset('/web/img/loader 2.png') }}" alt=""
                                                class="img-fluid">
                                    </div>
                                    <div>
                                        <h3 class="text-success mb-3 about-org-content-h3 ms-1">
                                            @if(session('lang'))
                                                 @if(session('lang') == 'en')
                                                    {{ $item->title }}
                                                @else
                                                   {{ getTranslatedValue('research_and_develops', 'title', $item->id) }}
                                                @endif
                                            @endif
                                            <!--{{ $item->title }}-->
                                        </h3>
                                    </div>
                                    <div>
                                        <img src="{{ asset('/web/img/loader 2.png') }}" alt=""
                                                class="img-fluid">
                                    </div>
                                </div>
                                <!--<div class="d-flex flex-column">-->
                                <!--    <div class="d-flex rd-custom-gap">-->
                                <!--        <div>-->
                                <!--            <img src="{{ asset('/web/img/loader 2.png') }}" alt=""-->
                                <!--                class="img-fluid">-->
                                <!--        </div>-->
                                <!--        <div>-->
                                <!--            <img src="{{ asset('/web/img/loader 2.png') }}" alt=""-->
                                <!--                class="img-fluid">-->
                                <!--        </div>-->
                                <!--    </div>-->
                                <!--    <div>-->
                                <!--        <h3 class="text-success mb-3 ms-5 about-org-content-h3">-->
                                <!--            @if(session('lang'))-->
                                <!--                 @if(session('lang') == 'en')-->
                                <!--                    {{ $item->title }}-->
                                <!--                @else-->
                                <!--                   {{ getTranslatedValue('research_and_develops', 'title', $item->id) }}-->
                                <!--                @endif-->
                                <!--            @endif-->
                                            <!--{{ $item->title }}-->
                                <!--        </h3>-->
                                <!--    </div>-->
                                <!--</div>-->
                                <h2 class="mb-4 custom-letter-spacing" style="font-weight: normal;">
                                    @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ $item->title2 }}
                                        @else
                                            {{ getTranslatedValue('research_and_develops', 'title2', $item->id) }}
                                        @endif
                                    @endif
                                    <!--{{ $item->title2 }}-->
                                </h2>
                            </div>
                            <div class="wow fadeInLeft">
                                <p class="mb-4" style="text-align: justify !important;">
                                    @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ \Illuminate\Support\Str::words(strip_tags($item->description2), 170) }}
                                        @else
                                            {{ \Illuminate\Support\Str::words(strip_tags(getTranslatedValue('research_and_develops', 'description2', $item->id)), 170) }}
                                        @endif
                                    @endif
                                    <!--{{ \Illuminate\Support\Str::words(strip_tags($item->description2), 170) }}-->
                                </p>

                                <a href="{{ route('researchanddevelopmentdetailspage', $item->slug) }}"
                                    class="btn buynow-btn rounded-pill py-2 px-4 my-3 my-lg-0 flex-shrink-0">
                                    {{ session('lang') == 'en' ? 'READ MORE' : 'আরও পড়ুন'}}
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5 wow fadeInRight d-flex justify-content-center align-items-center">
                        <img src="{{ asset('/web/img/rd1.png') }}" alt="" class="img-fluid"
                            style="width: 733px; height: 464px; border-radius: 30px;" />
                    </div>
                </div>
            </div>
        @else
            {{-- ESTABLISMENT OF R&D FARM AT MODHUPUR, TANGAIL --}}
            <div class="container-fluid organization-top-margin">
                <div class="row px-4">

                    <div class="col-md-5 wow fadeInLeft d-flex justify-content-center align-items-center">
                        <img src="{{ asset('uploads/research/' . $item->image_path) }}" alt="" class="img-fluid"
                            style="width: 733px; height: 464px; border-radius: 30px;" />
                    </div>

                    <div class="col-md-7 about-org-content">
                        <div>
                            <div class="wow fadeInRight">
                                <div class="d-flex flex-row justify-content-between align-items-center m-Leaves-responsiveness-rd mb-3">
                                    <div>
                                        <img src="{{ asset('/web/img/loader 2.png') }}" alt=""
                                                class="img-fluid">
                                    </div>
                                    <div class="px-2">
                                        <h3 class="text-success about-org-content-h3 ms-1">
                                            @if(session('lang'))
                                                 @if(session('lang') == 'en')
                                                    {{ $item->title }}
                                                @else
                                                   {{ getTranslatedValue('research_and_develops', 'title', $item->id) }}
                                                @endif
                                            @endif
                                            <!--{{ $item->title }}-->
                                        </h3>
                                    </div>
                                    <div>
                                        <img src="{{ asset('/web/img/loader 2.png') }}" alt=""
                                                class="img-fluid">
                                    </div>
                                </div>
                                <h2 class="mb-4 custom-letter-spacing" style="font-weight: normal;">
                                    @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ $item->title2 }}
                                        @else
                                            {{ getTranslatedValue('research_and_develops', 'title2', $item->id) }}
                                        @endif
                                    @endif
                                    <!--{{ $item->title2 }}-->
                                </h2>
                            </div>
                            <div class="wow fadeInRight">
                                <p class="mb-4 text-justify" style="text-align: justify !important;">
                                    @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ \Illuminate\Support\Str::words(strip_tags($item->description2), 170) }}
                                        @else
                                            {{ \Illuminate\Support\Str::words(strip_tags(getTranslatedValue('research_and_develops', 'description2', $item->id)), 170) }}
                                        @endif
                                    @endif
                                    <!--{{ \Illuminate\Support\Str::words(strip_tags($item->description2), 180) }}-->
                                </p>

                                <a href="{{ route('researchanddevelopmentdetailspage', $item->slug) }}"
                                    class="btn buynow-btn rounded-pill py-2 px-4 my-3 my-lg-0 flex-shrink-0">
                                    {{ session('lang') == 'en' ? 'READ MORE' : 'আরও পড়ুন'}}
                                </a>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        @endif
        @php
            $count++;
        @endphp
    @endforeach
@endsection
