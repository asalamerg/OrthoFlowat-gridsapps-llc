<div class="row">
    <!-- text Field -->
    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('management_gallery_title', __('sections.title').':') !!}
        {!! Form::text('management_gallery_title', setting_section('management_gallery_title'), ['class' => 'form-control  '. ($errors->has('management_gallery_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('management_gallery_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('management_gallery_title') }}</small>

        </span>
        @endif
    </div>
    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('management_gallery_sub_title', __('sections.sub_title').':') !!}
        {!! Form::text('management_gallery_sub_title', setting_section('management_gallery_sub_title'), ['class' => 'form-control  '. ($errors->has('management_gallery_sub_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('management_gallery_sub_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('management_gallery_sub_title') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('management_gallery_description', __('sections.description').':') !!}
        {!! Form::textarea('management_gallery_description', setting_section('management_gallery_description'), ['class' => 'form-control  '. ($errors->has('management_gallery_description')?' is-invalid ':'')]) !!}

        @if ($errors->has('management_gallery_description'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('management_gallery_description') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('management_gallery_link', __('sections.link').':') !!}
        {!! Form::url('management_gallery_link', setting_section('management_gallery_link'), ['class' => 'form-control  '. ($errors->has('management_gallery_link')?' is-invalid ':'')]) !!}

        @if ($errors->has('management_gallery_link'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('management_gallery_link') }}</small>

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
            {!! Form::text("management_gallery_image", setting_section('management_gallery_image'), ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has('management_gallery_image')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
    </div>

    @include('admin.sections.style',['section_key'=>'management_gallery'])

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

