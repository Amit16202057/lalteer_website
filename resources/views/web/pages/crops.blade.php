@extends('web.layouts.master')
@section('content')
<style>
/* This makes the image responsive */
.responsive-image {
    width: 100%;  /* Image will take the full width of the container */
    height: auto; /* Height will be calculated based on the aspect ratio */
    object-fit: cover; /* Ensures the image covers the area */
}

/* This makes the card responsive */
.responsive-card {
    display: flex;  /* Makes the card content responsive */
    flex-direction: column;  /* Stacks the content vertically */
    justify-content: space-between; /* Ensures content is spaced out */
    height: 530px;  /* Takes up the available height */
}

@media only screen and (max-width: 768px) {
  .responsive-card {
        height: 750px !important;
    }
}

.card-body {
    flex-grow: 1;  /* Allows the body to grow and fill space */
}

.table-responsive {
    overflow-x: auto;  /* Ensures the table scrolls on smaller screens */
}
</style>

    {{-- top image section --}}
    <div class="container-fluid bredcrumb-bg-image"
        style="background: url('{{ asset('uploads/section/' . $section->image_path) }}'); position: relative; overflow: hidden; width: auto; height: 637px; background-position: center center; background-repeat: no-repeat; background-size: cover; padding: 140px 0 60px 0; transition: 0.5s;">
        <div class="container text-center py-5 bredcrumb-bg-img-text" style="max-width: 900px">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">
                @if(session('lang'))
                    @if(session('lang') == 'en')
                        {{ @$category->title }}
                    @else
                        {{ getTranslatedValue('crops_categories', 'title', @$category->id) }}
                    @endif
                @endif

                <!--{{ @$category->title }}-->
            </h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ session('lang') == 'en' ? 'Home' : 'হোম' }}</a></li>

            </ol>
        </div>
        <div class="bredcrumb-bottom-img-div">
            <img class="bredcrumb-bottom-img" src="{{ asset('/web/img/Group 52 (1).png') }}" alt=""
                style="width: 100%;">
        </div>
    </div>

    <div class="container-fluid" style="margin-top: 80px">
        <div class="row g-2">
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
                                            {!! strip_tags($crop->short_desc) !!}
                                        @else
                                            {!! strip_tags(getTranslatedValue('services', 'short_desc', $crop->id)) !!}
                                        @endif
                                    @endif
                                    <!--{!! strip_tags($crop->short_desc) !!}-->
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

    </div>



    {{-- Varieties Of pumpkins seed --}}
    <div class="container-fluid">
        <div class="text-center wow fadeInUp" style="margin-top: 60px">
            <div class="d-flex varities-pumpkins-custom-gap justify-content-center">
                <div>
                    <img src="{{ asset('/web/img/loader 2.png') }}" alt="" class="img-fluid">
                </div>
                <div>
                    <img src="{{ asset('/web/img/loader 2.png') }}" alt="" class="img-fluid">
                </div>
            </div>
            <h2 class="text-success" style="margin-bottom: 30px">
                {{ session('lang') == 'en' 
    ? 'VARIETIES OF ' . strtoupper(getCategoryName($crop->category_id)) . ' SEED' 
    : 'বিভিন্ন ধরণের ' . getTranslatedValue('crops_categories', 'title', $crop->category_id) . ' বীজ' }}


                <!--VARIETIES OF {{ strtoupper(getCategoryName($crop->category_id)) }} SEED-->
            </h2>
        </div>

          <div class="row row-cols-1 row-cols-md-2 g-4">
            @if (count($varieties) > 0)
                @forelse ($varieties as $varity)
                   <a href="{{ route('cropsdetailspage', getCropSlug($varity->crop_id)) }}">
                    <div class="col wow fadeInLeft" style="dispaly: flex; align-items: center;">
    <div class="card p-3 responsive-card"> <!-- Apply responsive-card class here -->
        <div class="row g-0">
            <div class="col-md-5 bg-light pumpkins-sm-row-content text-center">
                <img src="{{ asset('/uploads/varieties/' . $varity->image) }}"
                     class="img-fluid rounded-3 responsive-image" alt="...">
            </div>
            <div class="col-md-7">
                <div class="card-body">
                    <h5 class="card-title">
                        @if(session('lang'))
                            @if(session('lang') == 'en')
                                {{ $varity->title }}
                            @else
                               {{ getTranslatedValue('varieties', 'title', $varity->id) }}
                            @endif
                        @endif
                    </h5>
                    <span style="color: #333">
                        @if(session('lang'))
                            @if(session('lang') == 'en')
                                {{ getCropName($varity->crop_id) }}
                            @else
                               {{ getTranslatedValue('services', 'title2', $varity->crop_id) }}
                            @endif
                        @endif
                        <!--{{ getCropName($varity->crop_id) }}-->
                    </span>
                    <p class="card-text">{{ session('lang') == 'en' ? 'Breeder' : 'প্রজননকারী'}}:
                        @if(session('lang'))
                            @if(session('lang') == 'en')
                                {{ $varity->breeder_name }}
                            @else
                               {{ getTranslatedValue('varieties', 'breeder_name', $varity->id) }}
                            @endif
                        @endif
                    </p>

                    <div class="table-responsive"> <!-- Make the table responsive -->
                        <table class="pumpkins-table">
                            <tr>
                                <td>{{ session('lang') == 'en' ? 'Color' : 'রঙ'}}:</td>
                                <td>
                                    @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ $varity->color }}
                                        @else
                                           {{ getTranslatedValue('varieties', 'color', $varity->id) }}
                                        @endif
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>{{ session('lang') == 'en' ? 'Weight (kg)' : 'ওজন (কেজি)'}}:</td>
                                <td>
                                    @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ $varity->weight }}
                                        @else
                                           {{ getTranslatedValue('varieties', 'weight', $varity->id) }}
                                        @endif
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>{{ session('lang') == 'en' ? 'Rate/Dec. (g)' : 'হার/ডিসেম্বর (ছ)'}}:</td>
                                <td>
                                    @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ $varity->rate }}
                                        @else
                                           {{ getTranslatedValue('varieties', 'rate', $varity->id) }}
                                        @endif
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>{{ session('lang') == 'en' ? 'Sowing time' : 'বপনের সময়'}}:</td>
                                <td>
                                    @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ $varity->showing_time }}
                                        @else
                                           {{ getTranslatedValue('varieties', 'showing_time', $varity->id) }}
                                        @endif
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>{{ session('lang') == 'en' ? 'Yield/Acre (MT)' : 'ফলন/একর (এমটি)'}}:</td>
                                <td>
                                    @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ $varity->yield }}
                                        @else
                                           {{ getTranslatedValue('varieties', 'yield', $varity->id) }}
                                        @endif
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>{{ session('lang') == 'en' ? 'Maturity (Days)' : 'পরিপক্কতা (দিন)'}}:</td>
                                <td>
                                    @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ $varity->maturity }}
                                        @else
                                           {{ getTranslatedValue('varieties', 'maturity', $varity->id) }}
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                    <hr>
                </div>
            </div>
        </div>
    </div>
</div>


                  </a>
                @empty
                @endforelse
            @endif

        </div>
    </div>
@endsection
