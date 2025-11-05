@extends('web.layouts.master')
@section('content')
    {{-- top image section --}}
    <div class="container-fluid bredcrumb-bg-image"
        style="background: url('{{ asset('uploads/section/' . $section->image_path) }}'); position: relative; overflow: hidden; width: auto; height: 637px; background-position: center center; background-repeat: no-repeat; background-size: cover; padding: 140px 0 60px 0; transition: 0.5s;">
        <div class="container text-center py-5 bredcrumb-bg-img-text" style="max-width: 900px">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">
                {{ session('lang') == 'en' ? 'Project Details' : 'প্রকল্পের বিস্তারিত বিবরণ'}}
            </h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="index.html">{{ session('lang') == 'en' ? 'Home' : 'হোম' }}</a></li>
                <li class="breadcrumb-item"><a href="#">{{ session('lang') == 'en' ? 'Projects' : 'প্রকল্প' }}</a></li>
            </ol>
        </div>
        <div class="bredcrumb-bottom-img-div">
            <img class="bredcrumb-bottom-img" src="{{ asset('/web/img/Group 52 (1).png') }}" alt=""
                style="width: 100%;">
        </div>
    </div>


{{-- 🌍 Project Overview Section --}}
<section class="project-story container-fluid py-5">
    <div class="row align-items-center">
        {{-- Image Grid --}}
        <div class="col-md-6">
            <div class="project-images-grid">
                @php
                    $images = json_decode(@$project->multiple_images, true);
                @endphp
                @if (!empty($images) && is_array($images))
                    @foreach ($images as $image)
                        <div class="project-image-item">
                            <img src="{{ asset('uploads/project/' . $image) }}" alt="Project Image" class="img-fluid">
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        {{-- Project Description --}}
        <div class="col-md-6 project-text">
            <h2 class="project-title text-success mb-4">
                @if(session('lang'))
                    @if(session('lang') == 'en')
                        {{ $project->title }}
                    @else
                        {{ getTranslatedValue('projects', 'title', $project->id) }}
                    @endif
                @endif
            </h2>

            <div class="project-description">
                @if(session('lang'))
                    @if(session('lang') == 'en')
                        {!! $project->description !!}
                    @else
                        {!! getTranslatedValue('projects', 'description', $project->id) !!}
                    @endif
                @endif
            </div>
        </div>
    </div>
</section>

{{-- 🎯 Project Aims --}}
<section class="project-aims container-fluid py-5">
    <div class="row align-items-start"> <!-- align-items-start avoids vertical centering issues -->
        {{-- Left Column --}}
        <div class="col-md-6">
            <h2 class="text-success mb-3">
                {{ session('lang') == 'en' ? 'Project Aims' : 'প্রকল্পের লক্ষ্য' }}
            </h2>

            <p class="mb-4">
                @if(session('lang'))
                    @if(session('lang') == 'en')
                        {{ strip_tags(@$project->description2) }}
                    @else
                        {{ strip_tags(getTranslatedValue('projects', 'description2', $project->id)) }}
                    @endif
                @endif
            </p>

            {{-- Objectives one per line --}}
            @php
                $objectives = session('lang') == 'en'
                    ? explode(',', $project->objectives)
                    : explode(',', getTranslatedValue('projects', 'objectives', $project->id));
            @endphp

            <h5 class="fw-bold mb-3">{{ session('lang') == 'en' ? 'Objectives' : 'উদ্দেশ্য' }}</h5>

            <div class="d-flex flex-column gap-3">
                @forelse ($objectives as $objective)
                    <div class="objective-line-card">
                        <div class="objective-icon">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <p class="mb-0">{!! $objective !!}</p>
                    </div>
                @empty
                    <p>No objectives available</p>
                @endforelse
            </div>
        </div>

        {{-- Right Column Image --}}
        @if ($project->projects_aim_photo)
        <div class="col-md-6 text-center">
            <img src="{{ asset('uploads/project/' . $project->projects_aim_photo) }}"
                 alt="Project Aim Photo" class="img-fluid project-aim-img rounded-4">
            <div class="project-aim-title-box mt-3">
                <h3 class="text-white mb-0">
                    @if(session('lang'))
                        @if(session('lang') == 'en')
                            {{ $project->projects_aim_title }}
                        @else
                            {{ getTranslatedValue('projects', 'projects_aim_title', $project->id) }}
                        @endif
                    @endif
                </h3>
            </div>
        </div>
        @endif
    </div>
</section>


{{-- 🤝 Partnerships & Key Sections --}}
<section class="project-extra container-fluid py-5">
    @php
        $sections = [
            ['title' => 'Partnerships', 'field' => 'partnership'],
            ['title' => 'Key Information Delivery', 'field' => 'key_info'],
            ['title' => 'Key Highlights of Activities', 'field' => 'key_highlight'],
            ['title' => 'Key Achievements', 'field' => 'key_achievement'],
        ];
    @endphp

    @foreach ($sections as $section)
        <div class="project-block mb-5">
            <div class="border-left-title mb-3">
                <h3 class="text-success">
                    {{ session('lang') == 'en' ? $section['title'] : getTranslatedBangla($section['title']) }}
                </h3>
            </div>
            <div>
                @if(session('lang'))
                    @if(session('lang') == 'en')
                        {!! $project[$section['field']] !!}
                    @else
                        {!! getTranslatedValue('projects', $section['field'], $project->id) !!}
                    @endif
                @endif
            </div>
        </div>
    @endforeach
</section>

@endsection
