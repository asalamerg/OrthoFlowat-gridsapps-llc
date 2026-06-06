<div class="row">
    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('banner-top_title', __('sections.title').':') !!}
        {!! Form::text('banner-top_title', setting_section('banner-top_title'), ['class' => 'form-control  '. ($errors->has('banner-top_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('banner-top_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('banner-top_title') }}</small>

        </span>
        @endif
    </div>


    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('banner-top_description', __('sections.description').':') !!}
        {!! Form::textarea('banner-top_description', setting_section('banner-top_description'), ['class' => 'form-control  '. ($errors->has('banner-top_description')?' is-invalid ':'')]) !!}

        @if ($errors->has('banner-top_description'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('banner-top_description') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('banner-top_link', __('sections.link').':') !!}
        {!! Form::url('banner-top_link', setting_section('banner-top_link'), ['class' => 'form-control  '. ($errors->has('banner-top_link')?' is-invalid ':'')]) !!}

        @if ($errors->has('banner-top_link'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('banner-top_link') }}</small>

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
            {!! Form::text("banner-top_image", setting_section('banner-top_image'), ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has('banner-top_image')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
    </div>


    @include('admin.sections.style',['section_key'=>'banner-top'])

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

