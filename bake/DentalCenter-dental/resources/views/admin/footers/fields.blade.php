<div class="row">


    <!-- footer_text Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('footer_text', __('footers.fields.footer_text').'*') !!}
        {!! Form::text('footer_text', null, ['class' => 'form-control' . ($errors->has('footer_text')?' is-invalid':'')  ]) !!}
        @if ($errors->has('footer_text'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('footer_text') }}</small>
         </span>
        @endif
    </div>

    <!-- footer_newsletter_text Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('footer_newsletter_text', __('footers.fields.footer_newsletter_text').'*') !!}
        {!! Form::text('footer_newsletter_text', null, ['class' => 'form-control' . ($errors->has('footer_newsletter_text')?' is-invalid':'')  ]) !!}
        @if ($errors->has('footer_newsletter_text'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('footer_newsletter_text') }}</small>
         </span>
        @endif
    </div>


    <!-- copy_right Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('copy_right', __('footers.fields.copy_right')) !!}
        {!! Form::text('copy_right', null, ['class' => 'form-control' . ($errors->has('copy_right')?' is-invalid':'')  ]) !!}
        @if ($errors->has('copy_right'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('copy_right') }}</small>
         </span>
        @endif
    </div>

    <!-- facebook Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('facebook', __('footers.fields.facebook').'*') !!}
        {!! Form::text('facebook', null, ['class' => 'form-control' . ($errors->has('facebook')?' is-invalid':'')  ]) !!}
        @if ($errors->has('facebook'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('facebook') }}</small>
         </span>
        @endif
    </div>

    <!-- instagram Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('instagram', __('footers.fields.instagram').'*') !!}
        {!! Form::text('instagram', null, ['class' => 'form-control' . ($errors->has('instagram')?' is-invalid':'')  ]) !!}
        @if ($errors->has('instagram'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('instagram') }}</small>
         </span>
        @endif
    </div>

    <!-- youtube Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('youtube', __('footers.fields.youtube').'*') !!}
        {!! Form::text('youtube', null, ['class' => 'form-control' . ($errors->has('youtube')?' is-invalid':'')  ]) !!}
        @if ($errors->has('youtube'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('youtube') }}</small>
         </span>
        @endif
    </div>

    <!-- linkedin Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('linkedin', __('footers.fields.linkedin').'*') !!}
        {!! Form::text('linkedin', null, ['class' => 'form-control' . ($errors->has('linkedin')?' is-invalid':'')  ]) !!}
        @if ($errors->has('linkedin'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('linkedin') }}</small>
         </span>
        @endif
    </div>

    <!-- image Field -->
    <div class="form-group col-sm-6">
        <h2 class="">{{trans('footers.fields.footer_image')}}</h2>
        <div class="input-group">
                <span class="input-group-btn">
                <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary text-white lfm">
                <i class="fa fa-image"></i> {{trans('lang.choose')}}
                </a>
                </span>
                {!! Form::text('footer_image', null, ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has('footer_image')?' is-invalid':'')  ]) !!}
            </div>
            <div id="holder" style="margin-top:15px;max-height:100px;"></div>
    </div>

    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}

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
