@extends('web.layouts.master')

@section('content')
    {{-- Top Image Section --}}
    <div class="container-fluid bredcrumb-bg-image"
        style="background: url('{{ asset('uploads/section/' . $section->image_path) }}'); position: relative; overflow: hidden; width: auto; height: 637px; background-position: center center; background-repeat: no-repeat; background-size: cover; padding: 140px 0 60px 0; transition: 0.5s;">
        <div class="container text-center py-5 bredcrumb-bg-img-text" style="max-width: 900px">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">
                {{ session('lang') == 'en' ? 'Newsletter' : 'নিউজ লেটার'}}
            </h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ session('lang') == 'en' ? 'Home' : 'হোম' }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('newsletterdetails', $article->id) }}">{{ session('lang') == 'en' ? 'Newsletter' : 'নিউজ লেটার' }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">
                    @if(session('lang'))
                        @if(session('lang') == 'en')
                            {{ $article->title }}
                        @else
                            {{ getTranslatedValue('articles', 'title', $article->id) }}
                        @endif
                    @endif
                    <!--{{ $article->title }}-->
                </li>
            </ol>
        </div>
        <div class="bredcrumb-bottom-img-div">
            <img class="bredcrumb-bottom-img" src="{{ asset('/web/img/Group 52 (1).png') }}" alt=""
                style="width: 100%;">
        </div>
    </div>

    {{-- Article Details Section --}}
    <div class="container my-5">
        <div class="row">
            <div class="col-md-12 text-center" style="margin-top: 150px;">
                <img src="{{ asset('/uploads/article/' . $article->image_path) }}" alt="{{ $article->title }}"
                    class="img-fluid mb-4">
            </div>
            <div class="col-md-12">
                <h1 class="mb-4 text-center">
                    @if(session('lang'))
                        @if(session('lang') == 'en')
                            {{ $article->title }}
                        @else
                            {{ getTranslatedValue('articles', 'title', $article->id) }}
                        @endif
                    @endif
                    <!--{{ $article->title }}-->
                </h1>
                <div>
                    @if(session('lang'))
                        @if(session('lang') == 'en')
                            {!! $article->description !!}
                        @else
                            {!! getTranslatedValue('articles', 'description', $article->id) !!}
                        @endif
                    @endif
                    <!--{!! $article->description !!}-->
                </div>
            </div>
        </div>
    </div>
@endsection
