@extends('web.layouts.master')
@section('content')
    <style>
        iframe {
            width: 100% !important;
            /* Make iframe fill the container */
            height: 554px;
            /* Set a fixed height */
        }

        .faq-section {
        padding: 60px 15px;
        }
        .faq-container {
        background: #f9fdf9;
        }

        .faq-section h2 {
        color: #198754;
        font-weight: 700;
        margin-bottom: 2rem;
        }

        .faq-accordion .accordion-item {
        border: none;
        margin-bottom: 15px;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .faq-accordion .accordion-button {
        background: #e6f4ea;
        color: #198754;
        font-weight: 600;
        font-size: 1rem;
        border-radius: 15px;
        padding: 1rem 1.2rem;
        transition: all 0.3s;
        display: flex;
        justify-content: space-between;
        align-items: center;
        }

        .faq-accordion .accordion-button:hover {
        background: #d1f0d7;
        }

        .faq-accordion .accordion-button::after {
        
        font-weight: bold;
        color: #198754;
        transition: transform 0.3s;
        }



        .faq-accordion .accordion-body {
        background-color: #f1f8f9;
        color: #004d40;
        font-size: 1rem;
        padding: 1rem 1.5rem;
        border-left: 4px solid #198754;
        border-radius: 0 0 15px 15px;
        }

    </style>

    {{-- top image section --}}
    <div class="container-fluid bredcrumb-bg-image"
        style="background: url('{{ asset('uploads/section/' . $section->image_path) }}'); position: relative; overflow: hidden; width: auto; height: 637px; background-position: center center; background-repeat: no-repeat; background-size: cover; padding: 140px 0 60px 0; transition: 0.5s;">
        <div class="container text-center py-5 bredcrumb-bg-img-text" style="max-width: 900px">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">
                {{ session('lang') == 'en' ? 'Contact Us Page' : 'আমাদের সাথে যোগাযোগ পাতা'}}
            </h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="">{{ session('lang') == 'en' ? 'Home' : 'হোম' }}</a></li>
                <li class="breadcrumb-item"><a href="#">{{ session('lang') == 'en' ? 'Contact Us' : 'যোগাযোগ করুন' }}</a></li>
            </ol>
        </div>
        <div class="bredcrumb-bottom-img-div">
            <img class="bredcrumb-bottom-img" src="{{ asset('/web/img/Group 52 (1).png') }}" alt=""
                style="width: 100%;">
        </div>
    </div>

    {{-- address, phone, email --}}
    <div class="container-fluid" style="margin-top: 100px">
        <div class="row">
            <div class="col-md-4">
                <div class="text-center">
                    <img src="{{ asset('/web/img/contact-us3.png') }}" alt="">
                    <p class="mt-3">
                        @if(session('lang'))
                                         @if(session('lang') == 'en')
                                            {{ $setting->contact_address }}
                                        @else
                                           {{ getTranslatedValue('settings', 'contact_address', $setting->id) }}
                                        @endif
                            @endif
                        <!--{{ $setting->contact_address }}-->
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center">
                    <img src="{{ asset('/web/img/contact-us2.png') }}" alt="">
                    <p class="mt-3">
                        @if(session('lang'))
                                         @if(session('lang') == 'en')
                                            {{ $setting->phone_one }}
                                        @else
                                           {{ getTranslatedValue('settings', 'phone_one', $setting->id) }}
                                        @endif
                            @endif
                        <!--{{ $setting->phone_one }}-->
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center">
                    <img src="{{ asset('/web/img/contact-us1.png') }}" alt="">
                    <p class="mt-3">
                        @if(session('lang'))
                                         @if(session('lang') == 'en')
                                            {{ $setting->email_one }}
                                        @else
                                           {{ getTranslatedValue('settings', 'email_one', $setting->id) }}
                                        @endif
                            @endif
                        <!--{{ $setting->email_one }}-->
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- get in touch --}}
    <div class="container-fluid" style="margin-top: 35px;">
        <div class="row">
            <div class="col-md-4 contact-us-get-in-touch">
                <h1 class="contact-us-h1-title" style="color: #4D4C4C; font-weight: bold; font-size: 100px;">
                    {{ session('lang') == 'en' ? 'Get in Touch With us' : 'আমাদের সাথে যোগাযোগ করুন'}}
                    
                    </h1>
                <p>
                    {{ session('lang') == 'en' 
                        ? "Have a question or inquiry about our programs, how to get involved, or anything else? We're just an email away." 
                        : "আমাদের প্রোগ্রাম, কীভাবে অংশগ্রহণ করবেন, অথবা অন্য কিছু সম্পর্কে আপনার কোনো প্রশ্ন বা জিজ্ঞাসা আছে? আমরা কেবল একটি ইমেল দূরে।" 
                    }}
                </p>

                <div class="d-flex">
                    <a class="btn btn-success btn-sm-square rounded-circle me-3" href="{{ $social->facebook }}"><i
                            class="fab fa-facebook-f text-white"></i></a>
                    <a class="btn btn-success btn-sm-square rounded-circle me-3" href="{{ $social->twitter }}"><i
                            class="fab fa-twitter text-white"></i></a>
                    <a class="btn btn-success btn-sm-square rounded-circle me-3" href="{{ $social->instagram }}"><i
                            class="fab fa-instagram text-white"></i></a>
                    <a class="btn btn-success btn-sm-square rounded-circle me-0" href="{{ $social->linkedin }}"><i
                            class="fab fa-linkedin-in text-white"></i></a>
                </div>
            </div>
            <div class="col-md-8">
                <form action="{{ route('contactusstore') }}" method="POST" class="p-4 rounded">
                    @csrf
                    <div class="row g-3">
                        <!-- Name Field -->
                        <div class="col-md-6">
                            <input type="text" class="form-control bg-light border-0 py-4 rounded-2" name="name"
                                placeholder="Your Name" required>
                        </div>
                        <!-- Email Field -->
                        <div class="col-md-6">
                            <input type="email" class="form-control bg-light border-0 py-4 rounded-2" name="email"
                                placeholder="E-mail Address" required>
                        </div>
                    </div>
                    <div class="row g-3 mt-3">
                        <!-- Phone Number Field -->
                        <div class="col-md-6">
                            <input type="text" class="form-control bg-light border-0 py-4 rounded-2" name="phone"
                                placeholder="Phone Number" required>
                        </div>
                        <!-- Subject Dropdown -->
                        <div class="col-md-6">
                            <select class="form-select bg-light border-0 py-4 rounded-2" name="subject" required>
                                <option value="" disabled selected>Select Subject</option>
                                <!-- Loop through subjects -->
                                @foreach ($rows as $row)
                                    <option value="{{ $row->id }}">{{ $row->subject_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mt-3">
                        <!-- Message Field -->
                        <div class="col-md-12">
                            <textarea class="form-control bg-light border-0 py-4 rounded-2" rows="5" name="message"
                                placeholder="Write your message" required></textarea>
                        </div>
                    </div>
                    <!-- Submit Button -->
                    <div class="row mt-4">
                        <div class="col">
                            <button type="submit"
                                class="btn buynow-btn rounded-pill py-2 px-4 my-3 my-lg-0 flex-shrink-0 contact-us-send-msg-button">
                                {{ session('lang') == 'en' ? 'SEND US A MESSAGE' : 'আমাদের একটি বার্তা পাঠান'}}
                            </button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>

    {{-- faq section --}}
    @if(isset($faqs))
    <div class="container-fluid faq-container">
        <div class="container faq-section">
            <h2 class="text-center fw-bold">
                {{ session('lang') == 'en' ? 'Frequently Asked Questions' : 'সাধারণ প্রশ্নাবলী' }}
            </h2>

            <div class="accordion faq-accordion" id="faqAccordion">
                @foreach($faqs as $index => $faq)
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading-{{ $index }}">
                            <button class="accordion-button {{ $index != 0 ? 'collapsed' : '' }}" 
                                    type="button" 
                                    data-bs-toggle="collapse" 
                                    data-bs-target="#collapse-{{ $index }}" 
                                    aria-expanded="{{ $index == 0 ? 'true' : 'false' }}" 
                                    aria-controls="collapse-{{ $index }}">
                                {{ session('lang') == 'en' ? $faq->question : getTranslatedValue('contact_faqs', 'question', $faq->id) }}
                            </button>
                        </h2>
                        <div id="collapse-{{ $index }}" 
                            class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}" 
                            aria-labelledby="heading-{{ $index }}" 
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                {!! session('lang') == 'en' ? $faq->answer : getTranslatedValue('contact_faqs', 'answer', $faq->id) !!}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="d-flex justify-content-center mt-4">
                {{ $faqs->links() }}
            </div>
        </div>
    </div>
    @endif

    {{-- contact to employee --}}
    <div class="container-fluid">
        <div class="text-center crops-margin mb-3 wow fadeInUp">
            <div class="d-flex justify-content-center align-items-center custom-gap-contact-us">
                <div>
                    <img src="{{ asset('/web/img/loader 2.png') }}" alt="" class="img-fluid">
                </div>
                <div>
                    <img src="{{ asset('/web/img/loader 2.png') }}" alt="" class="img-fluid">
                </div>
            </div>
            <h3 class="text-success fw-bold">{{ session('lang') == 'en' ? 'CONTACT TO EMPLOYEE' : 'কর্মচারীর সাথে যোগাযোগ '}}</h3>
            <p>
                {{ session('lang') == 'en' 
                    ? "Contact details of our employees (department-wise) are given below. You may contact them to learn more or ask any questions!" 
                    : "আমাদের কর্মীদের (বিভাগ অনুসারে) যোগাযোগের বিবরণ নিচে দেওয়া হলো। আপনার কোনো প্রশ্নের উত্তর জানতে বা আরও বিস্তারিত জানতে, আপনি তাদের সাথে যোগাযোগ করতে পারেন!" 
                }}
            </p>
        </div>
    </div>

    @php
        $groupedDesignations = $designations->groupBy('department');
    @endphp


<div class="container-fluid" style="margin-top: 60px;">
    <div class="page">

        <!-- Tabs -->
        <ul class="nav nav-tabs flex-wrap" id="memberTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tab-all" data-bs-toggle="tab" data-bs-target="#content-all"
                    type="button" role="tab">{{ session('lang') == 'en' ? 'ALL' : 'সব' }}</button>
            </li>

            @foreach ($groupedDesignations as $department => $designationsInDept)
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-{{ $loop->index }}" data-bs-toggle="tab"
                        data-bs-target="#content-{{ $loop->index }}" type="button" role="tab">
                        {{ strtoupper($department) }}
                    </button>
                </li>
            @endforeach
        </ul>

        <!-- Tab content -->
        <div class="tab-content mt-4" id="memberTabContent">
            <!-- ALL tab -->
            <div class="tab-pane fade show active" id="content-all" role="tabpanel">
                <div class="row g-3 justify-content-center">
                    @foreach ($members->where('board_of_directory', 0) as $member)
                        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                            @include('web.partials._member_card', ['member' => $member])
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Department tabs -->
            @foreach ($designations as $index => $designation)
                <div class="tab-pane fade" id="content-{{ $index }}" role="tabpanel">
                    <div class="row g-3 justify-content-center">
                        @foreach ($members->where('designation_id', $designation->id) as $member)
                            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                                @include('web.partials._member_card', ['member' => $member])
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>


    {{-- map --}}
    {{-- Dynamic Google Map --}}
    <div class="container-fluid" style="margin-top: 70px;">
        <h2 class="text-center mb-3" style="color: #198754;">{{ session('lang') == 'en' ? 'Our Location' : 'আমাদের অবস্থান'}}</h2>
        @if (!empty($settings->google_map))
        <div style="position: relative; width: 100%; height: 0; padding-bottom: 56.25%;">
    <iframe src="{{$settings->google_map}}" style="position: absolute; top:0; left:0; width:100%; height:100%; border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>

        @else
            <p>Google Map is not available. Please update your settings.</p>
        @endif
    </div>


    <!-- jQuery script to handle the content toggling -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initially, show photos and hide others
            $("#showPhotos").click(function() {
                $('#photos').collapse('show');
                $('#videos').collapse('hide');
                $('#news').collapse('hide');
            });

            $("#showVideos").click(function() {
                $('#videos').collapse('show');
                $('#photos').collapse('hide');
                $('#news').collapse('hide');
            });

            $("#showNews").click(function() {
                $('#news').collapse('show');
                $('#photos').collapse('hide');
                $('#videos').collapse('hide');
            });
        });


        function filterMembers(designationId) {
            const url = designationId ? `/contact-us?designation_id=${designationId}` : '/contact-us';
            window.location.href = url; // Redirect with query parameter
        }
    </script>
@endsection
