<div class="row">
   
    <!-- title Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('title', __('videos.fields.title').'*') !!}
        {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title')?' is-invalid':'')  ]) !!}
        @if ($errors->has('title'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('title') }}</small>
         </span>
        @endif
    </div>

    <!-- type Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('type', __('videos.fields.type').'*') !!}
        {!! Form::select('type', [
            'video_file' => 'Video File', 
            'youtube' => 'Youtube', 
            'vimeo' => 'Vimeo', 
            'external_link' => 'External Link'
        ], null, ['class' => 'form-control' . ($errors->has('type')?' is-invalid':'')  ]) !!}
        @if ($errors->has('type'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('type') }}</small>
         </span>
        @endif
    </div>

    <!-- link Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('link', __('videos.fields.link').'*') !!}
        
        <div class="input-group">
            <span class="input-group-btn" id="video_file_btn" style="display: none;">
                <a id="lfm_video" data-input="link" data-preview="holder_video" class="btn btn-primary text-white lfm">
                    <i class="fa fa-file-video-o"></i> {{trans('lang.choose')}}
                </a>
            </span>
            {!! Form::text('link', null, ['id'=>'link', 'class' => 'form-control' . ($errors->has('link')?' is-invalid':'')  ]) !!}
        </div>
        
        @if ($errors->has('link'))
            <span class="invalid-feedback" style="display: block;">
              <small class="text-danger">{{ $errors->first('link') }}</small>
         </span>
        @endif
    </div>

    <!-- description Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('description', __('videos.fields.description')) !!}
        {!! Form::textarea('description', null, ['class' => 'form-control' . ($errors->has('description')?' is-invalid':'')  ]) !!}
        @if ($errors->has('description'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('description') }}</small>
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

    <!-- is_active Field -->
    <div class="form-group col-sm-6 mb-3">
        <label for="is_active">{{ __('videos.fields.is_active') }}</label>
        <div class="form-check form-switch">
             <input type="hidden" name="is_active" value="0">
             {!! Form::checkbox('is_active', 1, null,  ['class' => 'form-check-input', 'id' => 'is_active']) !!}
             <label class="form-check-label" for="is_active">
                 {{ __('videos.fields.active') }}
             </label>
        </div>
    </div>
    
    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('videos.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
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
    $('#lfm_video').filemanager('file', {prefix: route_prefix});

    $(document).ready(function() {
        function checkVideoType() {
            var type = $('select[name="type"]').val();
            if (type === 'video_file') {
                $('#video_file_btn').show();
                $('#link').attr('readonly', true);
            } else {
                $('#video_file_btn').hide();
                $('#link').removeAttr('readonly');
            }
        }

        // Check on load
        checkVideoType();

        // Check on change
        $('select[name="type"]').on('change', function() {
            checkVideoType();
            // Optional: Clear link if switching types? 
            // $('#link').val(''); 
        });
    });
</script>

@endpush
