<div class="row">
   
    <!-- title Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('title', __('testimonials.fields.title').'*') !!}
        {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title')?' is-invalid':'')  ]) !!}
        @if ($errors->has('title'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('title') }}</small>
         </span>
        @endif
    </div>

    <!-- job Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('job', __('testimonials.fields.job').'*') !!}
        {!! Form::text('job', null, ['class' => 'form-control' . ($errors->has('job')?' is-invalid':'')  ]) !!}
        @if ($errors->has('job'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('job') }}</small>
         </span>
        @endif
    </div>

    <!-- description Field -->
    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('description', __('testimonials.fields.description')) !!}
        {!! Form::textarea('description', null, ['class' => 'form-control' . ($errors->has('description')?' is-invalid':''), 'rows' => 3  ]) !!}
        @if ($errors->has('description'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('description') }}</small>
         </span>
        @endif
    </div>

    <!-- patient_id Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('patient_id', __('testimonials.fields.patient_id')) !!}
        {!! Form::select('patient_id', [null => __('lang.select')] + $patients, null, ['class' => 'form-control select2']) !!}
        @if ($errors->has('patient_id'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('patient_id') }}</small>
         </span>
        @endif
    </div>

    <!-- service_id Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('service_id', __('testimonials.fields.service_id')) !!}
        {!! Form::select('service_id', [null => __('lang.select')] + $services, null, ['class' => 'form-control select2']) !!}
        @if ($errors->has('service_id'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('service_id') }}</small>
         </span>
        @endif
    </div>

    <!-- doctor_id Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('doctor_id', __('testimonials.fields.doctor_id')) !!}
        {!! Form::select('doctor_id', [null => __('lang.select')] + $doctors, null, ['class' => 'form-control select2']) !!}
        @if ($errors->has('doctor_id'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('doctor_id') }}</small>
         </span>
        @endif
    </div>

    <!-- rating Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('rating', __('testimonials.fields.rating')) !!}
        {!! Form::number('rating', null, ['class' => 'form-control', 'min' => 1, 'max' => 5]) !!}
        @if ($errors->has('rating'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('rating') }}</small>
         </span>
        @endif
    </div>

    <!-- source Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('source', __('testimonials.fields.source')) !!}
        {!! Form::text('source', null, ['class' => 'form-control']) !!}
        @if ($errors->has('source'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('source') }}</small>
         </span>
        @endif
    </div>

    <!-- video_url Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('video_url', __('testimonials.fields.video_url')) !!}
        {!! Form::text('video_url', null, ['class' => 'form-control']) !!}
        @if ($errors->has('video_url'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('video_url') }}</small>
         </span>
        @endif
    </div>

    <!-- status Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('status', __('testimonials.fields.status')) !!}
        {!! Form::select('status', ['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'], null, ['class' => 'form-control']) !!}
        @if ($errors->has('status'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('status') }}</small>
         </span>
        @endif
    </div>

    <!-- featured Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('featured', __('testimonials.fields.featured')) !!}
        {!! Form::select('featured', [0 => __('lang.no'), 1 => __('lang.yes')], null, ['class' => 'form-control']) !!}
        @if ($errors->has('featured'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('featured') }}</small>
         </span>
        @endif
    </div>

     
    <!-- image Field -->
    <div class="form-group col-sm-6"> 
        <h2 class="">{{trans('lang.choose_image')}}</h2>
        <div class="input-group">
                <span class="input-group-btn">
                <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary text-white lfm">
                <i class="fa fa-image"></i> {{trans('lang.choose')}}
                </a>
                </span>
                {!! Form::text('image', null, ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has('image')?' is-invalid':'')  ]) !!}
            </div>
            <div id="holder" style="margin-top:15px;max-height:100px;"></div> 
    </div>
    
    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('testimonials.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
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
