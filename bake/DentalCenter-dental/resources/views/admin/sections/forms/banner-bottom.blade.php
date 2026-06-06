<div class="row">
    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('banner-bottom_title', __('sections.title').':') !!}
        {!! Form::text('banner-bottom_title', setting_section('banner-bottom_title'), ['class' => 'form-control  '. ($errors->has('banner-bottom_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('banner-bottom_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('banner-bottom_title') }}</small>

        </span>
        @endif
    </div>


    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('banner-bottom_description', __('sections.description').':') !!}
        {!! Form::textarea('banner-bottom_description', setting_section('banner-bottom_description'), ['class' => 'form-control  '. ($errors->has('banner-bottom_description')?' is-invalid ':'')]) !!}

        @if ($errors->has('banner-bottom_description'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('banner-bottom_description') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('banner-bottom_link', __('sections.link').':') !!}
        {!! Form::url('banner-bottom_link', setting_section('banner-bottom_link'), ['class' => 'form-control  '. ($errors->has('banner-bottom_link')?' is-invalid ':'')]) !!}

        @if ($errors->has('banner-bottom_link'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('banner-bottom_link') }}</small>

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
            {!! Form::text("banner-bottom_image", setting_section('banner-bottom_image'), ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has('banner-bottom_image')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
    </div>

    @include('admin.sections.style',['section_key'=>'banner-bottom'])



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

