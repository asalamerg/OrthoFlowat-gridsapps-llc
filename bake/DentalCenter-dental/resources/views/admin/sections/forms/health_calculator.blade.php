<div class="row">
    <!-- text Field -->
    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('health_calculator_title', __('sections.title').':') !!}
        {!! Form::text('health_calculator_title', setting_section('health_calculator_title'), ['class' => 'form-control  '. ($errors->has('health_calculator_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('health_calculator_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('health_calculator_title') }}</small>

        </span>
        @endif
    </div>
    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('health_calculator_sub_title', __('sections.sub_title').':') !!}
        {!! Form::text('health_calculator_sub_title', setting_section('health_calculator_sub_title'), ['class' => 'form-control  '. ($errors->has('health_calculator_sub_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('health_calculator_sub_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('health_calculator_sub_title') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('health_calculator_description', __('sections.description').':') !!}
        {!! Form::textarea('health_calculator_description', setting_section('health_calculator_description'), ['class' => 'form-control  '. ($errors->has('health_calculator_description')?' is-invalid ':'')]) !!}

        @if ($errors->has('health_calculator_description'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('health_calculator_description') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('health_calculator_link', __('sections.link').':') !!}
        {!! Form::text('health_calculator_link', setting_section('health_calculator_link'), ['class' => 'form-control  '. ($errors->has('health_calculator_link')?' is-invalid ':'')]) !!}

        @if ($errors->has('health_calculator_link'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('health_calculator_link') }}</small>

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
            {!! Form::text("health_calculator_image", setting_section('health_calculator_image'), ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has('health_calculator_image')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
    </div>

    @include('admin.sections.style',['section_key'=>'health_calculator'])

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

