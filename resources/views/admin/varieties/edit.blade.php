@extends('admin.layouts.master')

@section('content')
    <div class="container variety_section">
        <h1>Edit Variety</h1>

        <!-- Form for editing the variety -->
        <form action="{{ route('admin.varieties.update', $variety->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') <!-- This specifies that the form uses PUT method to update data -->

                    <!-- Language Selection Dropdown -->
                    <div class="form-group">
                        <label for="language">{{ __('dashboard.select_language') }}</label>
                        <select class="form-control" id="language">
                            <option value="en" selected>English</option>
                            <option value="bn">বাংলা</option>
                        </select>
                    </div>
                    
            <!-- Image input, showing existing image if available -->
            <div class="form-group">
                <label for="image">Image</label>
                <input type="file" name="image" class="form-control">
                @if ($variety->image)
                    <img src="{{ asset('/uploads/varieties/' . $variety->image) }}" alt="Current Image" class="mt-2"
                        width="150">
                @endif
            </div>

            <!-- Title field -->
            <div class="form-group lang-content lang-en">
                <label for="title">Title</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $variety->title) }}"
                    required>
            </div>
            <div class="form-group lang-content lang-bn d-none">
                <label for="title_bn">শিরোনাম</label>
                <input type="text" class="form-control" name="title_bn" id="title_bn"
                    value="{{ getTranslatedValue('varieties', 'title', $variety->id, 'bn') }}">
            </div>

            <!-- Breeder Name field -->
            <div class="form-group lang-content lang-en">
                <label for="breeder_name">Breeder Name</label>
                <input type="text" name="breeder_name" class="form-control"
                    value="{{ old('breeder_name', $variety->breeder_name) }}" required>
            </div>
            <div class="form-group lang-content lang-bn d-none">
                <label for="breeder_name_bn">প্রজননকারীর নাম</label>
                <input type="text" class="form-control" name="breeder_name_bn" id="breeder_name_bn"
                    value="{{ getTranslatedValue('varieties', 'breeder_name', $variety->id, 'bn') }}">
            </div>

            <!-- Crop dropdown with pre-selected crop -->
            <div class="form-group">
                <label for="crop_id">Crop</label>
                <select name="crop_id" class="form-control" required>
                    <option value="">Select Crops</option>
                    @foreach ($crops as $crop)
                        <option value="{{ $crop->id }}" {{ $crop->id == $variety->crop_id ? 'selected' : '' }}>
                            {{ $crop->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Color field -->
            <div class="form-group lang-content lang-en">
                <label for="color">Color</label>
                <input type="text" name="color" class="form-control" value="{{ old('color', $variety->color) }}">
            </div>
            <div class="form-group lang-content lang-bn d-none">
                <label for="color_bn">রঙ</label>
                <input type="text" class="form-control" name="color_bn" id="color_bn"
                    value="{{ getTranslatedValue('varieties', 'color', $variety->id, 'bn') }}">
            </div>

            <!-- Weight field -->
            <div class="form-group lang-content lang-en">
                <label for="weight">Weight</label>
                <input type="text" name="weight" class="form-control" value="{{ old('weight', $variety->weight) }}">
            </div>
            <div class="form-group lang-content lang-bn d-none">
                <label for="weight_bn">ওজন</label>
                <input type="text" class="form-control" name="weight_bn" id="weight_bn"
                    value="{{ getTranslatedValue('varieties', 'weight', $variety->id, 'bn') }}">
            </div>

            <!-- Rate field -->
            <div class="form-group lang-content lang-en">
                <label for="rate">Rate</label>
                <input type="text" name="rate" class="form-control" value="{{ old('rate', $variety->rate) }}">
            </div>
            <div class="form-group lang-content lang-bn d-none">
                <label for="rate_bn">হার</label>
                <input type="text" class="form-control" name="rate_bn" id="rate_bn"
                    value="{{ getTranslatedValue('varieties', 'rate', $variety->id, 'bn') }}">
            </div>

            <!-- Showing Time field -->
            <div class="form-group lang-content lang-en">
                <label for="showing_time">Showing Time</label>
                <input type="text" name="showing_time" class="form-control"
                    value="{{ old('showing_time', $variety->showing_time) }}">
            </div>
            <div class="form-group lang-content lang-bn d-none">
                <label for="showing_time_bn">প্রদর্শনের সময়</label>
                <input type="text" class="form-control" name="showing_time_bn" id="showing_time_bn"
                    value="{{ getTranslatedValue('varieties', 'showing_time', $variety->id, 'bn') }}">
            </div>

            <!-- Yield field -->
            <div class="form-group lang-content lang-en">
                <label for="yield">Yield</label>
                <input type="text" name="yield" class="form-control" value="{{ old('yield', $variety->yield) }}">
            </div>
            <div class="form-group lang-content lang-bn d-none">
                <label for="yield_bn">ফলন</label>
                <input type="text" class="form-control" name="yield_bn" id="yield_bn"
                    value="{{ getTranslatedValue('varieties', 'yield', $variety->id, 'bn') }}">
            </div>

            <!-- Maturity field -->
            <div class="form-group lang-content lang-en">
                <label for="maturity">Maturity</label>
                <input type="text" name="maturity" class="form-control"
                    value="{{ old('maturity', $variety->maturity) }}">
            </div>
            <div class="form-group lang-content lang-bn d-none">
                <label for="maturity_bn">পরিপক্কতা</label>
                <input type="text" class="form-control" name="maturity_bn" id="maturity_bn"
                    value="{{ getTranslatedValue('varieties', 'maturity', $variety->id, 'bn') }}">
            </div>

            <!-- Submit button -->
            <button type="submit" class="btn btn-primary mt-3">Update</button>
        </form>
    </div>
    <style>
        .variety_section {
            padding: 40px;
            margin-top: 20px;
            box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;
        }
    </style>
    
    
<!-- JavaScript for Language Switching -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const langSelect = document.getElementById("language");
        const langContents = document.querySelectorAll(".lang-content");

        langSelect.addEventListener("change", function () {
            const selectedLang = this.value;

            langContents.forEach((element) => {
                if (element.classList.contains(`lang-${selectedLang}`)) {
                    element.classList.remove("d-none");
                } else {
                    element.classList.add("d-none");
                }
            });
        });
    });
</script>
@endsection
