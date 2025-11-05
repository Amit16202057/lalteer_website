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
                        <label for="title_bn"> শিরোনাম</label>
                        <input type="text" class="form-control" name="title_bn" id="title_bn"
                            value="{{ getTranslatedValue('projects', 'title', $row->id, 'bn') }}">
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" class="form-control" required>
                            <option value="">Select Status</option>
                            <option value="ongoing" {{ $row->status === 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                            <option value="completed" {{ $row->status === 'completed' ? 'selected' : '' }}>Completed
                            </option>
                        </select>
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
                        <label for="title2_bn">দ্বিতীয় শিরোনাম</label>
                        <input type="text" class="form-control" name="title2_bn" id="title2_bn"
                            value="{{ getTranslatedValue('projects', 'title2', $row->id, 'bn') }}">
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
                        <textarea class="form-control summernote" name="description_bn" id="description_bn" rows="8">{!! getTranslatedValue('projects', 'description', $row->id, 'bn') !!}</textarea>
                    </div>

                    <!-- New description2 -->
                    <div class="form-group lang-content lang-en">
                        <label for="description2">Additional Description</label>
                        <textarea class="form-control" name="description2" id="description2" rows="4">{{ $row->description2 }}</textarea>
                    </div>
                    <div class="form-group lang-content lang-bn d-none">
                        <label for="description2_bn">ছোট বিবরণ</label>
                        <textarea class="form-control summernote" name="description2_bn" id="description2_bn" rows="8">{!! getTranslatedValue('projects', 'description2', $row->id, 'bn') !!}</textarea>
                    </div>

                    <!-- Single Image (Photo) -->
                    <div class="form-group">
                        <label for="image">{{ __('dashboard.photo') }}[450px*275px] </label>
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

                        <div class="invalid-feedback">
                            {{ __('dashboard.please_provide') }} {{ __('dashboard.photo') }}
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="image">Project Aim Photo[802px*635px]</label>
                        <input type="file" class="form-control" name="projects_aim_photo" id="projects_aim_photo">
                        <div class="invalid-feedback">
                            {{ __('dashboard.please_provide') }} {{ __('dashboard.photo') }}
                        </div>
                    </div>
                    <div class="form-group lang-content lang-en">
                        <label for="title">Aim Title</label>
                        <input type="text" class="form-control" name="projects_aim_title" id="projects_aim_title"
                            value="{{ $row->projects_aim_title }}">
                    </div>
                    <div class="form-group lang-content lang-bn d-none">
                        <label for="projects_aim_title_bn">এয়ম শিরোনাম</label>
                        <input type="text" class="form-control" name="projects_aim_title_bn" id="projects_aim_title_bn"
                            value="{{ getTranslatedValue('projects', 'projects_aim_title', $row->id, 'bn') }}">
                    </div>
                     
                    <div class="form-group lang-content lang-en">
                        <label for="description2">Objectives[separated by coma(,)]</label>
                        <textarea class="form-control" name="objectives" id="objectives" rows="5">{{ $row->objectives }}</textarea>
                    </div>
                    <div class="form-group lang-content lang-bn d-none">
                        <label for="objectives_bn">উদ্দেশ্য</label>
                        <textarea class="form-control summernote" name="objectives_bn" id="objectives_bn" rows="8">{!! getTranslatedValue('projects', 'objectives', $row->id, 'bn') !!}</textarea>
                    </div>
                    
                    <div class="form-group lang-content lang-en">
                        <label for="description2">Partnership</label>
                        <textarea class="form-control" name="partnership" id="partnership" rows="5">{{ $row->partnership }}</textarea>
                    </div>
                    <div class="form-group lang-content lang-bn d-none">
                        <label for="partnership_bn">অংশীদারিত্ব</label>
                        <textarea class="form-control summernote" name="partnership_bn" id="partnership_bn" rows="8">{!! getTranslatedValue('projects', 'partnership', $row->id, 'bn') !!}</textarea>
                    </div>
                    
                    <div class="form-group lang-content lang-en">
                        <label for="description2">Key info</label>
                        <textarea class="form-control" name="key_info" id="key_info" rows="5">{{ $row->key_info }}</textarea>
                    </div>
                    <div class="form-group lang-content lang-bn d-none">
                        <label for="key_info_bn">মূল তথ্য</label>
                        <textarea class="form-control summernote" name="key_info_bn" id="key_info_bn" rows="8">{!! getTranslatedValue('projects', 'key_info', $row->id, 'bn') !!}</textarea>
                    </div>
                    
                    <div class="form-group lang-content lang-en">
                        <label for="description2">Key highlight</label>
                        <textarea class="form-control" name="key_highlight" id="key_highlight" rows="5">{{ $row->key_highlight }}</textarea>
                    </div>
                    <div class="form-group lang-content lang-bn d-none">
                        <label for="key_highlight_bn">মূল হাইলাইট</label>
                        <textarea class="form-control summernote" name="key_highlight_bn" id="key_highlight_bn" rows="8">{!! getTranslatedValue('projects', 'key_highlight', $row->id, 'bn') !!}</textarea>
                    </div>
                    
                    <div class="form-group lang-content lang-en">
                        <label for="key_achievement">Key Achievement</label>
                        <textarea class="form-control" name="key_achievement" id="key_achievement" rows="5">{{ $row->key_achievement }}</textarea>
                    </div>
                    <div class="form-group lang-content lang-bn d-none">
                        <label for="key_achievement_bn">মূল অর্জন</label>
                        <textarea class="form-control summernote" name="key_achievement_bn" id="key_achievement_bn" rows="8">{!! getTranslatedValue('projects', 'key_achievement', $row->id, 'bn') !!}</textarea>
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
