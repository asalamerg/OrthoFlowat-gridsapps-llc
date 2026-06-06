<div class="row">
    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('floor_plan_title', __('sections.title').':') !!}
        {!! Form::text('floor_plan_title', setting_section('floor_plan_title'), ['class' => 'form-control  '. ($errors->has('floor_plan_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('floor_plan_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('floor_plan_title') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('floor_plan_sub_title', __('sections.sub_title').':') !!}
        {!! Form::text('floor_plan_sub_title', setting_section('floor_plan_sub_title'), ['class' => 'form-control  '. ($errors->has('floor_plan_sub_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('floor_plan_sub_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('floor_plan_sub_title') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('floor_plan_description', __('sections.description').':') !!}
        {!! Form::textarea('floor_plan_description', setting_section('floor_plan_description'), ['class' => 'form-control  '. ($errors->has('floor_plan_description')?' is-invalid ':'')]) !!}

        @if ($errors->has('floor_plan_description'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('floor_plan_description') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('floor_plan_link', __('sections.link').':') !!}
        {!! Form::text('floor_plan_link', setting_section('floor_plan_link'), ['class' => 'form-control  '. ($errors->has('floor_plan_link')?' is-invalid ':'')]) !!}

        @if ($errors->has('floor_plan_link'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('floor_plan_link') }}</small>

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
            {!! Form::text("floor_plan_image", setting_section('floor_plan_image'), ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has('floor_plan_image')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
    </div>

    @include('admin.sections.style',['section_key'=>'floor_plan'])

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

