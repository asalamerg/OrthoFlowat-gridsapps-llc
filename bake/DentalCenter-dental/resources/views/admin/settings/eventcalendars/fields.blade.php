<div class="row">
  

    <!-- title Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('title', __('eventcalendars.fields.title').'*') !!}
        {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title')?' is-invalid':'')  ]) !!}
        @if ($errors->has('title'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('title') }}</small>
         </span>
        @endif
    </div>
    <!-- start_date Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('start_date', __('eventcalendars.fields.start_date').'*') !!}
        {!! Form::date('start_date', null, ['class' => 'form-control' . ($errors->has('start_date')?' is-invalid':'')  ]) !!}
        @if ($errors->has('start_date'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('start_date') }}</small>
         </span>
        @endif
    </div>

    <!-- end_date Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('end_date', __('eventcalendars.fields.end_date').'*') !!}
        {!! Form::date('end_date', null, ['class' => 'form-control' . ($errors->has('end_date')?' is-invalid':'')  ]) !!}
        @if ($errors->has('end_date'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('end_date') }}</small>
         </span>
        @endif
    </div>

     
     
    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('eventcalendars.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
        </div>
    </div>

</div>
@push('css')
@endpush
@push('vendor-scripts')


@endpush
