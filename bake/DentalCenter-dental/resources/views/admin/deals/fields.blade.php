<div class="row">

    <!-- Title -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('title', __('deals.fields.title') . ' *') !!}
        {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title') ? ' is-invalid' : '')]) !!}
        @error('title')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Contact -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('contact_id', __('deals.fields.contact') . ' *') !!}
        {!! Form::select('contact_id',  \App\Models\Contact::pluck('name', 'id'), null, ['class' => 'form-control' . ($errors->has('contact_id') ? ' is-invalid' : ''), 'placeholder' => __('lang.select')]) !!}
        @error('contact_id')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Value -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('value', __('deals.fields.value') . ' *') !!}
        {!! Form::number('value', null, ['step' => '0.01', 'class' => 'form-control' . ($errors->has('value') ? ' is-invalid' : '')]) !!}
        @error('value')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Stage -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('stage', __('deals.fields.stage') . ' *') !!}
        {!! Form::select('stage', [
            'lead' => __('deals.stages.lead'),
            'qualified' => __('deals.stages.qualified'),
            'proposal' => __('deals.stages.proposal'),
            'won' => __('deals.stages.won'),
            'lost' => __('deals.stages.lost'),
        ], null, ['class' => 'form-control' . ($errors->has('stage') ? ' is-invalid' : ''), 'placeholder' => __('lang.select')]) !!}
        @error('stage')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Expected Close Date -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('expected_close', __('deals.fields.expected_close')) !!}
        {!! Form::date('expected_close', null, ['class' => 'form-control' . ($errors->has('expected_close') ? ' is-invalid' : '')]) !!}
        @error('expected_close')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Assigned Employee -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('assigned_to', __('deals.fields.assigned_to') . ' *') !!}
        {!! Form::select('assigned_to', \App\Models\Employee::pluck('name', 'id'), null, ['class' => 'form-control' . ($errors->has('assigned_to') ? ' is-invalid' : ''), 'placeholder' => __('lang.select')]) !!}
        @error('assigned_to')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Notes -->
    <div class="form-group col-sm-12 mb-3">
        {!! Form::label('notes', __('deals.fields.notes')) !!}
        {!! Form::textarea('notes', null, ['class' => 'form-control' . ($errors->has('notes') ? ' is-invalid' : ''), 'rows' => 3]) !!}
        @error('notes')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Submit buttons -->
    <div class="form-group col-sm-12">
        <div class="btn-showcase">
            {!! Form::submit(__('lang.save'), ['class' => 'btn btn-primary']) !!}
            <input type="reset" class="btn btn-light" value="{{ __('lang.reset') }}">
            <a href="{{ route('deals.index') }}" class="btn btn-warning">{{ __('lang.cancel') }}</a>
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
