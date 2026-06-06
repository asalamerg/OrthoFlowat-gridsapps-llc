<div class="row">
    <!-- application_id -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('application_id', __('licenses.fields.application')) !!}
        {!! Form::select('application_id', \App\Models\Application::pluck('id','id')->toArray(), null, ['class'=>'form-control']) !!}
    </div>

    <!-- license_no -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('license_no', __('licenses.fields.license_no')) !!}
        {!! Form::text('license_no', null, ['class'=>'form-control']) !!}
    </div>

    <!-- issued_at -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('issued_at', __('licenses.fields.issued_at')) !!}
        {!! Form::date('issued_at', null, ['class'=>'form-control']) !!}
    </div>

    <!-- expires_at -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('expires_at', __('licenses.fields.expires_at')) !!}
        {!! Form::date('expires_at', null, ['class'=>'form-control']) !!}
    </div>



   <div class="form-group col-sm-6">
        <h2 class="">{{__('licenses.fields.pdf_path')}}</h2>
        <div class="input-group">
                <span class="input-group-btn">
                <a id="lfm-pdf_path" data-input="thumbnail-pdf_path" data-preview="holder-pdf_path" class="btn btn-primary text-white lfm">
                <i class="fa fa-file"></i> {{trans('lang.choose')}}
                </a>
                </span>
            {!! Form::text('pdf_path', null, ['hidden'=>'hidden', 'id'=>'thumbnail-pdf_path','class' => 'form-control' . ($errors->has('pdf_path')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder-pdf_path" style="margin-top:15px;max-height:100px;"></div>
    </div>

    
   <div class="form-group col-sm-6">
        <h2 class="">{{__('licenses.fields.qr_code')}}</h2>
        <div class="input-group">
                <span class="input-group-btn">
                <a id="lfm-qr_code" data-input="thumbnail-qr_code" data-preview="holder-qr_code" class="btn btn-primary text-white lfm">
                <i class="fa fa-image"></i> {{trans('lang.choose')}}
                </a>
                </span>
            {!! Form::text('qr_code', null, ['hidden'=>'hidden', 'id'=>'thumbnail-qr_code','class' => 'form-control' . ($errors->has('qr_code')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder-qr_code" style="margin-top:15px;max-height:100px;"></div>
    </div>


    <!-- status -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('status', __('licenses.fields.status')) !!}
        {!! Form::select('status', ['active'=>'Active','expired'=>'Expired','revoked'=>'Revoked'], null, ['class'=>'form-control']) !!}
    </div>

    <!-- Submit -->
    <div class="form-group col-sm-12">
        <div class="btn-showcase">
            {!! Form::submit(__('lang.save'), ['class' => 'btn btn-primary']) !!}
            <a href="{{ route('licenses.index') }}" class="btn btn-warning">{{ __('lang.cancel') }}</a>
        </div>
    </div>
</div>
@push('vendor-scripts')

    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>


    <script>
        var route_prefix = "/admin/laravel-filemanager";

        $('#lfm-pdf_path').filemanager('file', {prefix: route_prefix});
        $('#lfm-qr_code').filemanager('image', {prefix: route_prefix});
    </script>



@endpush
