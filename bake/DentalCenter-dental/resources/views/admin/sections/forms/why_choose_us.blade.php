<div class="row">
    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('why_choose_us_title', __('sections.title').':') !!}
        {!! Form::text('why_choose_us_title', setting_section('why_choose_us_title'), ['class' => 'form-control  '. ($errors->has('why_choose_us_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('why_choose_us_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('why_choose_us_title') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('why_choose_us_sub_title', __('sections.sub_title').':') !!}
        {!! Form::text('why_choose_us_sub_title', setting_section('why_choose_us_sub_title'), ['class' => 'form-control  '. ($errors->has('why_choose_us_sub_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('why_choose_us_sub_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('why_choose_us_sub_title') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('why_choose_us_description', __('sections.description').':') !!}
        {!! Form::textarea('why_choose_us_description', setting_section('why_choose_us_description'), ['class' => 'form-control  '. ($errors->has('why_choose_us_description')?' is-invalid ':'')]) !!}

        @if ($errors->has('why_choose_us_description'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('why_choose_us_description') }}</small>

        </span>
        @endif
    </div>
    <div class="why_choose_us-list-repeater col-sm-12 col-lg-12 mb-3">
        <div data-repeater-list="why_choose_us_list">
            <div data-repeater-item>
                <div class="row d-flex align-items-end">
                    <div class="col-md-4 col-12">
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
                            <label class="form-label" for="description">{{trans('sections.description')}}</label>
                            <input
                                type="text"
                                class="form-control"
                                id="descriptions"
                                name="description"
                                aria-describedby="description"
                                placeholder=""
                            />
                        </div>
                    </div>

                    <div class="col-md-2 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="icon">{{trans('sections.icon')}}</label>
                            <input
                                type="text"
                                class="form-control"
                                id="icon"
                                name="icon"
                                aria-describedby="icon"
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


    <div class="form-group col-sm-6">
        <h2 class="">{{trans('sections.image')}}</h2>
        <div class="input-group">
                <span class="input-group-btn">
                <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary text-white lfm">
                <i class="fa fa-image"></i> {{trans('lang.choose')}}
                </a>
                </span>
            {!! Form::text("why_choose_us_image", setting_section('why_choose_us_image'), ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has('why_choose_us_image')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
    </div>

    @include('admin.sections.style',['section_key'=>'why_choose_us'])

</div>

@push('css')
    <!-- Start inputTags -->
    <link rel="stylesheet" href="{{asset('assets/css/inputTags.css')}}"/>
    <!-- End inputTags -->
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
        $repeater = $('.why_choose_us-list-repeater, .repeater-default').repeater({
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
        @if(setting_section('why_choose_us_list'))
        $repeater.setList({!! (setting_section('why_choose_us_list')) !!});
        @endif

    </script>

@endpush

