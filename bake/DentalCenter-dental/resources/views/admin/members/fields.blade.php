<div class="row">
  

    <!-- name Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('name', __('members.fields.name').'*') !!}
        {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name')?' is-invalid':'')  ]) !!}
        @if ($errors->has('name'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('name') }}</small>
         </span>
        @endif
    </div>
    <!-- email Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('email', __('members.fields.email').'*') !!}
        {!! Form::email('email', null, ['class' => 'form-control' . ($errors->has('email')?' is-invalid':'')  ]) !!}
        @if ($errors->has('email'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('email') }}</small>
         </span>
        @endif
    </div>

    <!-- password Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('password', __('members.fields.password').'*') !!}
        {!! Form::text('password', null, ['class' => 'form-control' . ($errors->has('password')?' is-invalid':'')  ]) !!}
        @if ($errors->has('password'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('password') }}</small>
         </span>
        @endif
    </div>
 
    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('members.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
        </div>
    </div>

</div>
@push('css')
@endpush
@push('vendor-scripts')


@endpush
