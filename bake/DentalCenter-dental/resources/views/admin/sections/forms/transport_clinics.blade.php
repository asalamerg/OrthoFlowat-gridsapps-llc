<div class="row">
    <!-- text Field -->
    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('transport_clinics_title', __('sections.title').':') !!}
        {!! Form::text('transport_clinics_title', setting_section('transport_clinics_title'), ['class' => 'form-control  '. ($errors->has('transport_clinics_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('transport_clinics_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('transport_clinics_title') }}</small>

        </span>
        @endif
    </div>
    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('transport_clinics_sub_title', __('sections.sub_title').':') !!}
        {!! Form::text('transport_clinics_sub_title', setting_section('transport_clinics_sub_title'), ['class' => 'form-control  '. ($errors->has('transport_clinics_sub_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('transport_clinics_sub_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('transport_clinics_sub_title') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('transport_clinics_description', __('sections.description').':') !!}
        {!! Form::textarea('transport_clinics_description', setting_section('transport_clinics_description'), ['class' => 'form-control  '. ($errors->has('transport_clinics_description')?' is-invalid ':'')]) !!}

        @if ($errors->has('transport_clinics_description'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('transport_clinics_description') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('transport_clinics_link', __('sections.link').':') !!}
        {!! Form::url('transport_clinics_link', setting_section('transport_clinics_link'), ['class' => 'form-control  '. ($errors->has('transport_clinics_link')?' is-invalid ':'')]) !!}

        @if ($errors->has('transport_clinics_link'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('transport_clinics_link') }}</small>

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
            {!! Form::text("transport_clinics_image", setting_section('transport_clinics_image'), ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has('transport_clinics_image')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
    </div>

    <div class="transport_clinics-list-repeater col-sm-12 col-lg-12 mb-3">
        <h2>{{ __('sections.list')}}:</h2>
        <div data-repeater-list="transport_clinics_list">
            <div data-repeater-item>
                <div class="row d-flex align-items-end">
                    <div class="col-md-8 col-12">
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
                <!-- innner repeater -->
                <div class="inner-repeater mx-3">
                    <div data-repeater-list="inner-list">
                        <div data-repeater-item>
                            <div class="row d-flex align-items-end">
                                <div class="col-md-6 col-12">
                                    <div class="mb-1">
                                        <label class="form-label" for="title_topic">{{trans('sections.title_topic')}}</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="title_topic"
                                            name="title_topic"
                                            aria-describedby="title_topic"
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
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-12">
                            <button class="btn btn-icon btn-primary" type="button" data-repeater-create>
                                <i data-feather="plus" class="me-25"></i>
                                <span>{{trans('lang.add_new')}}</span>
                            </button>
                        </div>
                    </div>
                </div>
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

    <div class="transport_clinics-image-list-repeater col-sm-12 col-lg-12 mb-3">
        <h2>{{ __('sections.image_list')}}:</h2>
        <div data-repeater-list="transport_clinics_image_list">
            <div data-repeater-item>
                <div class="row d-flex align-items-end">
                    <div class="col-md-3 col-12">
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
                            <label class="form-label" for="descriptions">{{trans('sections.description')}}</label>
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
                    <div class="col-md-3 col-12">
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

                    <div class="col-md-1 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="image">{{trans('sections.image')}}</label>
                            <input
                                type="text"
                                class="form-control"
                                id="image"
                                name="image"
                                aria-describedby="image"
                                placeholder=""
                            />
                        </div>
                    </div>

                    <div class="col-md-1 col-12 mb-50">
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

    @include('admin.sections.style',['section_key'=>'transport_clinics'])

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
        repeater = $('.transport_clinics-list-repeater, .repeater-default').repeater({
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
            },
            repeaters: [{
                // (Required)
                // Specify the jQuery selector for this nested repeater
                selector: '.inner-repeater',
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
                },

            }]
        });
        repeater_image = $('.transport_clinics-image-list-repeater, .repeater-default').repeater({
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

        @if(setting_section('transport_clinics_list'))
        repeater.setList({!! (setting_section('transport_clinics_list')) !!});
        @endif

        @if(setting_section('transport_clinics_image_list'))
        repeater_image.setList({!! (setting_section('transport_clinics_image_list')) !!});
        @endif

    </script>

@endpush

