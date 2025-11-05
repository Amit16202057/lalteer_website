@extends('web.layouts.master')
@section('content')
    <style>
        .card-gallery-image{
            width: 100%;
            height: auto;
            object-fit: cover;
        }
        
        @media(max-width: 768px){
            .card-gallery-image{
                width: 100%;
                height: auto;
                object-fit: cover;
            }
        }
    </style>
    {{-- Top Image Section --}}
    <div class="container-fluid bredcrumb-bg-image"
        style="background: url('{{ asset('uploads/section/' . $section->image_path) }}'); position: relative; overflow: hidden; width: auto; height: 637px; background-position: center center; background-repeat: no-repeat; background-size: cover; padding: 140px 0 60px 0; transition: 0.5s;">
        <div class="container text-center py-5 bredcrumb-bg-img-text" style="max-width: 900px">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">
                {{ session('lang') == 'en' ? 'GALLERY' : 'গ্যালারি'}}
            </h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ session('lang') == 'en' ? 'Home' : 'হোম' }}</a></li>
                <li class="breadcrumb-item"><a href="#">{{ session('lang') == 'en' ? 'Gallery' : 'গ্যালারি' }}</a></li>
            </ol>
        </div>
        <div class="bredcrumb-bottom-img-div">
            <img class="bredcrumb-bottom-img" src="{{ asset('/web/img/Group 52 (1).png') }}" alt=""
                style="width: 100%;">
        </div>
    </div>

    {{-- Gallery Section --}}
    <div class="container-fluid" style="margin-top: 80px;">
        <div class="row">
            @foreach ($rows as $row)
                <div
                    class="col-md-6 col-lg-4 card-gallery-hover-content position-relative d-flex flex-column align-items-center justify-content-center">
                    <a href="{{ route('gallerydetails', ['id' => $row->id]) }}">
                        <!-- Image -->
                        <img src="{{ asset($row->image) }}" class="img-fluid card-gallery-image" alt="{{ $row->title }}"
                            style="">

                        <!-- Hidden Content (will show on hover) -->
                        <div class="gallery-hover-content position-absolute d-flex flex-column justify-content-center align-items-center"
                            style="color: white;">
                            <h2 class="text-center text-white">
                                @if(session('lang'))
                                         @if(session('lang') == 'en')
                                            {{ $row->title }}
                                        @else
                                           {{ getTranslatedValue('gallery_sections', 'title', $row->id) }}
                                        @endif
                                @endif
                                <!--{{ $row->title }}-->
                            </h2>
                        </div>

                        <!-- Bottom Text (hidden when hovered) -->
                        <h4 class="gallry-bottom-text text-center">
                            @if(session('lang'))
                                         @if(session('lang') == 'en')
                                            {{ $row->title }}
                                        @else
                                           {{ getTranslatedValue('gallery_sections', 'title', $row->id) }}
                                        @endif
                            @endif
                            <!--{{ $row->title }}-->
                        </h4>
                    </a>
                </div>
            @endforeach
        </div>


        <!-- Pagination Links -->
        <div class="d-flex justify-content-center mt-4">
            {{ $rows->links() }}
        </div>
    </div>
@endsection
