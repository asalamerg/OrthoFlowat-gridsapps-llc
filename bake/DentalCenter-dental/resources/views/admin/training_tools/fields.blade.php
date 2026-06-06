<div class="row">

    <div class="col-sm-12">
        <div class="row">
            <!-- title Field -->
            <div class="form-group col-sm-12   mb-3">
                {!! Form::label('title', __('training_tools.fields.title').'*') !!}
                {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title')?' is-invalid':'')  ]) !!}
                @if ($errors->has('title'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('title') }}</small>
             </span>
                @endif
            </div>

            <!-- short_description Field -->
            <div class="form-group col-sm-12   mb-3">
                {!! Form::label('short_description', __('training_tools.fields.short_description')) !!}
                {!! Form::text('short_description', null, ['class' => 'form-control' . ($errors->has('short_description')?' is-invalid':'')  ]) !!}
                @if ($errors->has('short_description'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('short_description') }}</small>
             </span>
                @endif
            </div>

            <!-- description Field -->
            <div class="form-group col-sm-12   mb-3">
                {!! Form::label('description', __('training_tools.fields.description').'*') !!}
                {!! Form::textarea('description', null, ['class' => 'form-control' . ($errors->has('description')?' is-invalid':'')  ]) !!}
                @if ($errors->has('description'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('description') }}</small>
             </span>
                @endif
            </div>

            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('direction', __('training_tools.fields.direction')) !!}
                {!! Form::select('direction',['ltr'=>'LTR','rtl'=>'RTL'],null, array('onchange'=>'handelType(this.value)','id'=>'direction','class' => 'form-control ','required'=>'')) !!}
                @if ($errors->has('direction'))
                    <span class="invalid-feedback">
                      <small class="text-danger">{{ $errors->first('direction') }}</small>
                    </span>
                @endif
            </div>

            <!-- type Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('type', __('training_tools.fields.type')) !!}
                {!! Form::select(
                    'type[]',
                    \App\Models\TrainingTool::getAllTypes(),
                    null,
                    ['readonly'=>'readonly','id'=>'type','multiple'=>'multiple','class' => 'form-control default-select ' . ($errors->has('type') ? ' is-invalid ' : '')],
                ) !!}
                <!--  [\App\Models\productCategory::all('name')->pluck('name', 'id')->toArray()], -->
                @if ($errors->has('type'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('type') }}</small>

                    </span>
                @endif
            </div>



            <!-- order Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('order', __('training_tools.fields.order').'*') !!}
                {!! Form::number('order', null, ['class' => 'form-control' . ($errors->has('order')?' is-invalid':'')  ]) !!}
                @if ($errors->has('order'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('order') }}</small>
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
                {!! Form::label('status', __('training_tools.fields.status')) !!}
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
                    <a href="{{ route('training_tools.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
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

    <script>
        handelType('{{isset($training_tool)?$training_tool->direction:'ltr'}}');


        function handelType(type){
            if (type == "ltr") {
                $("#type").empty().append(
                    '<option value = "scroll_up" selected>Scroll UP</option>' +
                    '<option value = "scroll_left" selected>Scroll Left</option>' +
                    '<option value = "word_by_word" selected>Word By Word</option>');


            } else {
                $("#type").empty().append(
                    '<option value = "scroll_up" selected>Scroll UP</option>' +
                    '<option value = "scroll_right" selected>Scroll Right</option>' +
                    '<option value = "word_by_word" selected>Word By Word</option>');


            }
        }
    </script>



@endpush
