<div class="row">

    <div class="col-sm-12">
        <div class="row">
            <!-- name Field -->
            <div class="form-group col-sm-12   mb-3">
                {!! Form::label('name', __('plans.fields.name').'*') !!}
                {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name')?' is-invalid':'')  ]) !!}
                @if ($errors->has('name'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('name') }}</small>
             </span>
                @endif
            </div>

            <!-- short_description Field -->
            <div class="form-group col-sm-12   mb-3">
                {!! Form::label('description', __('plans.fields.description')) !!}
                {!! Form::text('short_description', isset($plan)?$plan->description:null, ['class' => 'form-control' . ($errors->has('short_description')?' is-invalid':'')  ]) !!}
                @if ($errors->has('short_description'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('short_description') }}</small>
             </span>
                @endif
            </div>


            <!-- price Field -->
            <div class="form-group col-sm-12 col-lg-4">
                {!! Form::label('price', __('plans.fields.price').':') !!}
                {!! Form::number('price', null, ['class' => 'form-control'. ($errors->has('price')?' is-invalid ':''),'min' => 0]) !!}

                @if ($errors->has('price'))
                    <span class="invalid-feedback">
                <strong>{{ $errors->first('price') }}</strong>
             </span>
                @endif
            </div>

            <!-- Invoice Period Field -->
            <div class="form-group col-sm-12 col-lg-4">
                {!! Form::label('invoice_period', __('plans.fields.invoice_period').':') !!}
                {!! Form::number('invoice_period', null, ['class' => 'form-control'. ($errors->has('invoice_period')?' is-invalid ':''),'min' => 0]) !!}

                @if ($errors->has('invoice_period'))
                    <span class="invalid-feedback">
                <strong>{{ $errors->first('invoice_period') }}</strong>
             </span>
                @endif
            </div>


            <!-- Invoice Interval Field -->
            <div class="form-group col-sm-6 col-lg-4">
                {!! Form::label('invoice_interval', __('plans.fields.invoice_interval').':') !!}
                {!! Form::select('invoice_interval', ['hour' => 'hour', 'day' => 'day', 'week' => 'week', 'month' => 'month'], null, ['class' => 'form-control'. ($errors->has('invoice_interval')?' is-invalid ':'')]) !!}

                @if ($errors->has('invoice_interval'))
                    <span class="invalid-feedback">
                <strong>{{ $errors->first('invoice_interval') }}</strong>
             </span>
                @endif
            </div>


            <!-- Sort Order Field -->
            <div class="form-group col-sm-12 col-lg-6">
                {!! Form::label('sort_order', __('plans.fields.sort_order').':') !!}
                {!! Form::number('sort_order', null, ['class' => 'form-control'. ($errors->has('sort_order')?' is-invalid ':'') ,'min'=>0]) !!}

                @if ($errors->has('sort_order'))
                    <span class="invalid-feedback">
                <strong>{{ $errors->first('sort_order') }}</strong>
             </span>
                @endif
            </div>


            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('is_active', __('plans.fields.is_active')) !!}
                <div class="custom-control custom-switch custom-control-inline">
                    {!! Form::hidden('is_active', 0) !!}
                    {!! Form::checkbox('is_active', 1, null,  ['id'=>"customSwitch2",'class' => 'custom-control-input']) !!}
                    <label class="custom-control-label" for="customSwitch2"></label>
                </div>
                @if ($errors->has('is_active'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('is_active') }}</small>

                     </span>
                @endif
            </div>


            <!-- Submit Field -->
            <div class="form-group col-sm-12 col-lg-12">
                <div class="btn-showcase">
                    {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
                    <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
                    <a href="{{ route('plans.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
                </div>
            </div>

        </div>
    </div>


</div>
@push('css')

@endpush
@push('vendor-scripts')







@endpush
