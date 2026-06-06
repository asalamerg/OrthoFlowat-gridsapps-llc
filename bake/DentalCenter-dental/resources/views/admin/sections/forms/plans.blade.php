<div class="row">
    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('plans_title', __('sections.title').':') !!}
        {!! Form::text('plans_title', setting_section('plans_title'), ['class' => 'form-control  '. ($errors->has('plans_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('plans_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('plans_title') }}</small>

        </span>
        @endif
    </div>


    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('plans_description', __('sections.description').':') !!}
        {!! Form::textarea('plans_description', setting_section('plans_description'), ['class' => 'form-control  '. ($errors->has('plans_description')?' is-invalid ':'')]) !!}

        @if ($errors->has('plans_description'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('plans_description') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('plans_link', __('sections.link').':') !!}
        {!! Form::text('plans_link', setting_section('plans_link'), ['class' => 'form-control  '. ($errors->has('plans_link')?' is-invalid ':'')]) !!}

        @if ($errors->has('plans_link'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('plans_link') }}</small>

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
            {!! Form::text("plans_image", setting_section('plans_image'), ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has('plans_image')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
    </div>

    <div class="plans-list-repeater col-sm-12 col-lg-12 mb-3">
        <h2>{{ __('sections.list')}}:</h2>
        <div data-repeater-list="plans_list">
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
                    <div class="col-md-3 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="price">{{trans('sections.price')}}</label>
                            <input
                                type="text"
                                class="form-control"
                                id="price"
                                name="price"
                                aria-describedby="price"
                                placeholder=""
                            />
                        </div>
                    </div>
                    <div class="col-md-3 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="currency">{{trans('sections.currency')}}</label>
                            <input
                                type="text"
                                class="form-control"
                                id="currency"
                                name="currency"
                                aria-describedby="currency"
                                placeholder=""
                            />
                        </div>
                    </div>
                    <div class="col-md-2 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="period">{{trans('sections.period')}}</label>
                            <select
                                class="form-control"
                                id="period"
                                name="period"
                                aria-describedby="period"

                            >
                                <option value="monthly">monthly</option>
                                <option value="yearly">yearly</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="is_popular">{{trans('sections.isPopular')}}</label>
                            <select
                                class="form-control"
                                id="is_popular"
                                name="is_popular"
                                aria-describedby="is_popular"

                            >
                                <option value="1">yes</option>
                                <option value="0">no</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 col-12">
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
                <!-- innner repeater -->
                <div class="inner-repeater mx-3">
                    <div data-repeater-list="inner-list">
                        <div data-repeater-item>
                            <div class="row d-flex align-items-end">
                                <div class="col-md-6 col-12">
                                    <div class="mb-1">
                                        <label class="form-label" for="title_feature">{{trans('sections.title_feature')}}</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="title_feature"
                                            name="title_feature"
                                            aria-describedby="title_feature"
                                            placeholder=""
                                        />
                                    </div>
                                </div>

                                <div class="col-md-3 col-12">
                                    <div class="mb-1">
                                        <label class="form-label" for="icon_feature">{{trans('sections.icon_feature')}}</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="icon_feature"
                                            name="icon_feature"
                                            aria-describedby="icon_feature"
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

    @include('admin.sections.style',['section_key'=>'plans'])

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
        repeater = $('.plans-list-repeater, .repeater-default').repeater({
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

        @if(setting_section('plans_list'))
        repeater.setList({!! (setting_section('plans_list')) !!});
        @endif

    </script>

@endpush

