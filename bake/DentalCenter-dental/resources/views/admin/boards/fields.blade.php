<div class="row">

    <!-- Title -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('name', __('boards.fields.name') . ' *') !!}
        {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name') ? ' is-invalid' : '')]) !!}
        @error('name')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Project -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('project_id', __('boards.fields.project') . ' *') !!}
        {!! Form::select('project_id', \App\Models\Project::pluck('name', 'id'), null, ['class' => 'form-control' . ($errors->has('project_id') ? ' is-invalid' : ''), 'placeholder' => __('lang.select')]) !!}
        @error('project_id')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Description -->
    <div class="form-group col-sm-12 mb-3">
        {!! Form::label('description', __('boards.fields.description')) !!}
        {!! Form::textarea('description', null, ['class' => 'form-control' . ($errors->has('description') ? ' is-invalid' : ''), 'rows' => 3]) !!}
        @error('description')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('boards.index',['project_id' => \request('project_id')]) }}" class="btn btn-warning">@lang('lang.cancel')</a>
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
