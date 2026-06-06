<div class="row">

    <div class="col-sm-12">
        <div class="row">
            <!-- title Field -->
            <div class="form-group col-sm-6   mb-3">
                {!! Form::label('title', __('charities.fields.title') . '*') !!}
                {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('title'))
                <span class="invalid-feedback">
                    <small class="text-danger">{{ $errors->first('title') }}</small>
                </span>
                @endif
            </div>

            <!-- icon Field -->
            <div class="form-group col-sm-6   mb-3">
                {!! Form::label('icon', __('charities.fields.icon') . '*') !!}
                {!! Form::text('icon', null, ['class' => 'form-control' . ($errors->has('icon') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('icon'))
                <span class="invalid-feedback">
                    <small class="text-danger">{{ $errors->first('icon') }}</small>
                </span>
                @endif
            </div>

             <!-- total_support Field -->
            <div class="form-group col-sm-6   mb-3">
                {!! Form::label('total_support', __('charities.fields.total_support') . '*') !!}
                {!! Form::text('total_support', null, ['class' => 'form-control' . ($errors->has('total_support') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('total_support'))
                <span class="invalid-feedback">
                    <small class="text-danger">{{ $errors->first('total_support') }}</small>
                </span>
                @endif
            </div>

              <!-- extisted_support Field -->
            <div class="form-group col-sm-6   mb-3">
                {!! Form::label('extisted_support', __('charities.fields.extisted_support') . '*') !!}
                {!! Form::text('extisted_support', null, ['class' => 'form-control' . ($errors->has('extisted_support') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('extisted_support'))
                <span class="invalid-feedback">
                    <small class="text-danger">{{ $errors->first('extisted_support') }}</small>
                </span>
                @endif
            </div>

           <!-- all_prices Field -->
            <div class="form-group col-sm-6   mb-3">
                {!! Form::label('all_prices', __('charities.fields.all_prices') . '*') !!}
                {!! Form::text('all_prices', null, ['class' => 'form-control' . ($errors->has('all_prices') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('all_prices'))
                <span class="invalid-feedback">
                    <small class="text-danger">{{ $errors->first('all_prices') }}</small>
                </span>
                @endif
            </div>

            <!-- order Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('order', __('charities.fields.order') . '*') !!}
                {!! Form::number('order', null, ['class' => 'form-control' . ($errors->has('order') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('order'))
                <span class="invalid-feedback">
                    <small class="text-danger">{{ $errors->first('order') }}</small>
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

                <!-- status Field -->
                <div class="form-group ">
                    {!! Form::label('status', __('charities.fields.status')) !!}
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
                    <a href="{{ route('charities.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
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
