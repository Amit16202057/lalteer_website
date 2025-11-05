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
                    
                    <!-- Form Start -->
                    <div class="form-group lang-content lang-en">
                        <label for="title">{{ __('dashboard.name') }} <span>*</span></label>
                        <input type="text" class="form-control" name="title" id="title"
                            value="{{ $row->title }}" required>
                        <div class="invalid-feedback">
                            {{ __('dashboard.please_provide') }} {{ __('dashboard.name') }}
                        </div>
                    </div>
                    <div class="form-group lang-content lang-bn d-none">
                        <label for="title_bn">বাংলা শিরোনাম</label>
                        <input type="text" class="form-control" name="title_bn" id="title_bn"
                            value="{{ getTranslatedValue('research_and_develops', 'title', $row->id, 'bn') }}">
                    </div>
                    
                    <div class="form-group lang-content lang-en">
                        <label for="title">Title two(Sub title)</label>
                        <input type="text" class="form-control" name="title2" id="title2"
                            value="{{ $row->title2 }}">
                        <div class="invalid-feedback">
                            {{ __('dashboard.please_provide') }} {{ __('dashboard.name') }}
                        </div>
                    </div>
                    <div class="form-group lang-content lang-bn d-none">
                        <label for="title2_bn">দ্বিতীয় বাংলা শিরোনাম</label>
                        <input type="text" class="form-control" name="title2_bn" id="title2_bn"
                            value="{{ getTranslatedValue('research_and_develops', 'title2', $row->id, 'bn') }}">
                    </div>

                    <!-- Description -->
                    <div class="form-group lang-content lang-en">
                        <label for="description">{{ __('dashboard.description') }} <span>*</span></label>
                        <textarea class="form-control summernote" name="description" id="description" rows="8" required>{!! $row->description !!}</textarea>
                        <div class="invalid-feedback">
                            {{ __('dashboard.please_provide') }} {{ __('dashboard.description') }}
                        </div>
                    </div>
                    <div class="form-group lang-content lang-bn d-none">
                        <label for="description_bn">বিবরণ</label>
                        <textarea class="form-control summernote" name="description_bn" id="description_bn" rows="8">{!! getTranslatedValue('research_and_develops', 'description', $row->id, 'bn') !!}</textarea>
                    </div>

                    <!-- New description2 -->
                    <div class="form-group lang-content lang-en">
                        <label for="description2">Additional Description</label>
                        <textarea class="form-control" name="description2" id="description2" rows="4">{{ $row->description2 }}</textarea>
                    </div>
                    <div class="form-group lang-content lang-bn d-none">
                        <label for="description_bn">ছোট বিবরণ</label>
                        <textarea class="form-control summernote" name="description2_bn" id="description2_bn" rows="8">{!! getTranslatedValue('research_and_develops', 'description2', $row->id, 'bn') !!}</textarea>
                    </div>

                    <!-- Single Image (Photo) -->
                    <div class="form-group">
                        <label for="image">{{ __('dashboard.photo') }} </label>
                        <input type="file" class="form-control" name="image" id="image">

                        <div class="invalid-feedback">
                            {{ __('dashboard.please_provide') }} {{ __('dashboard.photo') }}
                        </div>
                    </div>

                    <!-- Multiple Images -->
                    <div class="form-group">
                        <label for="multiple_images">Multiple Image</label>
                        <input type="file" class="form-control" name="multiple_images[]" id="multiple_images"
                            multiple>
                        {{-- @if ($row->multiple_images)
                            <div class="mt-2">
                                <label>{{ __('dashboard.current_images') }}</label>
                                <div class="d-flex flex-wrap">
                                    @foreach (json_decode($row->multiple_images) as $image)
                                        <div class="position-relative mr-2 mb-2">
                                            <img src="{{ asset('storage/images/' . $image) }}" alt="image"
                                                class="img-thumbnail" width="100">
                                            <button type="button"
                                                class="btn btn-danger btn-sm position-absolute top-0 right-0"
                                                onclick="removeImage(this)">&times;</button>
                                            <input type="hidden" name="existing_images[]" value="{{ $image }}">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif --}}
                        <div class="invalid-feedback">
                            {{ __('dashboard.please_provide') }} {{ __('dashboard.photo') }}
                        </div>
                    </div>

                    <!-- Form End -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light"
                        data-dismiss="modal">{{ __('dashboard.close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('dashboard.update') }}</button>
                </div>
            </form>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>

<script>
    function removeImage(button) {
        const hiddenInput = button.parentElement.querySelector('input[type="hidden"]');
        button.parentElement.remove();
        hiddenInput.disabled = true; // Mark the image for deletion
    }
    
    
    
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

