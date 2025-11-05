@extends('web.layouts.master')
@section('content')
    <style>
        .custom-gap-career {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: -30px;
        }

        .custom-gap-career>div {
            margin-right: 310px;
        }

        .custom-gap-career>div:last-child {
            margin-right: 0;
        }
    </style>

    {{-- top image section --}}
    <div class="container-fluid bredcrumb-bg-image"
        style="background: url('{{ asset('uploads/section/' . $section->image_path) }}'); position: relative; overflow: hidden; width: auto; height: 596px; background-position: center center; background-repeat: no-repeat; background-size: cover; padding: 140px 0 60px 0; transition: 0.5s;">
        <div class="container text-center py-5 bredcrumb-bg-img-text" style="max-width: 900px">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">
                {{ session('lang') == 'en' ? 'Career ' : 'কর্মজীবন' }}
            </h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ session('lang') == 'en' ? 'Home' : 'হোম '}}</a></li>
                <li class="breadcrumb-item active text-primary">{{ session('lang') == 'en' ? 'Career' : 'কর্মজীবন' }}</li>
            </ol>
        </div>
        <div class="bredcrumb-bottom-img-div">
            <img class="bredcrumb-bottom-img" src="{{ asset('/web/img/Group 52 (1).png') }}" alt=""
                style="width: 100%;">
        </div>
    </div>

    <div class="conatainer-fluid">
        <div class="text-center crops-margin mb-3 wow fadeInUp">
            <div class="d-flex justify-content-center align-items-center custom-gap-career">
                <div>
                    <img src="{{ asset('/web/img/loader 2.png') }}" alt="" class="img-fluid">
                </div>
                <div>
                    <img src="{{ asset('/web/img/loader 2.png') }}" alt="" class="img-fluid">
                </div>
            </div>
            @foreach($rows as $row)
                <h3 class="text-success fw-bold pb-2">
                    @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ $row->title_one }}
                                        @else
                                            {{ getTranslatedValue('career_indices', 'title_one', $row->id) }}
                                        @endif
                    @endif
                    <!--{{ $row->title_one }}-->
                </h3>
            

        </div>

        <div>
            <h2 class="text-center py-3" style="color: #4D4C4C">
                @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ $row->short_desc }}
                                        @else
                                            {{ getTranslatedValue('career_indices', 'short_desc', $row->id) }}
                                        @endif
                    @endif
                <!--{{ $row->short_desc }}-->
                
            </h2>
            <p style="color: #4D4C4C; text-align: center;">
                @if(session('lang'))
                    @if(session('lang') == 'en')
                        {{ strip_tags($row->long_desc) }}
                    @else
                        {{ strip_tags(getTranslatedValue('career_indices', 'long_desc', $row->id)) }}
                    @endif
                @endif
                <!--{{ $row->long_desc }}-->
                
            </p>
        </div>
            @endforeach
    
        
                @php
                  $careers = \App\Models\Career::get();
            
                @endphp
            
 <div class="container">
    <div class="text-center crops-margin mb-3 wow fadeInUp">
            <div class="d-flex justify-content-center align-items-center custom-gap-career">
                <div>
                    <img src="{{ asset('/web/img/loader 2.png') }}" alt="" class="img-fluid">
                </div>
                <div>
                    <img src="{{ asset('/web/img/loader 2.png') }}" alt="" class="img-fluid">
                </div>
            </div>
            <h3 class="text-success fw-bold pb-2">
                @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ $row->title_two }}
                                        @else
                                            {{ getTranslatedValue('career_indices', 'title_two', $row->id) }}
                                        @endif
                        @endif
                <!--{{ session('lang') == 'en' ? 'Career Opportunities' : 'কর্মজীবনের সুযোগ' }}-->
                </h3>
        </div>
    <div class="card shadow-sm p-4" style="background-color: #ffffff; border-radius: 10px;">
        <div class="table-responsive">
            <table class="table text-center align-middle">
                <thead>
                    <tr>
                        <th class="fw-bold text-center">{{ session('lang') == 'en' ? 'Job Title' : 'পদের নাম' }}</th>
                        <th class="fw-bold text-center">{{ session('lang') == 'en' ? 'Department' : 'বিভাগ' }}</th>
                        <th class="fw-bold text-center">{{ session('lang') == 'en' ? 'Location' : 'স্থান' }}</th>
                        <th class="fw-bold text-center">{{ session('lang') == 'en' ? 'Type' : 'টাইপ' }}</th>
                        <th class="fw-bold text-center">{{ session('lang') == 'en' ? 'Action' : 'অ্যাকশন' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($careers as $key => $career)
                        <tr style="background-color: {{ $key % 2 == 1 ? '#ffffff' : '#ffecec' }};"> 
                            <!-- White for even rows, pink for odd rows -->
                            <td>
                                @if(session('lang'))
                                    @if(session('lang') == 'en')
                                        <a href="{{ route('careerjobdetails', $career->id) }}" class="text-decoration-none text-dark">
                                            {{ $career->title }}
                                        </a>
                                    @else
                                        <a href="{{ route('careerjobdetails', $career->id) }}" class="text-decoration-none text-dark">
                                            {{ getTranslatedValue('careers', 'title', $career->id) }}
                                        </a>
                                    @endif
                                @endif
                            </td>

                            <td>
                                @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ $career->department }}
                                        @else
                                            {{ getTranslatedValue('careers', 'department', $career->id) }}
                                        @endif
                                @endif
                                <!--{{ $career->department }}-->
                            </td>
                            <td>
                                @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ $career->location }}
                                        @else
                                            {{ getTranslatedValue('careers', 'location', $career->id) }}
                                        @endif
                                @endif
                                <!--{{ $career->location }}-->
                            </td>
                            <td>
                                @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ $career->type }}
                                        @else
                                            {{ getTranslatedValue('careers', 'type', $career->id) }}
                                        @endif
                                @endif
                                <!--{{ $career->type }}-->
                            </td>
                            <td><a href="{{route('apply-now',$career->slug)}}" class="btn btn-danger btn-sm ms-2">{{ session('lang') == 'en' ? 'APPLY' : 'আবেদন করুন' }}</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
/* Add slight spacing between table cells for cleaner look */
table td, table th {
    padding: 15px;
    border: none; /* Remove borders for cleaner design */
}

/* Style the APPLY button */
.btn-danger {
    background-color: #d70000; /* Deep red color matching the image */
    border: none;
    font-weight: bold;
    padding: 6px 12px;
}

.btn-danger:hover {
    background-color: #b90000; /* Slightly darker red for hover effect */
}

/* Table header font adjustments */
thead th {
    font-weight: bold;
    font-size: 16px;
}
</style>

    

@endsection
