<div class="row">


<div class="col-sm-8 custom-card">
 <div class="row">
    <!-- name Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('name', __('roles.fields.name')) !!}
        {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name')?' is-invalid':'')  ]) !!}
        @if ($errors->has('name'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('name') }}</small>
         </span>
        @endif
    </div>

    <!-- display_name Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('display_name', __('roles.fields.display_name')) !!}
        {!! Form::text('display_name', null, ['class' => 'form-control' . ($errors->has('display_name')?' is-invalid':'')  ]) !!}
        @if ($errors->has('display_name'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('display_name') }}</small>
            </span>
        @endif
    </div>

    <!-- permissions Field -->

    <div class="form-group col-sm-6 col-lg-6 mb-3">
        <h3> {{trans('roles.fields.permissions')}}</h3>
        {!! Form::checkbox('permissions[]', null,  ['class' => '' . ($errors->has('permissions')?' is-invalid':'') ]) !!}
        {!! Form::label('permissions', __('roles.fields.categories')) !!}



        @if ($errors->has('permissions'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('permissions') }}</small>
         </span>
        @endif
    </div>




    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('roles.index') }}" class="btn btn-secondary">@lang('lang.cancel')</a>
        </div>
    </div>

</div>
</div>
<div class="col-sm-4 custom-card ">

    <!-- status Field -->
    <div class="form-group col-sm-12 mb-3">
        {!! Form::label('status', __('permissions.fields.status')) !!}
        <div class="custom-control custom-switch custom-control-inline">
            {!! Form::hidden('status', 0) !!}
            {!! Form::checkbox('status', 1, null,  ['id'=>"customSwitch2",'class' => 'custom-control-input']) !!}
            <label class="custom-control-label" for="customSwitch2"></label>
        </div>
        @if ($errors->has('status'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('status') }}</small>

             </span>
        @endif
    </div>

  </div>
</div>
@push('css')
@endpush
@push('vendor-scripts')


@endpush
