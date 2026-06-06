<?php $key_section=request('type')?>
<div class="row">
    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label($key_section.'_title', __('sections.title').':') !!}
        {!! Form::text($key_section.'_title', setting_section($key_section.'_title'), ['class' => 'form-control  '. ($errors->has($key_section.'_title')?' is-invalid ':'')]) !!}

        @if ($errors->has($key_section.'_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first($key_section.'_title') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label($key_section.'_sub_title', __('sections.sub_title').':') !!}
        {!! Form::text($key_section.'_sub_title', setting_section($key_section.'_sub_title'), ['class' => 'form-control  '. ($errors->has($key_section.'_sub_title')?' is-invalid ':'')]) !!}

        @if ($errors->has($key_section.'_sub_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first($key_section.'_sub_title') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label($key_section.'_description', __('sections.description').':') !!}
        {!! Form::textarea($key_section.'_description', setting_section($key_section.'_description'), ['class' => 'form-control  '. ($errors->has($key_section.'_description')?' is-invalid ':'')]) !!}

        @if ($errors->has($key_section.'_description'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first($key_section.'_description') }}</small>

        </span>
        @endif
    </div>


    <div class="form-group col-sm-6">
        <h2 class="">{{trans('sections.image')}}</h2>
        <div class="input-group">
                <span class="input-group-btn">
                <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary text-white lfm">
                <i class="fa fa-image"></i> {{trans('lang.choose')}}
                </a>
                </span>
            {!! Form::text($key_section."_image", setting_section($key_section.'_image'), ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has($key_section.'_image')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
    </div>

    @include('admin.sections.style',['section_key'=>$key_section])

</div>

@push('css')
    <!-- Start inputTags -->
    <link rel="stylesheet" href="{{asset('assets/css/inputTags.css')}}"/>
    <!-- End inputTags -->
@endpush
@push('vendor-scripts')

    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>


    <script>
        var route_prefix = "/admin/laravel-filemanager";
        $('#lfm').filemanager('image', {prefix: route_prefix});
    </script>



@endpush

