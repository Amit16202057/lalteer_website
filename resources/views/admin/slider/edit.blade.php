<!-- Edit modal content -->
<div id="editModal-{{ $row->id }}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form class="needs-validation" novalidate action="{{ route($route . '.update', $row->id) }}" method="post"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">{{ __('dashboard.edit') }} {{ $title }}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <!-- Language Selection Dropdown -->
                    <div class="form-group">
                        <label for="language">{{ __('dashboard.select_language') }}</label>
                        <select class="form-control" id="language">
                            <option value="en" selected>English</option>
                            <option value="bn">বাংলা</option>
                        </select>
                    </div>

                    <!-- Form Fields -->
                    <div class="form-group lang-content lang-en">
                        <label for="title">{{ __('dashboard.title') }} <span>*</span></label>
                        <input type="text" class="form-control" name="title" id="title"
                            value="{{ $row->title }}">
                    </div>

                    <div class="form-group lang-content lang-bn d-none">
                        <label for="title_bn">বাংলা শিরোনাম</label>
                        <input type="text" class="form-control" name="title_bn" id="title_bn"
                            value="{{ getTranslatedValue('sliders', 'title', $row->id, 'bn') }}">
                    </div>

                    <div class="form-group lang-content lang-en">
                        <label for="description">{{ __('dashboard.description') }}</label>
                        <textarea class="form-control summernote" name="description" id="description" rows="8">{!! $row->description !!}</textarea>
                    </div>

                    <div class="form-group lang-content lang-bn d-none">
                        <label for="description_bn">বাংলা বিবরণ</label>
                        <textarea class="form-control summernote" name="description_bn" id="description_bn" rows="8">{!! getTranslatedValue('sliders', 'description', $row->id, 'bn') !!}</textarea>
                    </div>

                    <div class="form-group lang-content lang-en">
                        <label for="short_description">Short Description</label>
                        <textarea class="form-control summernote" name="short_description" id="short_description" rows="4">{!! $row->short_description !!}</textarea>
                    </div>

                    <div class="form-group lang-content lang-bn d-none">
                        <label for="short_description_bn">সংক্ষিপ্ত বিবরণ</label>
                        <textarea class="form-control summernote" name="short_description_bn" id="short_description_bn" rows="4">{!! getTranslatedValue('sliders', 'short_description', $row->id, 'bn') !!}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="image">{{ __('dashboard.thumbnail') }}
                            <span>{{ __('dashboard.image_size', ['height' => 800, 'width' => 1920]) }}</span></label>
                        <input type="file" class="form-control" name="image" id="image">
                    </div>

                    @if ($row->image)
                        <img src="{{ asset('uploads/sliders/' . $row->image) }}" alt="Slider Image" class="img-thumbnail mt-2" width="200">
                    @endif

                    <div class="form-group">
                        <label for="link">{{ __('dashboard.web_link') }}</label>
                        <input type="url" class="form-control" name="link" id="link"
                            value="{{ $row->link }}">
                    </div>

                    <div class="form-group">
                        <label for="status">{{ __('dashboard.select_status') }}</label>
                        <select class="wide" name="status" id="status" data-plugin="customselect">
                            <option value="1" @if ($row->status == 1) selected @endif>
                                {{ __('dashboard.active') }}</option>
                            <option value="0" @if ($row->status == 0) selected @endif>
                                {{ __('dashboard.inactive') }}</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light"
                        data-dismiss="modal">{{ __('dashboard.close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('dashboard.update') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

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
