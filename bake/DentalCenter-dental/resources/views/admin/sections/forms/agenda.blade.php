<div class="row">
    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('agenda_title', __('sections.title').':') !!}
        {!! Form::text('agenda_title', setting_section('agenda_title'), ['class' => 'form-control  '. ($errors->has('agenda_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('agenda_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('agenda_title') }}</small>

        </span>
        @endif
    </div>


    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('agenda_description', __('sections.description').':') !!}
        {!! Form::textarea('agenda_description', setting_section('agenda_description'), ['class' => 'form-control  '. ($errors->has('agenda_description')?' is-invalid ':'')]) !!}

        @if ($errors->has('agenda_description'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('agenda_description') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('agenda_link', __('sections.link').':') !!}
        {!! Form::text('agenda_link', setting_section('agenda_link'), ['class' => 'form-control  '. ($errors->has('agenda_link')?' is-invalid ':'')]) !!}

        @if ($errors->has('agenda_link'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('agenda_link') }}</small>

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
            {!! Form::text("agenda_image", setting_section('agenda_image'), ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has('agenda_image')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
    </div>

    <div class="agenda-list-repeater col-sm-12 col-lg-12 mb-3">
        <h2>{{ __('sections.list')}}:</h2>
        <div data-repeater-list="agenda_list">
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

                                <div class="col-md-4 col-12">
                                    <div class="mb-1">
                                        <label class="form-label" for="time_topic">{{trans('sections.time_topic')}}</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="time_topic"
                                            name="time_topic"
                                            aria-describedby="time_topic"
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

    @include('admin.sections.style',['section_key'=>'agenda'])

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
        repeater = $('.agenda-list-repeater, .repeater-default').repeater({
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

        @if(setting_section('agenda_list'))
        repeater.setList({!! (setting_section('agenda_list')) !!});
        @endif

    </script>

@endpush

