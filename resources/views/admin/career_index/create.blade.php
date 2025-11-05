    <!-- Add modal content -->
    <div id="addModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form class="needs-validation" novalidate action="{{ route($route . '.store') }}" method="post"
                    enctype="multipart/form-data">
                    @csrf

                    <div class="modal-header">
                        <h4 class="modal-title" id="myModalLabel">{{ __('dashboard.add') }} {{ $title }}</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <div class="modal-body">
                        <!-- Form Start -->
                        <div class="form-group">
                            <label for="title_one">Title One<span>*</span></label>
                            <input type="text" class="form-control" name="title_one" id="title_one"
                                value="{{ old('title_one') }}" required>

                            <div class="invalid-feedback">
                                {{ __('dashboard.please_provide') }} {{ __('dashboard.title_one') }}
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="short_desc">Short Descriptionc<span>*</span></label>
                            <input type="text" class="form-control" name="short_desc" id="short_desc"
                                value="{{ old('short_desc') }}" required>

                            <div class="invalid-feedback">
                                {{ __('dashboard.please_provide') }} {{ __('dashboard.short_desc') }}
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="long_desc">Long Description<span>*</span></label>
                            <textarea class="form-control summernote" name="long_desc" id="long_desc" rows="8" required>{{ old('long_desc') }}</textarea>

                            <div class="invalid-feedback">
                                {{ __('dashboard.please_provide') }} {{ __('dashboard.long_desc') }}
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="title_two">Title Two<span>*</span></label>
                            <input type="text" class="form-control" name="title_two" id="title_two"
                                value="{{ old('title_two') }}" required>

                            <div class="invalid-feedback">
                                {{ __('dashboard.please_provide') }} {{ __('dashboard.title_two') }}
                            </div>
                        </div>
                        <!-- Form End -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light"
                            data-dismiss="modal">{{ __('dashboard.close') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('dashboard.save') }}</button>
                    </div>
                </form>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
