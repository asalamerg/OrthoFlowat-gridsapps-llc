<div class="row">

    <!-- title Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('title', __('before_afters.fields.title') . '*') !!}
        {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title') ? ' is-invalid' : '')]) !!}
        @if ($errors->has('title'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('title') }}</small>
            </span>
        @endif
    </div>

    <!-- service_id Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('service_id', __('before_afters.fields.service_id')) !!}
        {!! Form::select('service_id', $services, null, ['class' => 'form-control select2', 'placeholder' => __('lang.choose')]) !!}
    </div>

    <!-- doctor_id Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('doctor_id', __('before_afters.fields.doctor_id')) !!}
        {!! Form::select('doctor_id', $doctors, null, ['class' => 'form-control select2', 'placeholder' => __('lang.choose')]) !!}
    </div>

    <!-- patient_id Field -->
    <div class="form-group col-sm-6 col-lg-3 mb-3">
        {!! Form::label('patient_id', __('before_afters.fields.patient_id')) !!}
        {!! Form::select('patient_id', $patients, null, ['class' => 'form-control select2', 'placeholder' => __('lang.choose')]) !!}
    </div>

    <!-- patient_anonymous_label Field -->
    <div class="form-group col-sm-6 col-lg-3 mb-3">
        {!! Form::label('patient_anonymous_label', __('before_afters.fields.patient_anonymous_label')) !!}
        {!! Form::text('patient_anonymous_label', null, ['class' => 'form-control']) !!}
    </div>

    <!-- duration Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('duration', __('before_afters.fields.duration')) !!}
        {!! Form::text('duration', null, ['class' => 'form-control', 'placeholder' => 'e.g. 3 Months']) !!}
    </div>

    <!-- tags Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('tags', __('before_afters.fields.tags')) !!}
        {!! Form::select('tags[]', isset($beforeAfter) ? $beforeAfter->tags->pluck('name', 'name') : [], isset($beforeAfter) ? $beforeAfter->tags->pluck('name') : [], ['class' => 'form-control select2-tags', 'multiple' => 'multiple']) !!}
    </div>

    <!-- description Field -->
    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('description', __('before_afters.fields.description')) !!}
        {!! Form::textarea('description', null, ['class' => 'form-control' . ($errors->has('description') ? ' is-invalid' : ''), 'rows' => 3]) !!}
    </div>

    <!-- case_notes Field -->
    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('case_notes', __('before_afters.fields.case_notes')) !!}
        {!! Form::textarea('case_notes', null, ['class' => 'form-control', 'rows' => 4]) !!}
    </div>


    <!-- image_before Field -->
    <div class="form-group col-sm-6">
        <h2 class="">{{trans('before_afters.fields.image_before')}}</h2>
        <p class="text-muted small">{{__('before_afters.fields.consent_required_hint')}}</p>
        <div class="input-group">
            <span class="input-group-btn">
                <a id="lfm-before" data-input="thumbnail-before" data-preview="holder-before"
                    class="btn btn-primary text-white lfm">
                    <i class="fa fa-image"></i> {{trans('lang.choose')}}
                </a>
            </span>
            {!! Form::text('image_before', null, ['hidden' => 'hidden', 'id' => 'thumbnail-before', 'class' => 'form-control' . ($errors->has('image_before') ? ' is-invalid' : '')]) !!}
        </div>
        <div id="holder-before" style="margin-top:15px;max-height:100px;">
             @if(isset($beforeAfter) && $beforeAfter->image_before)
                <img src="{{$beforeAfter->image_before}}" style="height: 5rem;">
            @endif
        </div>
    </div>

    <!-- image_after Field -->
    <div class="form-group col-sm-6">
        <h2 class="">{{trans('before_afters.fields.image_after')}}</h2>
        <br>
        <div class="input-group">
            <span class="input-group-btn">
                <a id="lfm-after" data-input="thumbnail-after" data-preview="holder-after"
                    class="btn btn-primary text-white lfm">
                    <i class="fa fa-image"></i> {{trans('lang.choose')}}
                </a>
            </span>
            {!! Form::text('image_after', null, ['hidden' => 'hidden', 'id' => 'thumbnail-after', 'class' => 'form-control' . ($errors->has('image_after') ? ' is-invalid' : '')]) !!}
        </div>
        <div id="holder-after" style="margin-top:15px;max-height:100px;">
            @if(isset($beforeAfter) && $beforeAfter->image_after)
                <img src="{{$beforeAfter->image_after}}" style="height: 5rem;">
            @endif
        </div>
    </div>

    <!-- visibility Field -->
    <div class="form-group col-sm-4 mb-3">
        {!! Form::label('visibility', __('before_afters.fields.visibility')) !!}
        {!! Form::select('visibility', ['public' => __('before_afters.fields.public'), 'private' => __('before_afters.fields.private'), 'hidden' => __('before_afters.fields.hidden')], null, ['class' => 'form-control']) !!}
    </div>

    <!-- sort_order Field -->
    <div class="form-group col-sm-4 mb-3">
        {!! Form::label('sort_order', __('before_afters.fields.sort_order')) !!}
        {!! Form::number('sort_order', null, ['class' => 'form-control']) !!}
    </div>

    <!-- consent_status Field -->
    <div class="form-group col-sm-2 mb-3">
        {!! Form::label('consent_status', __('before_afters.fields.consent_status')) !!}
        <div class="custom-control custom-switch">
            {!! Form::hidden('consent_status', 0) !!}
            {!! Form::checkbox('consent_status', 1, null, ['id' => "consentSwitch", 'class' => 'custom-control-input']) !!}
            <label class="custom-control-label" for="consentSwitch"></label>
        </div>
    </div>

    <!-- status Field -->
    <div class="form-group col-sm-2 mb-3">
        {!! Form::label('status', __('before_afters.fields.status')) !!}
        <div class="custom-control custom-switch">
            {!! Form::hidden('status', 0) !!}
            {!! Form::checkbox('status', 1, null, ['id' => "customSwitch2", 'class' => 'custom-control-input']) !!}
            <label class="custom-control-label" for="customSwitch2"></label>
        </div>
    </div>

    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('before_afters.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
        </div>
    </div>


</div>
@push('css')
@endpush
@push('vendor-scripts')

    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>


    <script>
        var route_prefix = "/admin/laravel-filemanager";

        $('#lfm-before').filemanager('image', { prefix: route_prefix });
        $('#lfm-after').filemanager('image', { prefix: route_prefix });
    </script>



@endpush