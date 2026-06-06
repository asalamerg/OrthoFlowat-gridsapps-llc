<div class="row">

    <!-- title Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('title', __('EBook/school_classes.fields.title').'*') !!}
        {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title')?' is-invalid':'')  ]) !!}
        @if ($errors->has('title'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('title') }}</small>
         </span>
        @endif
    </div>

    <!-- description Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('description', __('EBook/school_classes.fields.description')) !!}
        {!! Form::textarea('description', null, ['class' => 'form-control' . ($errors->has('description')?' is-invalid':'')  ]) !!}
        @if ($errors->has('description'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('description') }}</small>
         </span>
        @endif
    </div>

    <div class="form-group col-sm-6 col-lg-6 mb-3">
        <label
            class="col-sm-2 form-control-label">{!! __('EBook/school_classes.fields.level_id') !!}
        </label>
        <div class="col-sm-10">

            {!! Form::select('level_id',\App\Models\EBook\Level::listsTranslations('title')->pluck('title','id')->toArray(),null, array('placeholder' => __('EBook/school_classes.choose_level'),'class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}" )) !!}
        </div>
    </div>

    <div class="row mt-2">
        <!-- status Field -->
        <div class="form-group col-sm-12 mb-3">
            {!! Form::label('is_active', __('EBook/school_classes.fields.is_active')) !!}
            <div class="custom-control custom-switch custom-control-inline">
                {!! Form::hidden("is_active", 0) !!}
                {!! Form::checkbox("is_active", 1, null,  ['id'=>"customSwitch2",'class' => 'custom-control-input']) !!}
                <label class="custom-control-label" for="customSwitch2"></label>
            </div>
            @if ($errors->has("is_active"))
                <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first("is_active") }}</small>

             </span>
            @endif
        </div>

    </div>


    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('e-books.school_classes.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
        </div>
    </div>


</div>

