<div class="row">

    <div class="col-sm-12">
        <div class="row">
            <!-- title Field -->
            <div class="form-group col-sm-6   mb-3">
                {!! Form::label('title', __('branches.fields.title') . '*') !!}
                {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('title'))
                <span class="invalid-feedback">
                    <small class="text-danger">{{ $errors->first('title') }}</small>
                </span>
                @endif
            </div>

            <!-- manager Field -->
            <div class="form-group col-sm-6   mb-3">
                {!! Form::label('manager', __('branches.fields.manager') . '*') !!}
                {!! Form::text('manager', null, ['class' => 'form-control' . ($errors->has('manager') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('manager'))
                <span class="invalid-feedback">
                    <small class="text-danger">{{ $errors->first('manager') }}</small>
                </span>
                @endif
            </div>

             <!-- address Field -->
            <div class="form-group col-sm-6   mb-3">
                {!! Form::label('address', __('branches.fields.address') . '*') !!}
                {!! Form::text('address', null, ['class' => 'form-control' . ($errors->has('address') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('address'))
                <span class="invalid-feedback">
                    <small class="text-danger">{{ $errors->first('address') }}</small>
                </span>
                @endif
            </div>

              <!-- phone Field -->
            <div class="form-group col-sm-6   mb-3">
                {!! Form::label('phone', __('branches.fields.phone') . '*') !!}
                {!! Form::text('phone', null, ['class' => 'form-control' . ($errors->has('phone') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('phone'))
                <span class="invalid-feedback">
                    <small class="text-danger">{{ $errors->first('phone') }}</small>
                </span>
                @endif
            </div>


            <!-- order Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('order', __('branches.fields.order') . '*') !!}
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
                    {!! Form::label('status', __('branches.fields.status')) !!}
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
                    <a href="{{ route('branches.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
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
