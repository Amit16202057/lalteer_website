<div class="header-carousel owl-carousel">
    @foreach ($sliders as $slider)
        @php
            $filePath = 'uploads/slider/' . $slider->image_path;
            $extension = strtolower(pathinfo($slider->image_path, PATHINFO_EXTENSION));
            $isVideo = in_array($extension, ['mp4', 'webm', 'ogg']);
        @endphp

        <div class="header-carousel-item position-relative">
             <!-- Background Media -->
            @if ($isVideo)
                <video autoplay muted loop
                    class="w-100 h-100 position-absolute top-0 start-0"
                    style="object-fit: cover;">
                    <source src="{{ asset($filePath) }}" type="video/{{ $extension }}">
                </video>
            @else
                <img src="{{ asset($filePath) }}"
                    class="w-100 h-100 position-absolute top-0 start-0"
                    style="object-fit: cover;" alt="Slider Image">
            @endif


            <!-- Overlay Content -->
            <div class="carousel-caption position-absolute top-50 translate-middle-y w-100">
                <div class="container">
                    <div class="row gy-0 gx-5 align-items-center">
                        <div class="col-xl-7 animated fadeInLeft py-5">
                            <div class="text-sm-center text-md-start">
                                @if(isset($slider->title))
                                <h4 class="bg-success custom-bg-size py-2 text-white text-uppercase fw-bold mb-4">                                                                    
                                        @if(session('lang'))
                                            @if(session('lang') == 'en')
                                                {!! $slider->title !!}
                                            @else
                                                {!! getTranslatedValue('sliders', 'title', $slider->id) !!}
                                            @endif
                                        @endif                                    
                                </h4>
                                @endif
                                <div class="display-4 text-white mb-4 hero-description">
                                    @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {!! $slider->description !!}
                                        @else
                                            {!! getTranslatedValue('sliders', 'description', $slider->id) !!}
                                        @endif
                                    @endif
                                </div>

                                <p class="mb-5 fs-5">
                                    @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {!! $slider->short_description !!}
                                        @else
                                            {!! getTranslatedValue('sliders', 'short_description', $slider->id) !!}
                                        @endif
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-0 col-xl-5"></div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<style>
.hero-description p {
  margin: 0 0 10px;
  line-height: 1.3;
}

.hero-description span {
  display: inline-block;
}

.hero-description {
  text-transform: none !important; /* override .text-uppercase */
}

</style>