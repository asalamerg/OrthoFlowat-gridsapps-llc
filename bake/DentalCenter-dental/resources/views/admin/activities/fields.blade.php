<div class="row">

    <!-- Activity Type -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('activity_type', __('activities.fields.activity_type') . ' *') !!}
        {!! Form::select('activity_type', [
            'call' => __('activities.types.call'),
            'email' => __('activities.types.email'),
            'meeting' => __('activities.types.meeting'),
            'task' => __('activities.types.task'),
        ], null, ['class' => 'form-control' . ($errors->has('activity_type') ? ' is-invalid' : ''), 'placeholder' => __('lang.select')]) !!}
        @error('activity_type')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Subject -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('subject', __('activities.fields.subject') . ' *') !!}
        {!! Form::text('subject', null, ['class' => 'form-control' . ($errors->has('subject') ? ' is-invalid' : '')]) !!}
        @error('subject')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Description -->
    <div class="form-group col-sm-12 mb-3">
        {!! Form::label('description', __('activities.fields.description')) !!}
        {!! Form::textarea('description', null, ['class' => 'form-control' . ($errors->has('description') ? ' is-invalid' : ''), 'rows' => 3]) !!}
        @error('description')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Activity Date -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('activity_date', __('activities.fields.activity_date') . ' *') !!}
        {!! Form::datetimeLocal('activity_date', isset($activity) && $activity->activity_date ? \Carbon\Carbon::parse($activity->activity_date)->format('Y-m-d\TH:i') : null, ['class' => 'form-control' . ($errors->has('activity_date') ? ' is-invalid' : '')]) !!}
        @error('activity_date')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Contact -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('contact_id', __('activities.fields.contact') . ' *') !!}
        {!! Form::select('contact_id',  \App\Models\Contact::pluck('name', 'id'), null, ['class' => 'form-control' . ($errors->has('contact_id') ? ' is-invalid' : ''), 'placeholder' => __('lang.select')]) !!}
        @error('contact_id')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Assigned Employee -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('employee_id', __('activities.fields.employee') . ' *') !!}
        {!! Form::select('employee_id', \App\Models\Employee::pluck('name', 'id'), null, ['class' => 'form-control' . ($errors->has('employee_id') ? ' is-invalid' : ''), 'placeholder' => __('lang.select')]) !!}
        @error('employee_id')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Result -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('result', __('activities.fields.result')) !!}
        {!! Form::text('result', null, ['class' => 'form-control' . ($errors->has('result') ? ' is-invalid' : '')]) !!}
        @error('result')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Status -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('status', __('activities.fields.status') . ' *') !!}
        {!! Form::select('status', [
            'completed' => __('activities.statuses.completed'),
            'pending' => __('activities.statuses.pending'),
            'cancelled' => __('activities.statuses.cancelled'),
        ], null, ['class' => 'form-control' . ($errors->has('status') ? ' is-invalid' : ''), 'placeholder' => __('lang.select')]) !!}
        @error('status')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Submit buttons -->
    <div class="form-group col-sm-12">
        <div class="btn-showcase">
            {!! Form::submit(__('lang.save'), ['class' => 'btn btn-primary']) !!}
            <input type="reset" class="btn btn-light" value="{{ __('lang.reset') }}">
            <a href="{{ route('activities.index') }}" class="btn btn-warning">{{ __('lang.cancel') }}</a>
        </div>
    </div>

</div>

@push('css')
@endpush

@push('vendor-scripts')
<script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
<script>
    var route_prefix = "/admin/laravel-filemanager";
    $('#lfm').filemanager('image', {prefix: route_prefix});
</script>
@endpush
