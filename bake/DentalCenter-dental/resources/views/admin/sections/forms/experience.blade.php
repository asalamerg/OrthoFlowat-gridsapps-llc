<div class="row">
    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('experience_title', __('sections.title').':') !!}
        {!! Form::text('experience_title', setting_section('experience_title'), ['class' => 'form-control  '. ($errors->has('experience_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('experience_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('experience_title') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('experience_sub_title', __('sections.sub_title').':') !!}
        {!! Form::text('experience_sub_title', setting_section('experience_sub_title'), ['class' => 'form-control  '. ($errors->has('experience_sub_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('experience_sub_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('experience_sub_title') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('experience_description', __('sections.description').':') !!}
        {!! Form::textarea('experience_description', setting_section('experience_description'), ['class' => 'form-control  '. ($errors->has('experience_description')?' is-invalid ':'')]) !!}

        @if ($errors->has('experience_description'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('experience_description') }}</small>

        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('experience_title_list', __('sections.list').':') !!}
        {!! Form::text('experience_title_list', setting_section('experience_title_list'), ['id'=>'tags','class' => 'form-control  '. ($errors->has('experience_title_list')?' is-invalid ':'')]) !!}

        @if ($errors->has('experience_title_list'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('experience_title_list') }}</small>

        </span>
        @endif
    </div>

    <h3 class="mt-3 mb-2 col-12">{{__('sections.video')}}</h3><br>
    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('experience_title_video', __('sections.title').':') !!}
        {!! Form::text('experience_title_video', setting_section('experience_title_video'), ['class' => 'form-control  '. ($errors->has('experience_title_video')?' is-invalid ':'')]) !!}

        @if ($errors->has('experience_title_video'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('experience_title_video') }}</small>

        </span>
        @endif
    </div>
    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('experience_url_video', __('sections.link').':') !!}
        {!! Form::url('experience_url_video', setting_section('experience_url_video'), ['class' => 'form-control  '. ($errors->has('experience_url_video')?' is-invalid ':'')]) !!}

        @if ($errors->has('experience_url_video'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('experience_url_video') }}</small>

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
            {!! Form::text("experience_image", setting_section('experience_image'), ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has('experience_image')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
    </div>

    @include('admin.sections.style',['section_key'=>'experience'])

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

    <!-- Start inputTags -->
    <script src="{{asset('assets/js/scripts/inputTags.jquery.js')}}"></script>
    <!-- End inputTags -->

    <script>
        $('#tags').inputTags({
            max: 100,
            init: function ($elem) {
                //console.log('Event called on plugin init', $elem);
                $('.inputTags-field').attr('onkeydown', 'return event.key!==\'Enter\';')
            },
            create: function () {
                // console.log('Event called when an item is created');
            },
            update: function () {
                //  console.log('Event called when an item is updated');
            },
            destroy: function () {
                // console.log('Event called when an item is deleted');
            },
            selected: function () {
                //console.log('Event called when an item is selected');
            },
            unselected: function () {
                // console.log('Event called when an item is unselected');
            },
            change: function ($elem) {

                //  console.log('Event called on item change', $elem);
            },
            autocompleteTagSelect: function ($elem) {
                // console.log('Event called on tag selection', $elem);
            }
        });


    </script>

@endpush

