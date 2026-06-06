
<div class="row">

    <!-- Title -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('title', __('cards.fields.title') . ' *') !!}
        {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title') ? ' is-invalid' : '')]) !!}
        @error('title')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- List Column -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('list_column_id', __('cards.fields.list_column') . ' *') !!}
        {!! Form::select('list_column_id', \App\Models\ListColumn::pluck('title', 'id'), null, ['class' => 'form-control' . ($errors->has('list_column_id') ? ' is-invalid' : ''), 'placeholder' => __('lang.select')]) !!}
        @error('list_column_id')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Description -->
    <div class="form-group col-sm-12 mb-3">
        {!! Form::label('description', __('cards.fields.description')) !!}
        {!! Form::textarea('description', null, ['class' => 'form-control' . ($errors->has('description') ? ' is-invalid' : ''), 'rows' => 3]) !!}
        @error('description')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Due Date -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('due_date', __('cards.fields.due_date')) !!}
        {!! Form::date('due_date', null, ['class' => 'form-control' . ($errors->has('due_date') ? ' is-invalid' : '')]) !!}
        @error('due_date')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Assigned To -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('assigned_to', __('cards.fields.assigned_to')) !!}
        {!! Form::select('assigned_to', \App\Models\User::pluck('name', 'id'), null, ['class' => 'form-control' . ($errors->has('assigned_to') ? ' is-invalid' : ''), 'placeholder' => __('lang.select')]) !!}
        @error('assigned_to')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Submit buttons -->
    <div class="form-group col-sm-12">
        <div class="btn-showcase">
            {!! Form::submit(__('lang.save'), ['class' => 'btn btn-primary']) !!}
            <input type="reset" class="btn btn-light" value="{{ __('lang.reset') }}">
            <a href="{{ route('cards.index') }}" class="btn btn-warning">{{ __('lang.cancel') }}</a>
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
