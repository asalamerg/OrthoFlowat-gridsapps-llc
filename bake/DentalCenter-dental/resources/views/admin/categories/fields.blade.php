<div class="row">

    <div class="col-sm-12">
        <div class="row">
            <!-- name Field -->
            <div class="form-group col-sm-6   mb-3">
                {!! Form::label('name', __('categories.fields.name') . '*') !!}
                {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('name'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('name') }}</small>
                    </span>
                @endif
            </div>
            <!-- order Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('order', __('categories.fields.order') . '*') !!}
                {!! Form::number('order', null, ['class' => 'form-control' . ($errors->has('order') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('order'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('order') }}</small>
                    </span>
                @endif
            </div>


            <!-- meta_keywords Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('meta_keywords', __('categories.fields.meta_keywords')) !!}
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
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('meta_description', __('categories.fields.meta_description')) !!}
                {!! Form::text('meta_description', null, [
                    'class' => 'form-control' . ($errors->has('meta_description') ? ' is-invalid' : ''),
                ]) !!}
                @if ($errors->has('meta_description'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('meta_description') }}</small>
                    </span>
                @endif
            </div>

            <!-- image Field -->
            <div class="form-group col-sm-6">
                <h2 class="">{{ trans('lang.choose_image') }}</h2>
                <div class="input-group">
                    <span class="input-group-btn">
                        <a id="lfm" data-input="thumbnail" data-preview="holder"
                            class="btn btn-primary text-white lfm">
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
            <div class="col-sm-6 mb-3">
                <!-- Featured Field -->
                <div class="form-group ">
                    {!! Form::label('featured', __('categories.fields.featured')) !!}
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
                <div class="form-group ">
                    {!! Form::label('status', __('categories.fields.status')) !!}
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
            </div>
            <!-- Submit Field -->
            <div class="form-group col-sm-12 col-lg-12">
                <div class="btn-showcase">
                    {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
                    <input class="btn btn-light" type="reset" value="{{ ucfirst(__('lang.reset')) }}">
                    <a href="{{ route('categories.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
                </div>
            </div>

        </div>
    </div>


</div>
@push('css')
@endpush
@push('vendor-scripts')
    <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>


    <script>
        var route_prefix = "/admin/laravel-filemanager";
        $('#lfm').filemanager('image', {
            prefix: route_prefix
        });
    </script>
@endpush
