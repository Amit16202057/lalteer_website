    <!-- Edit modal content -->
    <div id="editModal-{{ $row->id }}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form class="needs-validation" novalidate action="{{ route($route . '.update', $row->id) }}"
                    method="post" enctype="multipart/form-data">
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
                            <label for="title_one">Title One<span>*</span></label>
                            <input type="text" class="form-control" name="title_one" id="title_one"
                                value="{{ $row->title_one }}" required>

                            <div class="invalid-feedback">
                                {{ __('dashboard.please_provide') }} {{ __('dashboard.title_one') }}
                            </div>
                        </div>
                        <div class="form-group lang-content lang-bn d-none">
                            <label for="title_one_bn">শিরোনাম</label>
                            <input type="text" class="form-control" name="title_one_bn" id="title_one_bn"
                                value="{{ getTranslatedValue('career_indices', 'title_one', $row->id, 'bn') }}">
                        </div>
                        
                        <div class="form-group lang-content lang-en">
                            <label for="short_desc">Short Description<span>*</span></label>
                            <input type="text" class="form-control" name="short_desc" id="short_desc"
                                value="{{ $row->short_desc }}" required>

                            <div class="invalid-feedback">
                                {{ __('dashboard.please_provide') }} {{ __('dashboard.title_one') }}
                            </div>
                        </div>
                        <div class="form-group lang-content lang-bn d-none">
                            <label for="short_desc_bn">ছোট বিবরণ</label>
                            <input type="text" class="form-control" name="short_desc_bn" id="short_desc_bn"
                                value="{{ getTranslatedValue('career_indices', 'short_desc', $row->id, 'bn') }}">
                        </div>

                        <div class="form-group lang-content lang-en">
                            <label for="long_desc">Long Description<span>*</span></label>
                            <textarea class="form-control summernote" name="long_desc" id="long_desc" rows="8" required>{!! $row->long_desc !!}</textarea>

                            <div class="invalid-feedback">
                                {{ __('dashboard.please_provide') }} {{ __('dashboard.long_desc') }}
                            </div>
                        </div>
                        <div class="form-group lang-content lang-bn d-none">
                            <label for="long_desc_bn">বড় বিবরণ</label>
                            <textarea class="form-control summernote" name="long_desc_bn" id="long_desc_bn" rows="8">{!! getTranslatedValue('career_indices', 'long_desc', $row->id, 'bn') !!}</textarea>
                        </div>
                        
                        <div class="form-group lang-content lang-en">
                            <label for="title_two">Title Two<span>*</span></label>
                            <input type="text" class="form-control" name="title_two" id="title_two"
                                value="{{ $row->title_two }}" required>

                            <div class="invalid-feedback">
                                {{ __('dashboard.please_provide') }} {{ __('dashboard.title_one') }}
                            </div>
                        </div>
                        <div class="form-group lang-content lang-bn d-none">
                            <label for="title_two_bn">শিরোনাম দুই</label>
                            <input type="text" class="form-control" name="title_two_bn" id="title_two_bn"
                                value="{{ getTranslatedValue('career_indices', 'title_two', $row->id, 'bn') }}">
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
