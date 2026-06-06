<div class="row">

    <!-- name -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('name', __('complaints.fields.name') . ' *') !!}
        {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name') ? ' is-invalid' : '')]) !!}
        @error('name') <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span> @enderror
    </div>

    <!-- email -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('email', __('complaints.fields.email') . ' *') !!}
        {!! Form::email('email', null, ['class' => 'form-control' . ($errors->has('email') ? ' is-invalid' : '')]) !!}
        @error('email') <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span> @enderror
    </div>

    <!-- phone -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('phone', __('complaints.fields.phone')) !!}
        {!! Form::text('phone', null, ['class' => 'form-control' . ($errors->has('phone') ? ' is-invalid' : '')]) !!}
        @error('phone') <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span> @enderror
    </div>

    <!-- type -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('type', __('complaints.fields.type') . ' *') !!}
        {!! Form::select('type', [
            'beneficiary' => __('complaints.types.beneficiary'),
            'donor' => __('complaints.types.donor'),
            'visitor' => __('complaints.types.visitor'),
        ], null, ['class' => 'form-control' . ($errors->has('type') ? ' is-invalid' : ''), 'placeholder' => __('lang.select')]) !!}
        @error('type') <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span> @enderror
    </div>

    <!-- subject -->
    <div class="form-group col-sm-12 mb-3">
        {!! Form::label('subject', __('complaints.fields.subject') . ' *') !!}
        {!! Form::text('subject', null, ['class' => 'form-control' . ($errors->has('subject') ? ' is-invalid' : '')]) !!}
        @error('subject') <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span> @enderror
    </div>

    <!-- message -->
    <div class="form-group col-sm-12 mb-3">
        {!! Form::label('message', __('complaints.fields.message') . ' *') !!}
        {!! Form::textarea('message', null, ['class' => 'form-control' . ($errors->has('message') ? ' is-invalid' : ''), 'rows' => 4]) !!}
        @error('message') <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span> @enderror
    </div>

    <!-- status (optional: for admin only) -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('status', __('complaints.fields.status')) !!}
        {!! Form::select('status', [
            'open' => __('complaints.statuses.open'),
            'in_progress' => __('complaints.statuses.in_progress'),
            'resolved' => __('complaints.statuses.resolved'),
        ], null, ['class' => 'form-control' . ($errors->has('status') ? ' is-invalid' : '')]) !!}
        @error('status') <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span> @enderror
    </div>

    <!-- Submit buttons -->
    <div class="form-group col-sm-12">
        <div class="btn-showcase">
            {!! Form::submit(__('lang.save'), ['class' => 'btn btn-primary']) !!}
            <input type="reset" class="btn btn-light" value="{{ __('lang.reset') }}">
            <a href="{{ route('complaints.index') }}" class="btn btn-warning">{{ __('lang.cancel') }}</a>
        </div>
    </div>

</div>

@push('css')
@endpush
@push('vendor-scripts')

<script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>


<script>
    var route_prefix = "/admin/laravel-filemanager";
     
    $('#lfm').filemanager('image', {prefix: route_prefix});
</script>



@endpush
