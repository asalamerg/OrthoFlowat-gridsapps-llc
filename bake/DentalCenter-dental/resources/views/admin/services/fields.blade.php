<div class="row">


    <div class="col-sm-12">
        <div class="row">
            <!-- title Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('title', __('services.fields.title') . '*') !!}
                {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('title'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('title') }}</small>
                    </span>
                @endif
            </div>

            <!-- icon Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('icon', __('services.fields.icon') . '*') !!}
                {!! Form::text('icon', null, ['class' => 'form-control' . ($errors->has('icon') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('icon'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('icon') }}</small>
                    </span>
                @endif
            </div>

            <!-- short_description Field -->
            <div class="form-group col-sm-12 col-lg-12 mb-3">
                {!! Form::label('short_description', __('services.fields.short_description') . '*') !!}
                {!! Form::text('short_description', null, [
    'class' => 'form-control' . ($errors->has('short_description') ? ' is-invalid' : ''),
]) !!}
                @if ($errors->has('short_description'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('short_description') }}</small>
                    </span>
                @endif
            </div>

            <!-- description Field -->
            <div class="form-group col-sm-12 col-lg-12 mb-3">
                {!! Form::label('description', __('services.fields.description') . '*') !!}
                {!! Form::textarea('description', null, [
    'class' => 'form-control' . ($errors->has('description') ? ' is-invalid' : ''),
]) !!}
                @if ($errors->has('description'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('description') }}</small>
                    </span>
                @endif
            </div>

            <!-- order Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('order', __('services.fields.order') . '*') !!}
                {!! Form::number('order', null, ['class' => 'form-control' . ($errors->has('order') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('order'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('order') }}</small>
                    </span>
                @endif
            </div>

            <!-- category Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('category', __('services.fields.category')) !!}
                {!! Form::select(
    'category_id',
    \App\Models\Category::listsTranslations('name')->pluck('name', 'id')->toArray(),
    null,
    ['class' => 'form-control default-select ' . ($errors->has('category_id') ? ' is-invalid ' : '')],
) !!}
                {{-- [\App\Models\Category::all('name')->pluck('name', 'id')->toArray()] --}}
                @if ($errors->has('category_id'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('category_id') }}</small>

                    </span>
                @endif
            </div>

            <!-- features Field -->
            <div class="form-group col-sm-12 col-lg-12 mb-3">
                {!! Form::label('features', __('services.fields.features')) !!}
                {!! Form::textarea('features', null, [
    'class' => 'form-control' . ($errors->has('features') ? ' is-invalid' : ''),
]) !!}
                @if ($errors->has('features'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('features') }}</small>
                    </span>
                @endif
            </div>

            <!-- meta_keywords Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('meta_keywords', __('services.fields.meta_keywords')) !!}
                {!! Form::text('meta_keywords', null, [
    'class' => 'form-control' . ($errors->has('meta_keywords') ? ' is-invalid' : ''),
]) !!}
                @if ($errors->has('meta_keywords'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('meta_keywords') }}</small>
                    </span>
                @endif
            </div>


            <!-- meta_description Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('meta_description', __('services.fields.meta_description')) !!}
                {!! Form::text('meta_description', null, [
    'class' => 'form-control' . ($errors->has('meta_description') ? ' is-invalid' : ''),
]) !!}
                @if ($errors->has('meta_description'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('meta_description') }}</small>
                    </span>
                @endif
            </div>


            @if (Route::currentRouteName() == 'services.create')
                        <!-- Tags Field -->
                        <div class="form-group col-sm-12 col-lg-12 mb-3">
                            {!! Form::label('tags', __('services.fields.tags') . ':') !!}
                            {!! Form::text('tags', null, [
                    'id' => 'tags',
                    'class' => 'form-control' . ($errors->has('tags') ? ' is-invalid ' : ''),
                ]) !!}

                            @if ($errors->has('tags'))
                                <span class="invalid-feedback">
                                    <small class="text-danger">{{ $errors->first('tags') }}</small>
                                </span>
                            @endif
                        </div>
            @endif

            <!-- image Field -->
            <div class="form-group col-sm-6 col-lg-6">
                <h2 class="">{{ trans('lang.choose_image') }}</h2>
                <div class="input-group">
                    <span class="input-group-btn">
                        <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary text-white lfm">
                            <i class="fa fa-image"></i> {{ trans('lang.choose') }}
                        </a>
                    </span>
                    {!! Form::text('image', null, [
    'hidden' => 'hidden',
    'id' => 'thumbnail',
    'class' => 'form-control' . ($errors->has('image') ? ' is-invalid' : ''),
]) !!}
                </div>
                <div id="holder" style="margin-top:15px;max-height:100px;"></div>
            </div>


            <!-- gallery Field -->
            <div class="form-group col-sm-6 col-lg-6">
                <h2 class="">{{ trans('services.fields.gallery') }}</h2>
                <div class="input-group">
                    <span class="input-group-btn">
                        <a id="lfm-gallery" data-input="thumbnail-gallery" data-preview="holder2"
                            class="btn btn-primary text-white lfm">
                            <i class="fa fa-image"></i> {{ trans('lang.choose') }}
                        </a>
                    </span>
                    {!! Form::text('gallery', null, [
    'hidden' => 'hidden',
    'id' => 'thumbnail-gallery',
    'class' => 'form-control' . ($errors->has('gallery') ? ' is-invalid' : ''),
]) !!}
                </div>
                <div id="holder2" style="margin-top:15px;max-height:100px;"></div>
            </div>
            <!-- Featured Field -->
            <div class="form-group  col-sm-6 col-lg-6 mb-3">
                {!! Form::label('featured', __('services.fields.featured')) !!}
                <div class="custom-control custom-switch custom-control-inline">
                    {!! Form::hidden('isFeatured', 0) !!}
                    {!! Form::checkbox('isFeatured', 1, null, ['id' => 'customSwitch1', 'class' => 'custom-control-input']) !!}
                    <label class="custom-control-label" for="customSwitch1"></label>
                </div>
                @if ($errors->has('featured'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('featured') }}</small>
                    </span>
                @endif


            </div>
            <!-- status Field -->
            <div class="form-group  col-sm-6 col-lg-6 mb-3">
                {!! Form::label('status', __('services.fields.status')) !!}
                <div class="custom-control custom-switch custom-control-inline">
                    {!! Form::hidden('status', 0) !!}
                    {!! Form::checkbox('status', 1, null, ['id' => 'customSwitch2', 'class' => 'custom-control-input']) !!}
                    <label class="custom-control-label" for="customSwitch2"></label>
                </div>
                @if ($errors->has('status'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('status') }}</small>

                    </span>
                @endif
            </div>

            <!-- FAQ Repeater -->
            <div class="faq-repeater col-sm-12 col-lg-12 mb-3">
                <h2>{{ __('services.fields.faq')}}:</h2>
                <div data-repeater-list="faq">
                    <div data-repeater-item>
                        <div class="row d-flex align-items-end">
                            <div class="col-md-5 col-12">
                                <div class="mb-1">
                                    <label class="form-label" for="faq_question">{{trans('services.fields.faq_question')}}</label>
                                    <input type="text" class="form-control" id="faq_question" name="question" placeholder="" />
                                </div>
                            </div>
                            <div class="col-md-5 col-12">
                                <div class="mb-1">
                                    <label class="form-label" for="faq_answer">{{trans('services.fields.faq_answer')}}</label>
                                    <textarea class="form-control" id="faq_answer" name="answer" rows="2" placeholder=""></textarea>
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
                        <hr />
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

            <!-- Submit Field -->
            <div class="form-group col-sm-12 col-lg-12">
                <div class="btn-showcase">
                    {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
                    <input class="btn btn-light" type="reset" value="{{ ucfirst(__('lang.reset')) }}">
                    <a href="{{ route('services.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
                </div>
            </div>


        </div>
    </div>
</div>
@push('css')
    <!-- Start inputTags -->
    <link rel="stylesheet" href="{{ asset('assets/css/inputTags.css') }}" />
    <!-- End inputTags -->
@endpush
@push('vendor-scripts')
    <!-- Start repeater -->
    <script src="{{asset('assets/vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>
    <!-- End repeater -->
    <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>


    <script>
        var route_prefix = "/admin/laravel-filemanager";
        $('#lfm').filemanager('image', {
            prefix: route_prefix
        });
        $('#lfm-gallery').filemanager('image', {
            prefix: route_prefix
        });
    </script>


    <!-- Start inputTags -->
    <script src="{{ asset('assets/js/scripts/inputTags.jquery.js') }}"></script>
    <!-- End inputTags -->

    <script>
        // FAQ Repeater (simple - one question, one answer per item)
        var faqRepeater = $('.faq-repeater').repeater({
            show: function () {
                $(this).slideDown();
                if (feather) {
                    feather.replace({
                        width: 14,
                        height: 14
                    });
                }
            },
            hide: function (deleteElement) {
                if (confirm('Are you sure you want to delete this element?')) {
                    $(this).slideUp(deleteElement);
                }
            }
        });

        @if(isset($service->faq))
            faqRepeater.setList({!! json_encode($service->faq) !!});
        @endif
    </script>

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

@endpush