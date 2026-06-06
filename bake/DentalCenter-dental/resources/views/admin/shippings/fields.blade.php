<div class="row">
  

    <!-- title Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('title', __('shippings.fields.title').'*') !!}
        {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title')?' is-invalid':'')  ]) !!}
        @if ($errors->has('title'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('title') }}</small>
         </span>
        @endif
    </div>   
     
    <!-- description Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('description', __('shippings.fields.description')) !!}
        {!! Form::text('description', null, ['class' => 'form-control' . ($errors->has('description')?' is-invalid':'')  ]) !!}
        @if ($errors->has('description'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('description') }}</small>
         </span>
        @endif
    </div> 
     
    <!-- charge Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('charge', __('shippings.fields.charge')) !!}
        {!! Form::number('charge', null, ['class' => 'form-control' . ($errors->has('charge')?' is-invalid':'')  ]) !!}
        @if ($errors->has('charge'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('charge') }}</small>
         </span>
        @endif
    </div>

 
    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('shippings.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
        </div>
    </div>

</div>
@push('css')
@endpush
@push('vendor-scripts')


@endpush
