<div class="row">

    <div class="col-sm-12">
        <div class="row">
            <!-- title Field -->
            <div class="form-group col-sm-6   mb-3">
                {!! Form::label('title', __('experiments.fields.title').'*') !!}
                {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title')?' is-invalid':'')  ]) !!}
                @if ($errors->has('title'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('title') }}</small>
             </span>
                @endif
            </div>



            <!-- short_description Field -->
            <div class="form-group col-sm-6  mb-3">
                {!! Form::label('short_description', __('experiments.fields.short_description')) !!}
                {!! Form::text('short_description', null, ['class' => 'form-control' . ($errors->has('short_description')?' is-invalid':'')  ]) !!}
                @if ($errors->has('short_description'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('short_description') }}</small>
             </span>
                @endif
            </div>

            <!-- quantity Field -->
            <div class="form-group col-sm-6  mb-3">
                {!! Form::label('quantity', __('experiments.fields.quantity')) !!}
                {!! Form::text('quantity', null, ['class' => 'form-control' . ($errors->has('quantity')?' is-invalid':'')  ]) !!}
                @if ($errors->has('quantity'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('quantity') }}</small>
             </span>
                @endif
            </div>


            <!-- description Field -->
            <div class="form-group col-sm-12   mb-3">
                {!! Form::label('description', __('experiments.fields.description').'*') !!}
                {!! Form::textarea('description', null, ['class' => 'form-control' . ($errors->has('description')?' is-invalid':'')  ]) !!}
                @if ($errors->has('description'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('description') }}</small>
             </span>
                @endif
            </div>

            <!-- lab_type_id Field -->
            <div class="form-group col-sm-12 col-lg-12 mb-3">
                {!! Form::label('lab_type_id', __('experiments.fields.lab_type_id')) !!}
                {!! Form::select(
                    'lab_type_id',
                    \App\Models\LabType::listsTranslations('title')->pluck('title', 'id')->toArray(),
                    null,
                    ['class' => 'form-control default-select ' . ($errors->has('lab_type_id') ? ' is-invalid ' : '')],
                ) !!}
                @if ($errors->has('lab_type_id'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('lab_type_id') }}</small>

                    </span>
                @endif
            </div>


            <div class="attributes-repeater col-sm-12 col-lg-12 mb-3">
                <h2>{{ __('experiments.fields.attributes')}}:</h2>
                <div data-repeater-list="attributes">
                    <div data-repeater-item>
                        <div class="row d-flex align-items-end">
                            <div class="col-md-4 col-12">
                                <div class="mb-1">
                                    <label class="form-label" for="title">{{trans('experiments.fields.title')}}</label>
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
                                    <label class="form-label" for="value">{{trans('experiments.fields.value')}}</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="value"
                                        name="value"
                                        aria-describedby="value"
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
                <div class="row">
                    <div class="col-12">
                        <button class="btn btn-icon btn-primary" type="button" data-repeater-create>
                            <i data-feather="plus" class="me-25"></i>
                            <span>{{trans('lang.add_new')}}</span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="tools-repeater col-sm-12 col-lg-12 mb-3">
                <h2>{{ __('experiments.fields.tools')}}:</h2>
                <div data-repeater-list="tools">
                    <div data-repeater-item>
                        <div class="row d-flex align-items-end">
                            <div class="col-md-3 col-12">
                                <div class="mb-1">
                                    <label class="form-label" for="title">{{trans('experiments.fields.title')}}</label>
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
                                    <label class="form-label" for="mass">{{trans('experiments.fields.mass')}}</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="mass"
                                        name="mass"
                                        aria-describedby="mass"
                                        placeholder=""
                                    />
                                </div>
                            </div>
                            <div class="col-md-4 col-12">
                                <div class="mb-1">
                                    <label class="form-label" for="image">{{trans('experiments.fields.image_link')}}</label>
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
                <div class="row">
                    <div class="col-12">
                        <button class="btn btn-icon btn-primary" type="button" data-repeater-create>
                            <i data-feather="plus" class="me-25"></i>
                            <span>{{trans('lang.add_new')}}</span>
                        </button>
                    </div>
                </div>
            </div>



            <!-- order Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('order', __('experiments.fields.order').'*') !!}
                {!! Form::number('order', null, ['class' => 'form-control' . ($errors->has('order')?' is-invalid':'')  ]) !!}
                @if ($errors->has('order'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('order') }}</small>
             </span>
                @endif
            </div>




            <!-- experiment_video Field -->
            <div class="form-group col-sm-6  mb-3">
                {!! Form::label('experiment_video', __('experiments.fields.experiment_video')) !!}
                {!! Form::text('experiment_video', null, ['class' => 'form-control' . ($errors->has('experiment_video')?' is-invalid':'')  ]) !!}
                @if ($errors->has('experiment_video'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('experiment_video') }}</small>
             </span>
                @endif
            </div>

            <!-- steps_file Field -->
            <div class="form-group col-sm-6  mb-3">
                {!! Form::label('steps_file', __('experiments.fields.steps_file')) !!}
                {!! Form::text('steps_file', null, ['class' => 'form-control' . ($errors->has('steps_file')?' is-invalid':'')  ]) !!}
                @if ($errors->has('steps_file'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('steps_file') }}</small>
             </span>
                @endif
            </div>




            @include('includes.file-upload',['title'=>__('experiments.fields.guide_file'),'key'=>'guide_file','type'=>'file'])
{{--            @include('includes.file-upload',['title'=>__('experiments.fields.steps_file'),'key'=>'steps_file','type'=>'file'])--}}
            @include('includes.file-upload',['title'=>__('experiments.fields.enrichment_information_file'),'key'=>'enrichment_information_file','type'=>'file'])
            @include('includes.file-upload',['title'=>__('experiments.fields.background'),'key'=>'background','type'=>'image'])
            @include('includes.file-upload',['title'=>__('experiments.fields.image'),'key'=>'image','type'=>'image'])


            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('status', __('experiments.fields.status')) !!}
                <div class="custom-control custom-switch custom-control-inline">
                    {!! Form::hidden('status', 0) !!}
                    {!! Form::checkbox('status', 1, null,  ['id'=>"customSwitch2",'class' => 'custom-control-input']) !!}
                    <label class="custom-control-label" for="customSwitch2"></label>
                </div>
                @if ($errors->has('status'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('status') }}</small>

                     </span>
                @endif
            </div>


            <!-- Submit Field -->
            <div class="form-group col-sm-12 col-lg-12">
                <div class="btn-showcase">
                    {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
                    <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
                    <a href="{{ route('experiments.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
                </div>
            </div>

        </div>
    </div>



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


    </script>

    <!-- Start inputTags -->
    <script src="{{asset('assets/js/scripts/inputTags.jquery.js')}}"></script>
    <!-- End inputTags -->


    <!-- Start repeater -->
    <script src="{{asset('assets/vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>
    <!-- End repeater -->

    <script>
        // form repeater jquery
        repeater = $('.attributes-repeater, .repeater-default').repeater({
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
        });
        repeater_tools = $('.tools-repeater, .repeater-default').repeater({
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
        });

        @if(!empty($experiment->attributes) )
        repeater.setList({!! ($experiment->attributes) !!});
        @endif
        @if(!empty($experiment->tools) )
        repeater_tools.setList({!! ($experiment->tools) !!});
        @endif

    </script>
@endpush
