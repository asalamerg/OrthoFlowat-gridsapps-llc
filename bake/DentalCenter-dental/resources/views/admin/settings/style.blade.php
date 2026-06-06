<div class="row">
    <!-- primary_color Field -->
    <div class="form-group col-sm-12 col-lg-4 mb-3">
        {!! Form::label('primary_color', __('settings.primary_color').':') !!}
        {!! Form::color('primary_color', setting('primary_color'), ['class' => 'form-control  '. ($errors->has('primary_color')?' is-invalid ':'')]) !!}

        @if ($errors->has('primary_color'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('primary_color') }}</small>

        </span>
        @endif
    </div>

    <!-- secondary_color Field -->
    <div class="form-group col-sm-12 col-lg-4 mb-3">
        {!! Form::label('secondary_color', __('settings.secondary_color').':') !!}
        {!! Form::color('secondary_color', setting('secondary_color'), ['class' => 'form-control  '. ($errors->has('secondary_color')?' is-invalid ':'')]) !!}

        @if ($errors->has('secondary_color'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('secondary_color') }}</small>

        </span>
        @endif
    </div>

    <!-- hover_color Field -->
    <div class="form-group col-sm-12 col-lg-4 mb-3">
        {!! Form::label('hover_color', __('settings.hover_color').':') !!}
        {!! Form::color('hover_color', setting('hover_color'), ['class' => 'form-control  '. ($errors->has('hover_color')?' is-invalid ':'')]) !!}

        @if ($errors->has('hover_color'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('hover_color') }}</small>

        </span>
        @endif
    </div>

    <!-- default_theme Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
    {!! Form::label('default_theme', __('settings.default_theme')) !!}
    {!! Form::select('default_theme',get_all_theme(), setting('default_theme'), ['class' => 'form-control default-select '. ($errors->has('default_theme')?' is-invalid ':'')]) !!}
        @if ($errors->has('default_theme'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('default_theme') }}</small>

             </span>
        @endif
    </div>

    <!-- nav_type Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('nav_type', __('settings.nav_type')) !!}
        {!! Form::select('nav_type',get_nav_bar_types(), setting('nav_type'), ['class' => 'form-control default-select '. ($errors->has('nav_type')?' is-invalid ':'')]) !!}
        @if ($errors->has('nav_type'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('nav_type') }}</small>

             </span>
        @endif
    </div>

    <!-- footer_type Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('footer_type', __('settings.footer_type')) !!}
        {!! Form::select('footer_type',get_footer_types(), setting('footer_type'), ['class' => 'form-control default-select '. ($errors->has('footer_type')?' is-invalid ':'')]) !!}
        @if ($errors->has('footer_type'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('footer_type') }}</small>

             </span>
        @endif
    </div>




    <!-- icon Field -->
    <div class="form-group col-sm-6">
        <h2 class="">{{trans('settings.icon')}}</h2>
        <div class="input-group">
                <span class="input-group-btn">
                <a id="lfm-icon" data-input="thumbnail-icon" data-preview="holder-icon"
                   class="btn btn-primary text-white lfm">
                <i class="fa fa-image"></i> {{trans('lang.choose')}}
                </a>
                </span>
            {!! Form::text("icon", setting('icon'), ['hidden'=>'hidden', 'id'=>'thumbnail-icon','class' => 'form-control' . ($errors->has('icon')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder-icon" style="margin-top:15px;max-height:100px;"></div>
    </div>

    <!-- logo Field -->
    <div class="form-group col-sm-6">
        <h2 class="">{{trans('settings.logo')}}</h2>
        <div class="input-group">
                <span class="input-group-btn">
                <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary text-white lfm">
                <i class="fa fa-image"></i> {{trans('lang.choose')}}
                </a>
                </span>
            {!! Form::text("logo", setting('logo'), ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has('logo')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
    </div>


</div>
