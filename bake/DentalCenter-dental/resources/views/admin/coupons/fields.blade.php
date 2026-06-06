<div class="row">



    <div class="col-sm-12">
        <div class="row">
            <!-- name Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('name', __('coupons.fields.name') . '*') !!}
                {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('name'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('name') }}</small>
                    </span>
                @endif
            </div>

            <!-- value Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('value', __('coupons.fields.value')) !!}
                {!! Form::text('value', null, ['class' => 'form-control' . ($errors->has('value') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('value'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('value') }}</small>
                    </span>
                @endif
            </div>

            <!-- type Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('type', __('coupons.fields.type')) !!}
                {!! Form::select(
                    'type',
                    ['' => 'select', 'percentage' => trans('coupons.fields.percentage'), 'fixed' => trans('coupons.fields.fixed')],
                    null,
                    ['class' => 'form-control default-select ' . ($errors->has('type') ? ' is-invalid ' : '')],
                ) !!}

                @if ($errors->has('type'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('type') }}</small>

                    </span>
                @endif
            </div>


            <!-- start_date Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('start_date', __('coupons.fields.start_date')) !!}
                {!! Form::date('start_date', null, [
                    'class' => 'form-control' . ($errors->has('start_date') ? ' is-invalid' : ''),
                ]) !!}
                @if ($errors->has('start_date'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('start_date') }}</small>
                    </span>
                @endif
            </div>

            <!-- end_date Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('end_date', __('coupons.fields.end_date')) !!}
                {!! Form::date('end_date', null, ['class' => 'form-control' . ($errors->has('end_date') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('end_date'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('end_date') }}</small>
                    </span>
                @endif
            </div>

            <!-- discount Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('discount', __('coupons.fields.discount')) !!}
                {!! Form::number('discount', null, [
                    'class' => 'form-control' . ($errors->has('discount') ? ' is-invalid' : ''),
                ]) !!}
                @if ($errors->has('discount'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('discount') }}</small>
                    </span>
                @endif
            </div>
            <!-- status Field -->
            <div class="form-group col-sm-6 mb-3">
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

            <!-- Submit Field -->
            <div class="form-group col-sm-12 col-lg-12">
                <div class="btn-showcase">
                    {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
                    <input class="btn btn-light" type="reset" value="{{ ucfirst(__('lang.reset')) }}">
                    <a href="{{ route('coupons.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
                </div>
            </div>

        </div>
    </div>
</div>
@push('css')
@endpush
@push('vendor-scripts')
@endpush
