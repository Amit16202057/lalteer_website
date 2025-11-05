@extends('admin.layouts.master')
{{-- @section('title', $title) --}}
@section('content')
    <div class="container" style="padding-top: 40px">
        <!-- <h1>Chairman Message</h1> -->

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('admin.chairman_message.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

                        <!-- Language Selection Dropdown -->
                        <div class="form-group">
                            <label for="language">{{ __('dashboard.select_language') }}</label>
                            <select class="form-control" id="language">
                                <option value="en" selected>English</option>
                                <option value="bn">বাংলা</option>
                            </select>
                        </div>

            <!-- <div class="form-group lang-content lang-en">
                <label for="title">Title:</label>
                <input type="text" name="title" id="title" class="form-control"
                    value="{{ old('title', $chairmanMessage->title ?? '') }}" required>
            </div> -->

            <div class="form-group lang-content lang-bn d-none">
                            <label for="title_bn">বাংলা শিরোনাম</label>
                            <input type="text" class="form-control" name="title_bn" id="title_bn"
                                value="{{ getTranslatedValue('chairman_messages', 'title', $chairmanMessage->id, 'bn') }}">
                        </div>

            <div class="form-group lang-content lang-en">
                <label for="designation">Designation:</label>
                <input type="text" name="designation" id="designation" class="form-control"
                    value="{{ old('designation', $chairmanMessage->designation ?? '') }}" required>
            </div>

            <div class="form-group lang-content lang-bn d-none">
                            <label for="designation_bn">পদবি</label>
                            <input type="text" class="form-control" name="designation_bn" id="designation_bn"
    value="{{ old('designation_bn', getTranslatedValue('chairman_messages', 'designation', $chairmanMessage->id, 'bn')) }}">
                        </div>

            <div class="form-group lang-content lang-en">
                <label for="description">Description:</label>
                <textarea name="description" id="description" class="form-control" rows="5" required>{{ old('description', $chairmanMessage->description ?? '') }}</textarea>
            </div>

            <div class="form-group lang-content lang-bn d-none">
                            <label for="description_bn">বিবরণ</label>
                            <textarea class="form-control summernote" name="description_bn" id="description_bn" rows="4">{!! getTranslatedValue('chairman_messages', 'description', $chairmanMessage->id, 'bn') !!}</textarea>
                        </div>


            <div class="form-group">
                <label for="image">Image:(324*324px)</label>
                <input type="file" name="image" id="image" class="form-control">
                @if (!empty($chairmanMessage->image_path))
                    <img src="{{ asset('/uploads/chairman_message/' . $chairmanMessage->image_path) }}" alt="Chairman Image"
                        width="150" class="mt-2">
                @endif
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>


    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const langSelect = document.getElementById("language");
        const langContents = document.querySelectorAll(".lang-content");

        // Initial Language Setup
        const selectedLang = langSelect.value;
        langContents.forEach((element) => {
            if (element.classList.contains(`lang-${selectedLang}`)) {
                element.classList.remove("d-none");
            } else {
                element.classList.add("d-none");
            }
        });

        // Switch Language on Change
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
