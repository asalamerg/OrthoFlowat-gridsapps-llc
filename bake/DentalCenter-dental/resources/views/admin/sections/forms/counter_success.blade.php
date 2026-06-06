<div class="row">
    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('counter_success_title', __('sections.title').':') !!}
        {!! Form::text('counter_success_title', setting_section('counter_success_title'), ['class' => 'form-control  '. ($errors->has('counter_success_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('counter_success_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('counter_success_title') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('counter_success_sub_title', __('sections.sub_title').':') !!}
        {!! Form::text('counter_success_sub_title', setting_section('counter_success_sub_title'), ['class' => 'form-control  '. ($errors->has('counter_success_sub_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('counter_success_sub_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('counter_success_sub_title') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('counter_success_description', __('sections.description').':') !!}
        {!! Form::textarea('counter_success_description', setting_section('counter_success_description'), ['class' => 'form-control  '. ($errors->has('counter_success_description')?' is-invalid ':'')]) !!}

        @if ($errors->has('counter_success_description'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('counter_success_description') }}</small>

        </span>
        @endif
    </div>



    <div class="counter_success-list-repeater col-sm-12 col-lg-12 mb-3">
        <div data-repeater-list="counter_success_list">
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
                            <label class="form-label" for="counter">{{trans('sections.counter')}}</label>
                            <input
                                type="text"
                                class="form-control"
                                id="counter"
                                name="counter"
                                aria-describedby="counter"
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


    @include('admin.sections.style',['section_key'=>'counter_success'])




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
        $repeater = $('.counter_success-list-repeater, .repeater-default').repeater({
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
        $repeater.setList({!! (setting_section('counter_success_list')) !!});


    </script>

@endpush

