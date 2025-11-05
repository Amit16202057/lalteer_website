@php
  $cropsContent = \App\Models\Section::where('slug','crops')->first();
@endphp
 <div class="container-fluid ">
     <div class="text-center crops-margin mb-3">
         <div class="row">
             <div class="col-md-4"></div>
             <div class="col-md-4">
                 <div class="d-flex flex-row justify-content-center align-items-center m-Leaves-responsiveness-ourcrops-home mb-3">
                                    <div>
                                        <img src="{{ asset('/web/img/loader 2.png') }}" alt=""
                                                class="img-fluid">
                                    </div>
                                    <div class="px-2">
                                        <h2 class="text-success m-title-responsiveness-aboutus mb-0">{{ session('lang') == 'en' ? 'Our Crops' : 'আমাদের ফসল '}}</h2>
                                    </div>
                                    <div>
                                        <img src="{{ asset('/web/img/loader 2.png') }}" alt=""
                                                class="img-fluid">
                                    </div>
                </div>
             </div>
             <div class="col-md-4"></div>
         </div>

         <!--<h3 class="text-success fw-bold">{{$cropsContent->title}}</h3>-->
         <h2>
             {{ session('lang') == 'en' ? 'Our Crops Description' : 'আমাদের ফসলের বর্ণনা '}}
         </h2>
         <!--<h2>{!!$cropsContent->description!!}</h2>-->
     </div>

     <div>
         <img src="img/service-2-shape-2 1.png" alt="" class="img-fluid img-right-small">
     </div>


     <div class="slick-wrapper">
         <div id="slick1">

             @foreach ($services as $index => $service)
                 @php
                     $cateory_slug = getCategorySlug($service->category_id);
                 @endphp
                 <div class="slide-item mb-1">
                     <a href="{{ route('crops', $cateory_slug) }}">
                         <div class="card crops-card-bg border-0 position-relative card-hover">
                             <img src="{{ asset('/uploads/service/' . $service->image_path) }}" class="card-img-top p-2"
                                 alt="...">
                             <div class="card-body">
                                 <h5 class="card-title text-center text-danger">
                                     @if(session('lang'))
                                         @if(session('lang') == 'en')
                                            {{ $service->title }}
                                        @else
                                           {{ getTranslatedValue('services', 'title', $service->id) }}
                                        @endif
                                    @endif
                                     <!--{{ $service->title }}-->
                                 </h5>
                                 <p class="card-text mb-4 home-crops-card-desc">
                                     @if(session('lang'))
                                         @if(session('lang') == 'en')
                                            {{ \Illuminate\Support\Str::words(strip_tags($service->short_desc), 8) }}
                                        @else
                                            {{ \Illuminate\Support\Str::words(strip_tags(getTranslatedValue('services', 'short_desc', $service->id)), 8) }}
                                        @endif
                                    @endif
                                     <!--{{ \Illuminate\Support\Str::words(strip_tags($service->short_desc), 8) }}-->
                                 </p>

                             </div>
                             <div
                                 class="circle-bg position-absolute bottom-0 start-50 translate-middle-x d-flex justify-content-center align-items-center">
                                 <i class="bi bi-arrow-up-left"></i>
                             </div>
                         </div>
                     </a>
                 </div>
             @endforeach
         </div>
     </div>

     <div class="see-all-btn">
         <a href="" class="btn buynow-btn rounded-pill py-2 px-4 my-3 my-lg-0 flex-shrink-0">{{ session('lang') == 'en' ? 'SEE ALL' : 'সব দেখুন'}}</a>
     </div>

 </div>
 <!-- background png image -->
 <div class="">
     <div>
         <img src="{{ asset('/web/img/service-2-shape-1 1.png') }}" alt="" class="img-fluid bg-png-img-sm">
     </div>
     <div class="bg-png-img">
         <img src="{{ asset('/web/img/service-2-shape-3 1.png') }}" alt="" class="img-fluid img-full-img w-100">
     </div>
 </div>


 <script>
     $('#slick1').slick({
        slidesToShow: 4, // default for large screens
        slidesToScroll: 1,
        arrows: true,
        dots: false,
        responsive: [
            {
                breakpoint: 992, // tablets
                settings: {
                    slidesToShow: 3
                }
            },
            {
                breakpoint: 768, // mobile landscape
                settings: {
                    slidesToShow: 2
                }
            },
            {
                breakpoint: 576, // mobile portrait
                settings: {
                    slidesToShow: 2
                }
            }
        ]
    });
 </script>
