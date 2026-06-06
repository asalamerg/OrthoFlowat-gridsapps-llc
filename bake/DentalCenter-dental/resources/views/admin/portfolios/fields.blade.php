<div class="row">


    <!-- title Field -->
    <div class="form-group col-sm-4 mb-3">
        {!! Form::label('title', __('portfolios.fields.title').'*') !!}
        {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title')?' is-invalid':'')  ]) !!}
        @if ($errors->has('title'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('title') }}</small>
         </span>
        @endif
    </div>


    <!-- status Field -->
    <div class="form-group col-sm-4 mb-3">
        {!! Form::label('status', __('portfolios.fields.status')) !!}
        {!! Form::select('status', [''=> trans('portfolios.fields.select'), 0 => trans('portfolios.fields.progress'), 1 => trans('portfolios.fields.completed')], null, ['class' => 'form-control default-select '. ($errors->has('status')?' is-invalid ':'')]) !!}

        @if ($errors->has('status'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('status') }}</small>
             </span>
        @endif
    </div>

    <!-- client_name Field -->
    <div class="form-group col-sm-4 mb-3">
        {!! Form::label('client_name', __('portfolios.fields.client_name')) !!}
        {!! Form::text('client_name', null, ['class' => 'form-control' . ($errors->has('client_name')?' is-invalid':'')  ]) !!}
        @if ($errors->has('client_name'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('client_name') }}</small>
         </span>
        @endif
    </div>

    <!-- order Field -->
    <div class="form-group col-sm-4 mb-3">
        {!! Form::label('order', __('portfolios.fields.order')) !!}
        {!! Form::number('order', null, ['class' => 'form-control' . ($errors->has('order')?' is-invalid':'')  ]) !!}
        @if ($errors->has('order'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('order') }}</small>
         </span>
        @endif
    </div>

    <!-- start_date Field -->
    <div class="form-group col-sm-4 mb-3">
        {!! Form::label('start_date', __('portfolios.fields.start_date').'*') !!}
        {!! Form::date('start_date', null, ['class' => 'form-control' . ($errors->has('start_date')?' is-invalid':'')  ]) !!}
        @if ($errors->has('start_date'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('start_date') }}</small>
         </span>
        @endif
    </div>

    <!-- submission_date Field -->
    <div class="form-group col-sm-4 mb-3">
        {!! Form::label('submission_date', __('portfolios.fields.submission_date').'*') !!}
        {!! Form::date('submission_date', null, ['class' => 'form-control' . ($errors->has('submission_date')?' is-invalid':'')  ]) !!}
        @if ($errors->has('submission_date'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('submission_date') }}</small>
         </span>
        @endif
    </div>

    <!-- website_link Field -->
    <div class="form-group col-sm-4 mb-3">
        {!! Form::label('website_link', __('portfolios.fields.website_link')) !!}
        {!! Form::text('website_link', null, ['class' => 'form-control' . ($errors->has('website_link')?' is-invalid':'')  ]) !!}
        @if ($errors->has('website_link'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('website_link') }}</small>
         </span>
        @endif
    </div>


    <!-- services_id Field -->
    <div class="form-group col-sm-4 mb-3">
        {!! Form::label('services', __('portfolios.fields.services')) !!}
        {!! Form::select('services_id',  \App\Models\Services::listsTranslations('title')->pluck('title', 'id')->toArray(), null, ['class' => 'form-control default-select '. ($errors->has('services_id')?' is-invalid ':'')]) !!}
        {{-- [\App\Models\Services::all('title')->pluck('title', 'id')->toArray()] --}}
        @if ($errors->has('services_id'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('services_id') }}</small>

             </span>
        @endif
    </div>


    <!-- meta_keywords Field -->
    <div class="form-group col-sm-4 mb-3">
        {!! Form::label('meta_keywords', __('portfolios.fields.meta_keywords')) !!}
        {!! Form::text('meta_keywords', null, ['class' => 'form-control' . ($errors->has('meta_keywords')?' is-invalid':'')  ]) !!}
        @if ($errors->has('meta_keywords'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('meta_keywords') }}</small>
         </span>
        @endif
    </div>


    <!-- meta_description Field -->
    <div class="form-group col-sm-4 mb-3">
        {!! Form::label('meta_description', __('portfolios.fields.meta_description')) !!}
        {!! Form::text('meta_description', null, ['class' => 'form-control' . ($errors->has('meta_description')?' is-invalid':'')  ]) !!}
        @if ($errors->has('meta_description'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('meta_description') }}</small>
         </span>
        @endif
    </div>

    <!-- image Field -->
   <div class="form-group col-sm-4">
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

    <!-- text Field -->
    <div class="form-group col-sm-4 mb-3">
        {!! Form::label('text', __('portfolios.fields.text')) !!}
        {!! Form::textarea('text', null, ['class' => 'form-control' . ($errors->has('text')?' is-invalid':'')  ]) !!}
        @if ($errors->has('text'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('text') }}</small>
         </span>
        @endif
    </div>

    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('portfolios.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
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
