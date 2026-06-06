<div class="row">

    <div class="col-sm-12">
        <div class="row">

    <!-- name Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('name', __('pages.fields.name').'*') !!}
        {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name')?' is-invalid':'')  ]) !!}
        @if ($errors->has('name'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('name') }}</small>
         </span>
        @endif
    </div>

    <!-- title Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('breadcrumb_title', __('pages.fields.title').'*') !!}
        {!! Form::text('breadcrumb_title', null, ['class' => 'form-control' . ($errors->has('breadcrumb_title')?' is-invalid':'')  ]) !!}
        @if ($errors->has('breadcrumb_title'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('breadcrumb_title') }}</small>
         </span>
        @endif
    </div>

    <!-- breadcrumb_subtitle Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('breadcrumb_subtitle', __('pages.fields.breadcrumb_subtitle').'*') !!}
        {!! Form::text('breadcrumb_subtitle', null, ['class' => 'form-control' . ($errors->has('breadcrumb_subtitle')?' is-invalid':'')  ]) !!}
        @if ($errors->has('breadcrumb_subtitle'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('breadcrumb_subtitle') }}</small>
         </span>
        @endif
    </div>

    <!-- description Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('description', __('pages.fields.description').'*') !!}
        {!! Form::textarea('description', null, ['class' => 'form-control' . ($errors->has('description')?' is-invalid':'')  ]) !!}
        @if ($errors->has('description'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('description') }}</small>
         </span>
        @endif
    </div>

    <!-- status Field -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('status', __('gallerycategories.fields.status')) !!}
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


    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('pages.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
        </div>
    </div>

</div>
</div>

</div>
@push('css')
@endpush
@push('vendor-scripts')


@endpush
