<div class="row">
<!-- application_name Field -->
<div class="form-group col-sm-12 col-lg-4 mb-3">
    {!! Form::label('application_name', __('settings.Application Name').':') !!}
    {!! Form::text('application_name', setting('application_name'), ['class' => 'form-control  '. ($errors->has('application_name')?' is-invalid ':'')]) !!}

    @if ($errors->has('application_name'))
        <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('application_name') }}</small>

        </span>
    @endif
</div>
<div class="form-group col-sm-12 col-lg-4 mb-3">
    {!! Form::label('description', __('settings.description').':') !!}
    {!! Form::text('description', setting('description'), ['class' => 'form-control  '. ($errors->has('description')?' is-invalid ':'')]) !!}

    @if ($errors->has('description'))
        <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('description') }}</small>

        </span>
    @endif
</div>
<div class="form-group col-sm-12 col-lg-4 mb-3">
    {!! Form::label('phone', __('settings.phone').':') !!}
    {!! Form::text('phone', setting('phone'), ['class' => 'form-control  '. ($errors->has('phone')?' is-invalid ':'')]) !!}

    @if ($errors->has('phone'))
        <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('phone') }}</small>

        </span>
    @endif
</div>



</div>
