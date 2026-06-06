<div class="row">
  

    <!-- name Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('name', __('usefullinks.fields.name').'*') !!}
        {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name')?' is-invalid':'')  ]) !!}
        @if ($errors->has('name'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('name') }}</small>
            </span>
        @endif
    </div>
    <!-- url Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('url', __('usefullinks.fields.url').'*') !!}
        {!! Form::text('url', null, ['class' => 'form-control' . ($errors->has('url')?' is-invalid':'')  ]) !!}
        @if ($errors->has('url'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('url') }}</small>
            </span>
        @endif
    </div>
 
     
    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('usefullinks.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
        </div>
    </div>

</div>
@push('css')
@endpush
@push('vendor-scripts')


@endpush
