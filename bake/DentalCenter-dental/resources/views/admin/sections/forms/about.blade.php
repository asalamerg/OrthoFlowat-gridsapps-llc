<div class="row">
    <!-- about_title Field -->
    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('about_title', __('sections.title').':') !!}
        {!! Form::text('about_title', setting_section('about_title'), ['class' => 'form-control  '. ($errors->has('about_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('about_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('about_title') }}</small>

        </span>
        @endif
    </div>
    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('about_sub_title', __('sections.sub_title').':') !!}
        {!! Form::text('about_sub_title', setting_section('about_sub_title'), ['class' => 'form-control  '. ($errors->has('about_sub_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('about_sub_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('about_sub_title') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('about_description', __('sections.description').':') !!}
        {!! Form::text('about_description', setting_section('about_description'), ['class' => 'form-control  '. ($errors->has('about_description')?' is-invalid ':'')]) !!}

        @if ($errors->has('about_description'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('about_description') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('about_title_experience', __('sections.title_experience').':') !!}
        {!! Form::text('about_title_experience', setting_section('about_title_experience'), ['class' => 'form-control  '. ($errors->has('about_title_experience')?' is-invalid ':'')]) !!}

        @if ($errors->has('about_title_experience'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('about_title_experience') }}</small>

        </span>
        @endif
    </div>


    <div class="form-group col-sm-6">
        <h2 class="">{{trans('sections.image')}}</h2>
        <div class="input-group">
                <span class="input-group-btn">
                <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary text-white lfm">
                <i class="fa fa-image"></i> {{trans('lang.choose')}}
                </a>
                </span>
            {!! Form::text("about_image", setting_section('about_image'), ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has('about_image')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
    </div>



    <div class="about-list-repeater col-sm-12 col-lg-12 mb-3">
        <h2>{{ __('sections.skills')}}:</h2>
        <div data-repeater-list="about_list">
            <div data-repeater-item>
                <div class="row d-flex align-items-end">
                    <div class="col-md-6 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="title">{{trans('sections.title')}}</label>
                            <input
                                type="text"
                                class="form-control"
                                id="title"
                                name="title"
                                aria-describedby="title"
                                placeholder=""
                            />
                        </div>
                    </div>
                    <div class="col-md-4 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="percentage">{{trans('sections.percentage')}}</label>
                            <input
                                type="text"
                                pattern="([1-9][0-9])|100|[0-9]"
                                inputmode="numeric"
                                class="form-control"
                                id="percentage"
                                name="percentage"
                                aria-describedby="percentage"
                                placeholder=""
                            />
                        </div>
                    </div>

                    <div class="col-md-2 col-12 mb-50">
                        <div class="mb-1">
                            <button class="btn btn-outline-danger text-nowrap px-1" data-repeater-delete type="button">
                                <i data-feather="x" class="me-25"></i>
                                <span>{{trans('sections.delete')}}</span>
                            </button>
                        </div>
                    </div>
                </div>
                <hr/>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <button class="btn btn-icon btn-primary" type="button" data-repeater-create>
                    <i data-feather="plus" class="me-25"></i>
                    <span>{{trans('lang.add_new')}}</span>
                </button>
            </div>
        </div>
    </div>

    @include('admin.sections.style',['section_key'=>'about'])
</div>

@push('css')
@endpush
@push('vendor-scripts')

    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>


    <script>
        var route_prefix = "/admin/laravel-filemanager";
        $('#lfm').filemanager('image', {prefix: route_prefix});
    </script>

    <!-- Start repeater -->
    <script src="{{asset('assets/vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>
    <!-- End repeater -->

    <script>
        // form repeater jquery
        repeater = $('.about-list-repeater, .repeater-default').repeater({
            show: function () {
                $(this).slideDown();
                // Feather Icons
                if (feather) {
                    feather.replace({width: 14, height: 14});
                }
            },
            hide: function (deleteElement) {
                if (confirm('Are you sure you want to delete this element?')) {
                    $(this).slideUp(deleteElement);
                }
            }
        });

        @if(setting_section('about_list'))
        repeater.setList({!! (setting_section('about_list')) !!});
        @endif

    </script>

@endpush

