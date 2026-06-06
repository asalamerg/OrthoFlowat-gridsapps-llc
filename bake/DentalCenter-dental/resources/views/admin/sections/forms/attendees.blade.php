<div class="row">
    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('attendees_title', __('sections.title').':') !!}
        {!! Form::text('attendees_title', setting_section('attendees_title'), ['class' => 'form-control  '. ($errors->has('attendees_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('attendees_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('attendees_title') }}</small>

        </span>
        @endif
    </div>
    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('attendees_type', __('sections.type').':') !!}
        {!! Form::select('attendees_type',['vertical'=>trans('sections.vertical'),'horizontal'=>trans('sections.horizontal')], setting_section('attendees_type'), ['class' => 'form-control  '. ($errors->has('attendees_type')?' is-invalid ':'')]) !!}

        @if ($errors->has('attendees_type'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('attendees_type') }}</small>

        </span>
        @endif
    </div>


    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('attendees_description', __('sections.description').':') !!}
        {!! Form::textarea('attendees_description', setting_section('attendees_description'), ['class' => 'form-control  '. ($errors->has('attendees_description')?' is-invalid ':'')]) !!}

        @if ($errors->has('attendees_description'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('attendees_description') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('attendees_link', __('sections.link').':') !!}
        {!! Form::text('attendees_link', setting_section('attendees_link'), ['class' => 'form-control  '. ($errors->has('attendees_link')?' is-invalid ':'')]) !!}

        @if ($errors->has('attendees_link'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('attendees_link') }}</small>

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
            {!! Form::text("attendees_image", setting_section('attendees_image'), ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has('attendees_image')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
    </div>




    <div class="attendees-list-repeater col-sm-12 col-lg-12 mb-3">
        <h2>{{ __('sections.list')}}:</h2>
        <div data-repeater-list="attendees_list">
            <div data-repeater-item>
                <div class="row d-flex align-items-end">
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
                                id="description"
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


    @include('admin.sections.style',['section_key'=>'attendees'])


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
        repeater = $('.attendees-list-repeater, .repeater-default').repeater({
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

        @if(setting_section('attendees_list'))
        repeater.setList({!! (setting_section('attendees_list')) !!});
        @endif

    </script>

@endpush

