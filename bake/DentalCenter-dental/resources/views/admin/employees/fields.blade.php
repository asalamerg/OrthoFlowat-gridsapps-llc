<div class="row">

    <!-- name -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('name', __('employees.fields.name') . ' *') !!}
        {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name') ? ' is-invalid' : '')]) !!}
        @error('name')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>

    <!-- email -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('email', __('employees.fields.email') . ' *') !!}
        {!! Form::email('email', null, ['class' => 'form-control' . ($errors->has('email') ? ' is-invalid' : '')]) !!}
        @error('email')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>

    <!-- password -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('password', __('employees.fields.password') . ' *') !!}
        {!! Form::password('password', ['class' => 'form-control' . ($errors->has('password') ? ' is-invalid' : '')]) !!}
        @error('password')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>


    <!-- phone -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('phone', __('employees.fields.phone')) !!}
        {!! Form::text('phone', null, ['class' => 'form-control' . ($errors->has('phone') ? ' is-invalid' : '')]) !!}
        @error('phone')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>

    <!-- position -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('position', __('employees.fields.position')) !!}
        {!! Form::text('position', null, ['class' => 'form-control' . ($errors->has('position') ? ' is-invalid' : '')]) !!}
        @error('position')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>

    <!-- hire_date -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('hire_date', __('employees.fields.hire_date')) !!}
        {!! Form::date('hire_date', null, [
            'class' => 'form-control' . ($errors->has('hire_date') ? ' is-invalid' : ''),
        ]) !!}
        @error('hire_date')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>





    <!-- Submit buttons -->
    <div class="form-group col-sm-12">
        <div class="btn-showcase">
            {!! Form::submit(__('lang.save'), ['class' => 'btn btn-primary']) !!}
            <input type="reset" class="btn btn-light" value="{{ __('lang.reset') }}">
            <a href="{{ route('employees.index') }}" class="btn btn-warning">{{ __('lang.cancel') }}</a>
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
