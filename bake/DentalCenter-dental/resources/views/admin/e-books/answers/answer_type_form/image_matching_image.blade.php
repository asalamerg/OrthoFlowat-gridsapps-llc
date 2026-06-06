

<div class="form-group col-sm-6 col-lg-6 mb-3">
    <!-- title Field -->
    <div class="form-group col-sm-6">
        <h2 class="">{{__('EBook/answers.fields.image_matched_image')}}</h2>
        <div class="input-group">
                <span class="input-group-btn">
                <a id="lfm-title" data-input="thumbnail-title" data-preview="holder-title" class="btn btn-primary text-white lfm">
                <i class="fa fa-image"></i> {{trans('lang.choose')}}
                </a>
                </span>
            {!! Form::text('title', null, ['hidden'=>'hidden', 'id'=>'thumbnail-title','class' => 'form-control' . ($errors->has('title')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder-title" style="margin-top:15px;max-height:100px;"></div>
    </div>


    @if ($errors->has('title'))
        <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('title') }}</small>
         </span>
    @endif

</div>





<div class="form-group col-sm-6 col-lg-6 mb-3">
    <!-- answer_img Field -->
    <div class="form-group col-sm-6">
        <h2 class="">{{__('EBook/answers.fields.answer_img')}}</h2>
        <div class="input-group">
                <span class="input-group-btn">
                <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary text-white lfm">
                <i class="fa fa-image"></i> {{trans('lang.choose')}}
                </a>
                </span>
            {!! Form::text('answer_img', null, ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has('answer_img')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
    </div>


    @if ($errors->has('answer_img'))
        <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('answer_img') }}</small>
         </span>
    @endif

</div>




@push('vendor-scripts')

    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>


    <script>
        var route_prefix = "/admin/laravel-filemanager";

        $('#lfm-title').filemanager('image', {prefix: route_prefix});

    </script>



@endpush

