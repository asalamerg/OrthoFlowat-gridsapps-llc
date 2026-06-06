<div class="row">

    <!-- name -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('name', __('patients.fields.name') . ' *') !!}
        {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name') ? ' is-invalid' : '')]) !!}
        @error('name')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>

    <!-- email -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('email', __('patients.fields.email')) !!}
        {!! Form::email('email', null, ['class' => 'form-control' . ($errors->has('email') ? ' is-invalid' : '')]) !!}
        @error('email')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>

    <!-- phone -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('phone', __('patients.fields.phone')) !!}
        {!! Form::text('phone', null, ['class' => 'form-control' . ($errors->has('phone') ? ' is-invalid' : '')]) !!}
        @error('phone')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>

    <!-- password -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('password', __('patients.fields.password')) !!}
        {!! Form::password('password', ['class' => 'form-control' . ($errors->has('password') ? ' is-invalid' : '')]) !!}
        @error('password')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>

    <!-- gender -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('gender', __('patients.fields.gender')) !!}
        {!! Form::select('gender', ['' => __('lang.select'), 'male' => __('patients.genders.male'), 'female' => __('patients.genders.female')], null, ['class' => 'form-control' . ($errors->has('gender') ? ' is-invalid' : '')]) !!}
        @error('gender')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>

    <!-- birth_date -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('birth_date', __('patients.fields.birth_date')) !!}
        {!! Form::date('birth_date', null, ['class' => 'form-control' . ($errors->has('birth_date') ? ' is-invalid' : '')]) !!}
        @error('birth_date')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>

    <!-- status -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('status', __('patients.fields.status')) !!}
        {!! Form::text('status', null, ['class' => 'form-control' . ($errors->has('status') ? ' is-invalid' : '')]) !!}
        @error('status')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>

    <!-- address -->
    <div class="form-group col-sm-12 mb-3">
        {!! Form::label('address', __('patients.fields.address')) !!}
        {!! Form::textarea('address', null, ['class' => 'form-control' . ($errors->has('address') ? ' is-invalid' : ''), 'rows' => 3]) !!}
        @error('address')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>

    <!-- emergency_contact -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('emergency_contact', __('patients.fields.emergency_contact')) !!}
        {!! Form::text('emergency_contact', null, ['class' => 'form-control' . ($errors->has('emergency_contact') ? ' is-invalid' : '')]) !!}
        @error('emergency_contact')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>

    <!-- source -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('source', __('patients.fields.source')) !!}
        {!! Form::text('source', null, ['class' => 'form-control' . ($errors->has('source') ? ' is-invalid' : '')]) !!}
        @error('source')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>

    <!-- preferred_language -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('preferred_language', __('patients.fields.preferred_language')) !!}
        {!! Form::text('preferred_language', null, ['class' => 'form-control' . ($errors->has('preferred_language') ? ' is-invalid' : '')]) !!}
        @error('preferred_language')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>

    <!-- notes -->
    <div class="form-group col-sm-12 mb-3">
        {!! Form::label('notes', __('patients.fields.notes')) !!}
        {!! Form::textarea('notes', null, ['class' => 'form-control' . ($errors->has('notes') ? ' is-invalid' : ''), 'rows' => 3]) !!}
        @error('notes')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>

    <!-- Submit buttons -->
    <div class="form-group col-sm-12">
        <div class="btn-showcase">
            {!! Form::submit(__('lang.save'), ['class' => 'btn btn-primary']) !!}
            <input type="reset" class="btn btn-light" value="{{ __('lang.reset') }}">
            <a href="{{ route('patients.index') }}" class="btn btn-warning">{{ __('lang.cancel') }}</a>
        </div>
    </div>

</div>