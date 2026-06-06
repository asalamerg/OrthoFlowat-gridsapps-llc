<div class="row">
    <!-- popup_title                                                                                                Field -->
    <div class="form-group col-sm-12 col-lg-4 mb-3">
        {!! Form::label('popup_title', __('settings.title').':') !!}
        {!! Form::text('popup_title', setting('popup_title',null), ['class' => 'form-control  '. ($errors->has('popup_title')?' is-invalid ':'')]) !!}

        @if ($errors->has('popup_title'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('popup_title') }}</small>

        </span>
        @endif
    </div>

    <!-- description Field -->
    <div class="form-group col-sm-12 col-lg-4 mb-3">
        {!! Form::label('popup_description', __('settings.description').':') !!}
        {!! Form::text('popup_description', setting('popup_description',null), ['class' => 'form-control  '. ($errors->has('popup_description')?' is-invalid ':'')]) !!}

        @if ($errors->has('popup_description'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('popup_description') }}</small>

        </span>
        @endif
    </div>

    <!-- popup_link Field -->
    <div class="form-group col-sm-12 col-lg-4 mb-3">
        {!! Form::label('popup_link', __('settings.link').':') !!}
        {!! Form::text('popup_link', setting('popup_link',null), ['class' => 'form-control  '. ($errors->has('popup_link')?' is-invalid ':'')]) !!}

        @if ($errors->has('popup_link'))
            <span class="invalid-feedback">

                <small
                    class="text-danger">{{ $errors->first('popup_link') }}</small>

        </span>
        @endif
    </div>


    <div class="form-group col-sm-6">
        <h2 class="">{{trans('sections.image')}}</h2>
        <div class="input-group">
                <span class="input-group-btn">
                <a id="lfm-popup" data-input="thumbnail-popup" data-preview="holder-popup" class="btn btn-primary text-white lfm">
                <i class="fa fa-image"></i> {{trans('lang.choose')}}
                </a>
                </span>
            {!! Form::text("popup_image", setting('popup_image'), ['hidden'=>'hidden', 'id'=>'thumbnail-popup','class' => 'form-control' . ($errors->has('popup_image')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder-popup" style="margin-top:15px;max-height:100px;"></div>
    </div>

    <!-- status Field -->
    <div class="form-group col-sm-12 col-lg-12 d-flex align-items-baseline">
        {!! Form::label("popup_status", trans('settings.status')) !!}
        <div class="custom-control custom-switch custom-control-inline mx-2">
            {!! Form::hidden("popup_status", 0) !!}
            {!! Form::checkbox("popup_status", 1, setting("popup_status"),  ['id'=>"customSwitchPopup_status",'class' => 'custom-control-input ']) !!}
            <label class="custom-control-label" for="customSwitchPopup_status"></label>
        </div>
        @if ($errors->has("popup_status"))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first("popup_status") }}</small>

             </span>
        @endif
    </div>


</div>



@push('vendor-scripts')

    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>


    <script>
        var route_prefix = "/admin/laravel-filemanager";
        $('#lfm-popup').filemanager('image', {prefix: route_prefix});
    </script>

@endpush

