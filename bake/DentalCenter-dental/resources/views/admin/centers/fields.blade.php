<div class="row">
    <!-- name -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('name', __('centers.fields.name') . ' *') !!}
        {!! Form::text('name', null, ['class' => 'form-control'.($errors->has('name') ? ' is-invalid' : '')]) !!}
        @error('name') <span class="invalid-feedback"><small>{{ $message }}</small></span> @enderror
    </div>

    <!-- legal_form -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('legal_form', __('centers.fields.legal_form') . ' *') !!}
        {!! Form::select('legal_form', ['company'=>'شركة','ngo'=>'جمعية','center'=>'مركز'], null, ['class' => 'form-control'.($errors->has('legal_form') ? ' is-invalid' : '')]) !!}
        @error('legal_form') <span class="invalid-feedback"><small>{{ $message }}</small></span> @enderror
    </div>

    <!-- registration_no -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('registration_no', __('centers.fields.registration_no')) !!}
        {!! Form::text('registration_no', null, ['class' => 'form-control']) !!}
    </div>

    <!-- tax_no -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('tax_no', __('centers.fields.tax_no')) !!}
        {!! Form::text('tax_no', null, ['class' => 'form-control']) !!}
    </div>

    <!-- address -->
    <div class="form-group col-sm-12 mb-3">
        {!! Form::label('address', __('centers.fields.address')) !!}
        {!! Form::textarea('address', null, ['class' => 'form-control','rows'=>2]) !!}
    </div>

    <!-- employees_count -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('employees_count', __('centers.fields.employees_count')) !!}
        {!! Form::number('employees_count', null, ['class' => 'form-control']) !!}
    </div>

    <!-- status -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('status', __('centers.fields.status')) !!}
        {!! Form::select('status', ['pending'=>'Pending','verified'=>'Verified','rejected'=>'Rejected'], null, ['class' => 'form-control']) !!}
    </div>

    <!-- Submit -->
    <div class="form-group col-sm-12">
        <div class="btn-showcase">
            {!! Form::submit(__('lang.save'), ['class' => 'btn btn-primary']) !!}
            <input type="reset" class="btn btn-light" value="{{ __('lang.reset') }}">
            <a href="{{ route('centers.index') }}" class="btn btn-warning">{{ __('lang.cancel') }}</a>
        </div>
    </div>
</div>
