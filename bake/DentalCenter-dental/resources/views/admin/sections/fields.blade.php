
@if(Str::startsWith($type,'content_management_'))
    @include('admin.sections.forms.content_management')
@else
    @include('admin.sections.forms.'.$type)
@endif


@can('update_settings')

    <div class="row mt-2">
        <!-- status Field -->
        <div class="form-group col-sm-12 mb-3">
            {!! Form::label('section_status', __('sections.section_status')) !!}
            <div class="custom-control custom-switch custom-control-inline">
                {!! Form::hidden("{$type}_section_status", 0) !!}
                {!! Form::checkbox("{$type}_section_status", 1, setting_section("{$type}_section_status"),  ['id'=>"customSwitch2",'class' => 'custom-control-input']) !!}
                <label class="custom-control-label" for="customSwitch2"></label>
            </div>
            @if ($errors->has("{$type}_section_status"))
                <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first("{$type}_section_status") }}</small>

             </span>
            @endif
        </div>

    </div>

    <input name="type_page" value="{{$type}}" hidden>
    <!-- Submit Field -->
    <div class="btn-showcase mt-5">
        {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
        <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
    </div>
@endcan


