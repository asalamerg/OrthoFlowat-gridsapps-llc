<div class="row">

    <!-- name -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('name', __('beneficiaries.fields.name') . ' *') !!}
        {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name') ? ' is-invalid' : '')]) !!}
        @error('name')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>

    <!-- email -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('email', __('beneficiaries.fields.email') . ' *') !!}
        {!! Form::email('email', null, ['class' => 'form-control' . ($errors->has('email') ? ' is-invalid' : '')]) !!}
        @error('email')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>

    <!-- password -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('password', __('beneficiaries.fields.password') . ' *') !!}
        {!! Form::password('password', ['class' => 'form-control' . ($errors->has('password') ? ' is-invalid' : '')]) !!}
        @error('password')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>


    <!-- phone -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('phone', __('beneficiaries.fields.phone')) !!}
        {!! Form::text('phone', null, ['class' => 'form-control' . ($errors->has('phone') ? ' is-invalid' : '')]) !!}
        @error('phone')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>

    <!-- status -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('status', __('beneficiaries.fields.status')) !!}
        {!! Form::text('status', null, ['class' => 'form-control' . ($errors->has('status') ? ' is-invalid' : '')]) !!}
        @error('status')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>





    <!-- Submit buttons -->
    <div class="form-group col-sm-12">
        <div class="btn-showcase">
            {!! Form::submit(__('lang.save'), ['class' => 'btn btn-primary']) !!}
            <input type="reset" class="btn btn-light" value="{{ __('lang.reset') }}">
            <a href="{{ route('beneficiaries.index') }}" class="btn btn-warning">{{ __('lang.cancel') }}</a>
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
