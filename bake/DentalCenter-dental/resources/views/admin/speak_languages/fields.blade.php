<div class="row">

    <div class="col-sm-12">
        <div class="row">
            <!-- title Field -->
            <div class="form-group col-sm-6   mb-3">
                {!! Form::label('title', __('speak_languages.fields.title').'*') !!}
                {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title')?' is-invalid':'')  ]) !!}
                @if ($errors->has('title'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('title') }}</small>
             </span>
                @endif
            </div>

            <!-- publish_date Field -->
            <div class="form-group col-sm-6   mb-3">
                {!! Form::label('publish_date', __('speak_languages.fields.publish_date').'*') !!}
                {!! Form::date('publish_date', null, ['class' => 'form-control' . ($errors->has('publish_date')?' is-invalid':'')  ]) !!}
                @if ($errors->has('publish_date'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('publish_date') }}</small>
             </span>
                @endif
            </div>

            <!-- short_description Field -->
            <div class="form-group col-sm-12   mb-3">
                {!! Form::label('short_description', __('speak_languages.fields.short_description')) !!}
                {!! Form::text('short_description', null, ['class' => 'form-control' . ($errors->has('short_description')?' is-invalid':'')  ]) !!}
                @if ($errors->has('short_description'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('short_description') }}</small>
             </span>
                @endif
            </div>

            <!-- description Field -->
            <div class="form-group col-sm-12   mb-3">
                {!! Form::label('description', __('speak_languages.fields.description').'*') !!}
                {!! Form::textarea('description', null, ['class' => 'form-control' . ($errors->has('description')?' is-invalid':'')  ]) !!}
                @if ($errors->has('description'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('description') }}</small>
             </span>
                @endif
            </div>

            <!-- main_lesson_id Field -->
            <div class="form-group col-sm-12 col-lg-12 mb-3">
                {!! Form::label('main_lesson_id', __('speak_languages.fields.main_lesson_id')) !!}
                {!! Form::select(
                    'main_lesson_id',
                    \App\Models\MainLesson::listsTranslations('title')->pluck('title', 'id')->toArray(),
                    null,
                    ['class' => 'form-control default-select ' . ($errors->has('main_lesson_id') ? ' is-invalid ' : '')],
                ) !!}
                <!--  [\App\Models\productCategory::all('name')->pluck('name', 'id')->toArray()], -->
                @if ($errors->has('main_lesson_id'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('main_lesson_id') }}</small>

                    </span>
                @endif
            </div>


            <div class="speak-list-repeater col-sm-12 col-lg-12 mb-3">
                <h2>{{ __('sections.list')}}:</h2>
                <div data-repeater-list="speak_list">
                    <div data-repeater-item>
                        <div class="row d-flex align-items-end">
                            <div class="col-md-6 col-12">
                                <div class="mb-1">
                                    <label class="form-label" for="title">{{trans('sections.title')}}</label>
                                    <textarea
                                        class="form-control"
                                        id="title"
                                        rows="5"
                                        name="title"
                                        aria-describedby="title"
                                        placeholder=""></textarea>
                                </div>
                            </div>

                            <div class="col-md-6 col-12">
                                <div class="mb-1">
                                    <label class="form-label" for="title_translate">{{trans('sections.title_translate')}}</label>
                                    <textarea
                                        rows="5"
                                        class="form-control"
                                        id="title_translate"
                                        name="title_translate"
                                        aria-describedby="title_translate"
                                        placeholder=""></textarea>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="mb-1">
                                    <label class="form-label" for="link">{{trans('sections.link_audio')}}</label>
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



                            <div class="col-md-6 col-12 mb-50">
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
                            <div data-repeater-list="words_list">
                                <div data-repeater-item>
                                    <div class="row d-flex align-items-end">
                                        <div class="col-md-6 col-12">
                                            <div class="mb-1">
                                                <label class="form-label" for="title_word">{{trans('sections.title_word')}}</label>
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    id="title_word"
                                                    name="title_word"
                                                    aria-describedby="title_word"
                                                    placeholder=""
                                                />
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-12">
                                            <div class="mb-1">
                                                <label class="form-label" for="translate_word">{{trans('sections.translate_word')}}</label>
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    id="translate_word"
                                                    name="translate_word"
                                                    aria-describedby="translate_word"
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



            <!-- order Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('order', __('speak_languages.fields.order').'*') !!}
                {!! Form::number('order', null, ['class' => 'form-control' . ($errors->has('order')?' is-invalid':'')  ]) !!}
                @if ($errors->has('order'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('order') }}</small>
             </span>
                @endif
            </div>


            <!-- meta_keywords Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('meta_keywords', __('speak_languages.fields.meta_keywords')) !!}
                {!! Form::text('meta_keywords', null, ['class' => 'form-control' . ($errors->has('meta_keywords')?' is-invalid':'')  ]) !!}
                @if ($errors->has('meta_keywords'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('meta_keywords') }}</small>
             </span>
                @endif
            </div>


            <!-- meta_description Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('meta_description', __('speak_languages.fields.meta_description')) !!}
                {!! Form::text('meta_description', null, ['class' => 'form-control' . ($errors->has('meta_description')?' is-invalid':'')  ]) !!}
                @if ($errors->has('meta_description'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('meta_description') }}</small>
             </span>
                @endif
            </div>




        <!-- image Field -->
            <div class="form-group col-sm-6">
                <h2 class="">{{trans('lang.choose_image')}}</h2>
                <div class="input-group">
                    <span class="input-group-btn">
                    <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary text-white lfm">
                    <i class="fa fa-image"></i> {{trans('lang.choose')}}
                    </a>
                    </span>
                    {!! Form::text('image', null, ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has('image')?' is-invalid':'')  ]) !!}
                </div>
                <div id="holder" style="margin-top:15px;max-height:100px;"></div>
            </div>


            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('status', __('speak_languages.fields.status')) !!}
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

            <div class="form-group  col-sm-6 col-lg-6 mb-3">
                {!! Form::label('is_paid', __('speak_languages.fields.is_paid')) !!}
                <div class="custom-control custom-switch custom-control-inline">
                    {!! Form::hidden('is_paid', 0) !!}
                    {!! Form::checkbox('is_paid', 1, null, ['id' => 'customSwitch1', 'class' => 'custom-control-input']) !!}
                    <label class="custom-control-label" for="customSwitch1"></label>
                </div>
                @if ($errors->has('is_paid'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('is_paid') }}</small>
                    </span>
                @endif


            </div>

  		<div class="form-group col-sm-6 mb-3">



            <!-- Submit Field -->
            <div class="form-group col-sm-12 col-lg-12">
                <div class="btn-showcase">
                    {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
                    <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
                    <a href="{{ route('speak_languages.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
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
        $('#lfm-gallery').filemanager('image', {prefix: route_prefix});

        $('#lfm').filemanager('image', {prefix: route_prefix});

    </script>

    <!-- Start inputTags -->
    <script src="{{asset('assets/js/scripts/inputTags.jquery.js')}}"></script>
    <!-- End inputTags -->

    <script>
        $('#tags').inputTags({
            max: 100,
            init: function ($elem) {
                //console.log('Event called on plugin init', $elem);
                $('.inputTags-field').attr('onkeydown', 'return event.key!==\'Enter\';')
            },
            create: function () {
                // console.log('Event called when an item is created');
            },
            update: function () {
                //  console.log('Event called when an item is updated');
            },
            destroy: function () {
                // console.log('Event called when an item is deleted');
            },
            selected: function () {
                //console.log('Event called when an item is selected');
            },
            unselected: function () {
                // console.log('Event called when an item is unselected');
            },
            change: function ($elem) {

                //  console.log('Event called on item change', $elem);
            },
            autocompleteTagSelect: function ($elem) {
                // console.log('Event called on tag selection', $elem);
            }
        });


    </script>

    <!-- Start repeater -->
    <script src="{{asset('assets/vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>
    <!-- End repeater -->

    <script>
        // form repeater jquery
        repeater = $('.speak-list-repeater, .repeater-default').repeater({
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

        @if(!empty($speak_language->speak_list) )
        repeater.setList({!! ($speak_language->speak_list) !!});
        @endif

    </script>
@endpush
