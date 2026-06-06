<div class="row">
    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('benefits_title', __('sections.title').':') !!}
        {!! Form::text('benefits_title', setting_section('benefits_title'), ['class' => 'form-control  '. ($errors->has('benefits_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('benefits_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('benefits_title') }}</small>

        </span>
        @endif
    </div>
    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('benefits_type', __('sections.type').':') !!}
        {!! Form::select('benefits_type',['vertical'=>trans('sections.vertical'),'horizontal'=>trans('sections.horizontal')], setting_section('benefits_type'), ['class' => 'form-control  '. ($errors->has('benefits_type')?' is-invalid ':'')]) !!}

        @if ($errors->has('benefits_type'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('benefits_type') }}</small>

        </span>
        @endif
    </div>


    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('benefits_description', __('sections.description').':') !!}
        {!! Form::textarea('benefits_description', setting_section('benefits_description'), ['class' => 'form-control  '. ($errors->has('benefits_description')?' is-invalid ':'')]) !!}

        @if ($errors->has('benefits_description'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('benefits_description') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('benefits_link', __('sections.link').':') !!}
        {!! Form::text('benefits_link', setting_section('benefits_link'), ['class' => 'form-control  '. ($errors->has('benefits_link')?' is-invalid ':'')]) !!}

        @if ($errors->has('benefits_link'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('benefits_link') }}</small>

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
            {!! Form::text("benefits_image", setting_section('benefits_image'), ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has('benefits_image')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
    </div>


    <div class="form-group col-sm-12 col-lg-3 mb-3">
        {!! Form::label('benefits_text_color', __('sections.text_color').':') !!}
        {!! Form::color('benefits_text_color', setting_section('benefits_text_color'), ['class' => 'form-control  '. ($errors->has('benefits_text_color')?' is-invalid ':'')]) !!}

        @if ($errors->has('benefits_text_color'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('benefits_text_color') }}</small>

        </span>
        @endif
    </div>
    <div class="form-group col-sm-12 col-lg-3 mb-3">
        {!! Form::label('benefits_text_hover_color', __('sections.text_hover_color').':') !!}
        {!! Form::color('benefits_text_hover_color', setting_section('benefits_text_hover_color'), ['class' => 'form-control  '. ($errors->has('benefits_text_hover_color')?' is-invalid ':'')]) !!}

        @if ($errors->has('benefits_text_hover_color'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('benefits_text_hover_color') }}</small>

        </span>
        @endif
    </div>
    <div class="form-group col-sm-12 col-lg-3 mb-3">
        {!! Form::label('benefits_background_color', __('sections.background_color').':') !!}
        {!! Form::color('benefits_background_color', setting_section('benefits_background_color'), ['class' => 'form-control  '. ($errors->has('benefits_background_color')?' is-invalid ':'')]) !!}

        @if ($errors->has('benefits_background_color'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('benefits_background_color') }}</small>

        </span>
        @endif
    </div>
    <div class="form-group col-sm-12 col-lg-3 mb-3">
        {!! Form::label('benefits_background_hover_color', __('sections.background_hover_color').':') !!}
        {!! Form::color('benefits_background_hover_color', setting_section('benefits_background_hover_color'), ['class' => 'form-control  '. ($errors->has('benefits_background_hover_color')?' is-invalid ':'')]) !!}

        @if ($errors->has('benefits_background_hover_color'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('benefits_background_hover_color') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-3 mb-3">
        {!! Form::label('benefits_number_text_color', __('sections.number_text_color').':') !!}
        {!! Form::color('benefits_number_text_color', setting_section('benefits_number_text_color'), ['class' => 'form-control  '. ($errors->has('benefits_number_text_color')?' is-invalid ':'')]) !!}

        @if ($errors->has('benefits_number_text_color'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('benefits_number_text_color') }}</small>

        </span>
        @endif
    </div>
    <div class="form-group col-sm-12 col-lg-3 mb-3">
        {!! Form::label('benefits_number_text_hover_color', __('sections.number_text_hover_color').':') !!}
        {!! Form::color('benefits_number_text_hover_color', setting_section('benefits_number_text_hover_color'), ['class' => 'form-control  '. ($errors->has('benefits_number_text_hover_color')?' is-invalid ':'')]) !!}

        @if ($errors->has('benefits_number_text_hover_color'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('benefits_number_text_hover_color') }}</small>

        </span>
        @endif
    </div>
    <div class="form-group col-sm-12 col-lg-3 mb-3">
        {!! Form::label('benefits_number_background_color', __('sections.number_background_color').':') !!}
        {!! Form::color('benefits_number_background_color', setting_section('benefits_number_background_color'), ['class' => 'form-control  '. ($errors->has('benefits_number_background_color')?' is-invalid ':'')]) !!}

        @if ($errors->has('benefits_number_background_color'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('benefits_number_background_color') }}</small>

        </span>
        @endif
    </div>
    <div class="form-group col-sm-12 col-lg-3 mb-3">
        {!! Form::label('benefits_number_background_hover_color', __('sections.number_background_hover_color').':') !!}
        {!! Form::color('benefits_number_background_hover_color', setting_section('benefits_number_background_hover_color'), ['class' => 'form-control  '. ($errors->has('benefits_number_background_hover_color')?' is-invalid ':'')]) !!}

        @if ($errors->has('benefits_number_background_hover_color'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('benefits_number_background_hover_color') }}</small>

        </span>
        @endif
    </div>

    <div class="benefits-list-repeater col-sm-12 col-lg-12 mb-3">
        <h2>{{ __('sections.list')}}:</h2>
        <div data-repeater-list="benefits_list">
            <div data-repeater-item>
                <div class="row d-flex align-items-end">
                    <div class="col-md-1 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="number">{{trans('sections.number')}}</label>
                            <input
                                type="text"
                                class="form-control"
                                id="number"
                                name="number"
                                aria-describedby="number"
                                placeholder=""
                            />
                        </div>
                    </div>
                    <div class="col-md-2 col-12">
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
                    <div class="col-md-3 col-12">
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
                            <label class="form-label" for="icon">{{trans('sections.icon') .' / '. trans('sections.image_link')}}</label>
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
                    <div class="col-md-2 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="link">{{trans('sections.link')}}</label>
                            <input
                                type="text"
                                class="form-control"
                                id="link"
                                name="link"
                                aria-describedby="link"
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


    @include('admin.sections.style',['section_key'=>'benefits'])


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
        repeater = $('.benefits-list-repeater, .repeater-default').repeater({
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

        @if(setting_section('benefits_list'))
        repeater.setList({!! (setting_section('benefits_list')) !!});
        @endif

    </script>

@endpush

