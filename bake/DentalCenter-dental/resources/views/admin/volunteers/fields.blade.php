<div class="row">

    <!-- name -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('name', __('volunteers.fields.name') . ' *') !!}
        {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name') ? ' is-invalid' : '')]) !!}
        @error('name')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- email -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('email', __('volunteers.fields.email')) !!}
        {!! Form::email('email', null, ['class' => 'form-control' . ($errors->has('email') ? ' is-invalid' : '')]) !!}
        @error('email')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- phone -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('phone', __('volunteers.fields.phone')) !!}
        {!! Form::text('phone', null, ['class' => 'form-control' . ($errors->has('phone') ? ' is-invalid' : '')]) !!}
        @error('phone')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

  <!-- role -->
<div class="form-group col-sm-6 mb-3">
    {!! Form::label('role', __('volunteers.fields.role') . ' *') !!}
    {!! Form::select('role', [
        'visitor' => __('volunteers.roles.visitor'),
        'volunteer' => __('volunteers.roles.volunteer'),
    ], null, ['class' => 'form-control' . ($errors->has('role') ? ' is-invalid' : ''), 'placeholder' => __('lang.select')]) !!}
    @error('role')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
</div>


    <!-- available_days -->
    <div class="form-group col-sm-12 mb-3">
        {!! Form::label('available_days', __('volunteers.fields.available_days')) !!}
        @php
            $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        @endphp
        <div class="row">
            @foreach($days as $day)
                <div class="col-md-2">
                    <div class="form-check">
                        {!! Form::checkbox('available_days[]', $day, in_array($day, old('available_days', $volunteer->available_days ?? [])), ['class' => 'form-check-input', 'id' => 'day_' . $day]) !!}
                        {!! Form::label('day_' . $day, __($day), ['class' => 'form-check-label']) !!}
                    </div>
                </div>
            @endforeach
        </div>
        @error('available_days')<span class="text-danger d-block">{{ $message }}</span>@enderror
    </div>

    <!-- notes -->
    <div class="form-group col-sm-12 mb-3">
        {!! Form::label('notes', __('volunteers.fields.notes')) !!}
        {!! Form::textarea('notes', null, ['class' => 'form-control' . ($errors->has('notes') ? ' is-invalid' : ''), 'rows' => 3]) !!}
        @error('notes')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Submit buttons -->
    <div class="form-group col-sm-12">
        <div class="btn-showcase">
            {!! Form::submit(__('lang.save'), ['class' => 'btn btn-primary']) !!}
            <input type="reset" class="btn btn-light" value="{{ __('lang.reset') }}">
            <a href="{{ route('volunteers.index') }}" class="btn btn-warning">{{ __('lang.cancel') }}</a>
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
