<div class="row">

    <!-- name Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('name', __('contacts.fields.name')) !!}
        {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name')?' is-invalid':'')  ]) !!}
        @if ($errors->has('name'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('name') }}</small>
         </span>
        @endif
    </div>

    <!-- form_title Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('form_title', __('contacts.fields.form_title')) !!}
        {!! Form::text('form_title', null, ['class' => 'form-control' . ($errors->has('form_title')?' is-invalid':'')  ]) !!}
        @if ($errors->has('form_title'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('form_title') }}</small>
         </span>
        @endif
    </div>
    <!-- form_subtitle Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('form_subtitle', __('contacts.fields.form_subtitle')) !!}
        {!! Form::text('form_subtitle', null, ['class' => 'form-control' . ($errors->has('form_subtitle')?' is-invalid':'')  ]) !!}
        @if ($errors->has('form_subtitle'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('form_subtitle') }}</small>
         </span>
        @endif
    </div>

    <!-- address Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('address', __('contacts.fields.address')) !!}
        {!! Form::text('address', null, ['class' => 'form-control' . ($errors->has('address')?' is-invalid':'')  ]) !!}
        @if ($errors->has('address'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('address') }}</small>
         </span>
        @endif
    </div>

    <!-- email Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('email', __('contacts.fields.email')) !!}
        {!! Form::email('email', null, ['class' => 'form-control' . ($errors->has('email')?' is-invalid':'')  ]) !!}
        @if ($errors->has('email'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('email') }}</small>
         </span>
        @endif
    </div>

    <!-- phone Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('phone_number', __('contacts.fields.phone_number')) !!}
        {!! Form::text('phone_number', null, ['class' => 'form-control' . ($errors->has('phone_number')?' is-invalid':'')  ]) !!}
        @if ($errors->has('phone_number'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('phone_number') }}</small>
         </span>
        @endif
    </div>


    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('contacts.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
        </div>
    </div>

</div>
@push('css')
@endpush
@push('vendor-scripts')


@endpush
