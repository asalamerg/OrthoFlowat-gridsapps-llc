<div class="row">
    <!-- text Field -->
    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('join_us_title', __('sections.title').':') !!}
        {!! Form::text('join_us_title', setting_section('join_us_title'), ['class' => 'form-control  '. ($errors->has('join_us_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('join_us_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('join_us_title') }}</small>

        </span>
        @endif
    </div>
    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('join_us_sub_title', __('sections.sub_title').':') !!}
        {!! Form::text('join_us_sub_title', setting_section('join_us_sub_title'), ['class' => 'form-control  '. ($errors->has('join_us_sub_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('join_us_sub_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('join_us_sub_title') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('join_us_description', __('sections.description').':') !!}
        {!! Form::textarea('join_us_description', setting_section('join_us_description'), ['class' => 'form-control  '. ($errors->has('join_us_description')?' is-invalid ':'')]) !!}

        @if ($errors->has('join_us_description'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('join_us_description') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('join_us_link', __('sections.link').':') !!}
        {!! Form::url('join_us_link', setting_section('join_us_link'), ['class' => 'form-control  '. ($errors->has('join_us_link')?' is-invalid ':'')]) !!}

        @if ($errors->has('join_us_link'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('join_us_link') }}</small>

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
            {!! Form::text("join_us_image", setting_section('join_us_image'), ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has('join_us_image')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
    </div>

    @include('admin.sections.style',['section_key'=>'join_us'])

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

