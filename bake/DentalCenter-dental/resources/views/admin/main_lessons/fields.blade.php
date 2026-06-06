<div class="row">

    <div class="col-sm-12">
        <div class="row">
            <!-- title Field -->
            <div class="form-group col-sm-6   mb-3">
                {!! Form::label('title', __('main_lessons.fields.title').'*') !!}
                {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title')?' is-invalid':'')  ]) !!}
                @if ($errors->has('title'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('title') }}</small>
             </span>
                @endif
            </div>

            <!-- publish_date Field -->
            <div class="form-group col-sm-6   mb-3">
                {!! Form::label('publish_date', __('main_lessons.fields.publish_date').'*') !!}
                {!! Form::date('publish_date', null, ['class' => 'form-control' . ($errors->has('publish_date')?' is-invalid':'')  ]) !!}
                @if ($errors->has('publish_date'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('publish_date') }}</small>
             </span>
                @endif
            </div>

            <!-- short_description Field -->
            <div class="form-group col-sm-12   mb-3">
                {!! Form::label('short_description', __('main_lessons.fields.short_description')) !!}
                {!! Form::text('short_description', null, ['class' => 'form-control' . ($errors->has('short_description')?' is-invalid':'')  ]) !!}
                @if ($errors->has('short_description'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('short_description') }}</small>
             </span>
                @endif
            </div>

            <!-- description Field -->
            <div class="form-group col-sm-12   mb-3">
                {!! Form::label('description', __('main_lessons.fields.description').'*') !!}
                {!! Form::textarea('description', null, ['class' => 'form-control' . ($errors->has('description')?' is-invalid':'')  ]) !!}
                @if ($errors->has('description'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('description') }}</small>
             </span>
                @endif
            </div>

            <!-- order Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('order', __('main_lessons.fields.order').'*') !!}
                {!! Form::number('order', null, ['class' => 'form-control' . ($errors->has('order')?' is-invalid':'')  ]) !!}
                @if ($errors->has('order'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('order') }}</small>
             </span>
                @endif
            </div>


            <!-- meta_keywords Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('meta_keywords', __('main_lessons.fields.meta_keywords')) !!}
                {!! Form::text('meta_keywords', null, ['class' => 'form-control' . ($errors->has('meta_keywords')?' is-invalid':'')  ]) !!}
                @if ($errors->has('meta_keywords'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('meta_keywords') }}</small>
             </span>
                @endif
            </div>


            <!-- meta_description Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('meta_description', __('main_lessons.fields.meta_description')) !!}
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
                {!! Form::label('status', __('main_lessons.fields.status')) !!}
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
                    <a href="{{ route('main_lessons.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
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


@endpush
