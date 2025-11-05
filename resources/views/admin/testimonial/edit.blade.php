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
                                value="{{ getTranslatedValue('testimonials', 'title', $row->id, 'bn') }}">
                        </div>

                        {{-- <div class="form-group">
                        <label for="designation">{{ __('dashboard.designation') }} <span>*</span></label>
                        <input type="text" class="form-control" name="designation" id="designation" value="{{ $row->designation }}" required>

                        <div class="invalid-feedback">
                          {{ __('dashboard.please_provide') }} {{ __('dashboard.designation') }}
                        </div>
                    </div> --}}

                        {{-- <div class="form-group">
                        <label for="organization">{{ __('dashboard.organization') }}</label>
                        <input type="text" class="form-control" name="organization" id="organization" value="{{ $row->organization }}">

                        <div class="invalid-feedback">
                          {{ __('dashboard.please_provide') }} {{ __('dashboard.organization') }}
                        </div>
                    </div> --}}

                        <div class="form-group lang-content lang-en">
                            <label for="description">{{ __('dashboard.description') }} <span>*</span></label>
                            <textarea class="form-control summernote" name="description" id="description" rows="8" required>{!! $row->description !!}</textarea>

                            <div class="invalid-feedback">
                                {{ __('dashboard.please_provide') }} {{ __('dashboard.description') }}
                            </div>
                        </div>
                        
                        <div class="form-group lang-content lang-bn d-none">
                            <label for="description_bn">সংক্ষিপ্ত বিবরণ</label>
                            <textarea class="form-control summernote" name="description_bn" id="description_bn" rows="4">{!! getTranslatedValue('testimonials', 'description', $row->id, 'bn') !!}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="image">{{ __('dashboard.photo') }} </label>
                            <input type="file" class="form-control" name="image" id="image">

                            <div class="invalid-feedback">
                                {{ __('dashboard.please_provide') }} {{ __('dashboard.photo') }}
                            </div>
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
    </div><!-- /.modal -->
    
    <!-- JavaScript for Language Switching -->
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

