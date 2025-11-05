@extends('web.layouts.master')
@section('content')
    {{-- top image section --}}
    <div class="container-fluid bredcrumb-bg-image"
        style="background: url('{{ asset('uploads/section/' . $section->image_path) }}'); position: relative; overflow: hidden; width: auto; height: 637px; background-position: center center; background-repeat: no-repeat; background-size: cover; padding: 140px 0 60px 0; transition: 0.5s;">
        <div class="container text-center py-5 bredcrumb-bg-img-text" style="max-width: 900px">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">
                {{ session('lang') == 'en' ? $title : 'প্রকল্প' }}
                <!--{{ $title }}-->
            </h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ session('lang') == 'en' ? 'Home' : 'হোম' }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('projects') }}">{{ session('lang') == 'en' ? 'Projects' : 'প্রকল্প' }}</a></li>
            </ol>
        </div>
        <div class="bredcrumb-bottom-img-div">
            <img class="bredcrumb-bottom-img" src="{{ asset('/web/img/Group 52 (1).png') }}" alt=""
                style="width: 100%;">
        </div>
    </div>

    <div class="container-fluid" style="margin-top: 80px">
        <div class="row g-2">
            @foreach ($data as $item)
                <div class="col-md-6 pe-3 wow fadeInLeft">
                    <div class="row">
                        <div class="col-md-6 h-100">
                            <div>
                                <img src="{{ asset('uploads/project/' . $item->image_path) }}" alt=""
                                    class="img-fluid" style="width: 450px; height: 275px;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <p style="text-align: justify !important;">
                                @if(session('lang'))
                                         @if(session('lang') == 'en')
                                            {{ \Illuminate\Support\Str::words(strip_tags($item->description2), 35) }}
                                        @else
                                            {{ \Illuminate\Support\Str::words(strip_tags(getTranslatedValue('projects', 'description2', $item->id)), 35) }}
                                        @endif
                                @endif
                                <!--{{ \Illuminate\Support\Str::words(strip_tags($item->description2), 35) }}-->
                            </p>
                            <a href="{{ route('projectsdetails', $item->slug) }}"
                                class="btn buynow-btn rounded-pill farmers-btn-read-more my-lg-0 flex-shrink-0">
                                {{ session('lang') == 'en' ? 'READ MORE' : 'আরও পড়ুন'}}
                            </a>
                        </div>
                        <div class="bg-success py-4 success-story-rounded-pill-end">
                            <h5 class="text-white">
                                @if(session('lang'))
                                         @if(session('lang') == 'en')
                                            {{ \Illuminate\Support\Str::limit($item->title, 35) }}
                                        @else
                                        {{ \Illuminate\Support\Str::limit(getTranslatedValue('projects', 'title', $item->id), 35) }}
                                        @endif
                                @endif
                                <!--{{ \Illuminate\Support\Str::limit($item->title, 35) }}-->
                            </h5>
                        </div>
                        <hr style="border: 2px solid #026431; margin-left: 12px !important; width: 97%;">
                    </div>
                </div>
            @endforeach

        </div>

        <!-- Pagination -->
        <!-- Pagination -->
        <div class="mt-4 d-flex justify-content-center">
            <div class="pagination-wrapper">
                {{ $data->links() }}
            </div>
        </div>



    </div>
@endsection
