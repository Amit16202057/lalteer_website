<div class="container-fluid mb-5">
    <div class="row">
        <div class="col-md-6 position-relative wow fadeInLeft">
            <img src="{{ asset('/uploads/about/' . $about->image_path) }}" class="img-fluid h-70" alt="">
            <img src="{{ asset('/uploads/about/' . $about->image_path2) }}"
                class="img-fluid position-absolute top-0 end-0 mt-4" alt="">
        </div>


        <div class="col-md-6 ps-md-5 wow fadeInRight">
            <div class="about-text-section">
                <div class="d-flex flex-row justify-content-between align-items-center m-Leaves-responsiveness-aboutcompany-home mb-3">
                                    <div>
                                        <img src="{{ asset('/web/img/loader 2.png') }}" alt=""
                                                class="img-fluid">
                                    </div>
                                    <div class="ms-1">
                                        <h4 class="text-success m-title-responsiveness-aboutus mb-0">{{ session('lang') == 'en' ? 'ABOUT OUR COMPANY' : 'আমাদের কোম্পানি সম্পর্কে'}}</h4>
                                    </div>
                                    <div>
                                        <img src="{{ asset('/web/img/loader 2.png') }}" alt=""
                                                class="img-fluid">
                                    </div>
                </div>


                <h4 class="mb-4 custom-letter-spacing">
                    @if(session('lang'))
                        @if(session('lang') == 'en')
                            {{ $about->title }}
                        @else
                            {{ getTranslatedValue('abouts', 'title', $about->id) }}
                        @endif
                    @endif
                    <!--{{ $about->title }}-->
                </h4>
                <div class="mb-4" style="text-align: justify;">
                    @if(session('lang'))
                        @if(session('lang') == 'en')
                            {!! \Illuminate\Support\Str::words(strip_tags($about->description, '<b>'), 50) !!}
                        @else
                            {!! \Illuminate\Support\Str::words(strip_tags(getTranslatedValue('abouts', 'description', $about->id), '<b>'), 50) !!}
                        @endif
                    @endif
                    <!--{!! \Illuminate\Support\Str::words(strip_tags($about->description, '<b>'), 50) !!}-->
                </div>
            </div>


            <div class="about-sm-youtube-section pd-2">
                <div class="row d-flex flex-row justify-content-between align-items-center">
                    <div class="col-md-6">
                        <div class="d-flex flex-column">
                            @php
                                if (session('lang') == 'bn') {
                                    $features_bn = getTranslatedValue('abouts', 'features_new', $about->id, 'bn');
                                    $features = $features_bn ? explode(';', $features_bn) : []; // Ensure it's an array
                                } else {
                                    $features = explode(';', $about->features_new);
                                }
                            @endphp

                            @forelse ($features as $feature)
                                <span><i class="bi bi-arrow-up-right me-2"></i> {{ strip_tags($feature) }}</span>
                            @empty
                                <span>No features available.</span>
                            @endforelse
                        </div>

                        <div class="mt-4">
                            <a href="{{ route('aboutus') }}"
                                class="btn buynow-btn rounded-pill py-2 my-3 my-lg-0 flex-shrink-0">
                                {{ session('lang') == 'en' ? 'About More' : 'আরও সম্পর্কে'}}
                            </a>
                        </div>
                    </div>

                    <!-- <div class="col-md-6">
                        <iframe style="width: 306px; height: 199px;"
                            src="https://www.youtube.com/embed/{{ $about->video_id }}" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                    </div> -->

                </div>
            </div>
        </div>

    </div>


    <div class="row">
        <div class="col-md-4"></div>
        <div class="col-md-8 wow fadeInRight">
            <div class="about-result-sm-section-margin-top">
                <div class="bg-white about-result-sm-section rounded-2 px-5 py-2">
                    <div class="row">
                        @forelse ($infos as $info)
                            <div style="padding-top: 15px; padding-bottom: 15px;" class="col-md-3">
                                <div class="row">
                                    <div class="col-md-4">
                                        <img src="{{ asset('/uploads/info/' . $info->image_path) }}" alt="">
                                    </div>
                                    <div class="col-md-8">
                                       <!--@php-->
                                       <!--     $description = session('lang') == 'en'-->
                                       <!--         ? strip_tags($info->description)-->
                                       <!--         : strip_tags(getTranslatedValue('company_infos', 'description', $info->id));-->

                                       <!--     $description = preg_replace('/\s+/', ' ', trim($description));-->

                                       <!--     if (session('lang') == 'bn') {-->
                                       <!--         $description = strtr($description, ['১'=>'1','২'=>'2','৩'=>'3','৪'=>'4','৫'=>'5','৬'=>'6','৭'=>'7','৮'=>'8','৯'=>'9','০'=>'0']);-->
                                       <!--     }-->

                                       <!--     $descriptionForJS = $description;-->
                                       <!-- @endphp-->

                                       <!-- <h4 class="counter" data-target="">0</h4>-->


                                        <h4 class="counter">
                                            @if(session('lang'))
                                                @if(session('lang') == 'en')
                                                    {!! $info->description !!}
                                                @else
                                                    {!! getTranslatedValue('company_infos', 'description', $info->id) !!}
                                                @endif
                                            @endif
                                        </h4>
                                        <span>
                                            @if(session('lang'))
                                                @if(session('lang') == 'en')
                                                    {{ $info->title }}
                                                @else
                                                    {{ getTranslatedValue('company_infos', 'title', $info->id) }}
                                                @endif
                                            @endif
                                            <!--{{ $info->title }}-->
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p>No information available</p>
                        @endforelse


                    </div>


                </div>
            </div>
        </div>

    </div>

</div>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const counters = document.querySelectorAll(".counter");
    const duration = 1000;

    counters.forEach(counter => {
        let targetString = counter.getAttribute("data-target");

        // Keep the '+' if it exists
        const hasPlus = targetString.includes('+');

        // Remove '+' for number conversion
        targetString = targetString.replace('+', '');

        const targetNumber = parseInt(targetString, 10);

        if (isNaN(targetNumber) || targetNumber <= 0) {
            counter.textContent = hasPlus ? '0+' : '0';
            return;
        }

        const incrementTime = Math.max(duration / targetNumber, 10);
        let currentValue = 0;

        const updateCounter = () => {
            currentValue += Math.ceil(targetNumber / (duration / incrementTime));
            if (currentValue >= targetNumber) {
                currentValue = targetNumber;
                counter.textContent = hasPlus ? `${currentValue}+` : `${currentValue}`;
            } else {
                counter.textContent = hasPlus ? `${currentValue}+` : `${currentValue}`;
                setTimeout(updateCounter, incrementTime);
            }
        };

        updateCounter();
    });
});


</script>
