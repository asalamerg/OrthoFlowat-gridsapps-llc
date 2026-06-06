<div class="row">

    <!-- title Field -->
    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('title', __('EBook/books.fields.title').'*') !!}
        {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title')?' is-invalid':'')  ]) !!}
        @if ($errors->has('title'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('title') }}</small>
         </span>
        @endif
    </div>

    <!-- description Field -->
    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('description', __('EBook/books.fields.description')) !!}
        {!! Form::textarea('description', null, ['class' => 'form-control' . ($errors->has('description')?' is-invalid':'')  ]) !!}
        @if ($errors->has('description'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('description') }}</small>
         </span>
        @endif
    </div>

    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('layout', __('EBook/books.fields.layout')) !!}
        {!! Form::select('layout',\App\Models\EBook\Book::getAllLayouts(),null, array('class' => 'form-control ','required'=>'')) !!}
        @if ($errors->has('layout'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('layout') }}</small>
         </span>
        @endif
    </div>
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('direction', __('EBook/books.fields.direction')) !!}
        {!! Form::select('direction',['ltr'=>'LTR','rtl'=>'RTL'],null, array('class' => 'form-control ','required'=>'')) !!}
        @if ($errors->has('direction'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('direction') }}</small>
         </span>
        @endif
    </div>

    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('link', __('EBook/books.fields.link')) !!}

       {!! Form::text('link',null, array('placeholder' =>   __('EBook/books.fields.link')  ,'class' => 'form-control','required'=>'required')) !!}
        @if ($errors->has('link'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('link') }}</small>
         </span>
        @endif
    </div>
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('color', __('EBook/books.fields.color')) !!}
        {!! Form::color('color',null, array('placeholder' =>  __('EBook/books.fields.color') ,'class' => 'form-control')) !!}
        @if ($errors->has('color'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('color') }}</small>
         </span>
        @endif
    </div>

    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('font_name', __('EBook/books.fields.font_name')) !!}
        {!! Form::text('font_name',null, array('placeholder' =>  __('EBook/books.fields.font_name') ,'class' => 'form-control')) !!}
        @if ($errors->has('font_name'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('font_name') }}</small>
         </span>
        @endif
    </div>
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('font_url', __('EBook/books.fields.font_url')) !!}
        {!! Form::text('font_url',null, array('placeholder' =>   __('EBook/books.fields.font_url') ,'class' => 'form-control')) !!}
        @if ($errors->has('font_url'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('font_url') }}</small>
         </span>
        @endif
    </div>

    <div class="form-group col-sm-6 col-lg-6 mb-3">

            {!! Form::label('quiz_id', __('EBook/books.fields.quiz_id')) !!}

            {!! Form::select('quiz_id',\App\Models\EBook\Quiz::listsTranslations('title')->pluck('title','id')->toArray(),null, array('placeholder' => __('EBook/books.choose'),'class' => 'form-control select2 select2-hidden-accessible','ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}" )) !!}
        @if ($errors->has('quiz_id'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('quiz_id') }}</small>
         </span>
        @endif
    </div>

    <div class="form-group col-sm-6 col-lg-6 mb-3">

            {!! Form::label('trail_quiz_id', __('EBook/books.fields.trail_quiz_id')) !!}

            {!! Form::select('trail_quiz_id',\App\Models\EBook\Quiz::listsTranslations('title')->pluck('title','id')->toArray(),null, array('placeholder' => __('EBook/books.choose'),'class' => 'form-control select2 select2-hidden-accessible','ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}" )) !!}
        @if ($errors->has('trail_quiz_id'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('trail_quiz_id') }}</small>
         </span>
        @endif
    </div>


    <div class="form-group col-sm-6 col-lg-6 mb-3">

            {!! Form::label('font_url', __('EBook/books.fields.semester_id')) !!}

            {!! Form::select('semester_id',\App\Models\EBook\Semester::listsTranslations('title')->pluck('title','id')->toArray(),null, array('placeholder' => __('EBook/books.choose_semester'),'class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}" )) !!}
        @if ($errors->has('semester_id'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('semester_id') }}</small>
         </span>
        @endif
    </div>

    <div class="form-group col-sm-6 col-lg-6 mb-3">

            {!! Form::label('level_id', __('EBook/books.fields.level_id')) !!}

            {!! Form::select('level_id',\App\Models\EBook\Level::listsTranslations('title')->pluck('title','id')->toArray(),null, array('placeholder' => __('EBook/books.choose_level'),'class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}" )) !!}
        @if ($errors->has('level_id'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('level_id') }}</small>
         </span>
        @endif
    </div>

    <div class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('school_class_id', __('EBook/books.fields.school_class_id')) !!}

        {!! Form::select('school_class_id',\App\Models\EBook\SchoolClass::listsTranslations('title')->pluck('title','id')->toArray(),null, array('placeholder' => __('EBook/books.choose_school_class'),'class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}" )) !!}
        @if ($errors->has('school_class_id'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('school_class_id') }}</small>
         </span>
        @endif
    </div>


    <!-- footer_logo Field -->
    <div class="form-group col-sm-6">
        <h2 class="">{{__('EBook/books.fields.footer_logo')}}</h2>
        <div class="input-group">
                <span class="input-group-btn">
                <a id="lfm-footer_logo" data-input="thumbnail-footer_logo" data-preview="holder-footer_logo" class="btn btn-primary text-white lfm">
                <i class="fa fa-image"></i> {{trans('lang.choose')}}
                </a>
                </span>
            {!! Form::text('footer_logo', null, ['hidden'=>'hidden', 'id'=>'thumbnail-footer_logo','class' => 'form-control' . ($errors->has('footer_logo')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder-footer_logo" style="margin-top:15px;max-height:100px;"></div>
    </div>
    <!-- footer_number_logo Field -->
    <div class="form-group col-sm-6">
        <h2 class="">{{__('EBook/books.fields.footer_number_logo')}}</h2>
        <div class="input-group">
                <span class="input-group-btn">
                <a id="lfm-footer_number_logo" data-input="thumbnail-footer_number_logo" data-preview="holder-footer_number_logo" class="btn btn-primary text-white lfm">
                <i class="fa fa-image"></i> {{trans('lang.choose')}}
                </a>
                </span>
            {!! Form::text('footer_number_logo', null, ['hidden'=>'hidden', 'id'=>'thumbnail-footer_number_logo','class' => 'form-control' . ($errors->has('footer_number_logo')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder-footer_number_logo" style="margin-top:15px;max-height:100px;"></div>
    </div>

    <!-- logo_file Field -->
    <div class="form-group col-sm-6">
        <h2 class="">{{__('EBook/books.fields.logo_file')}}</h2>
        <div class="input-group">
                <span class="input-group-btn">
                <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary text-white lfm">
                <i class="fa fa-image"></i> {{trans('lang.choose')}}
                </a>
                </span>
            {!! Form::text('logo_file', null, ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has('logo_file')?' is-invalid':'')  ]) !!}
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
    </div>






    <div class="row mt-2">
        <!-- status Field -->
        <div class="form-group col-sm-12 mb-3">
            {!! Form::label('is_active', __('EBook/books.fields.is_active')) !!}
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
            <a href="{{ route('e-books.books.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
        </div>
    </div>


</div>

@push('css')
@endpush
@push('vendor-scripts')

    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>


    <script>
        var route_prefix = "/admin/laravel-filemanager";

        $('#lfm').filemanager('image', {prefix: route_prefix});
        $('#lfm-footer_logo').filemanager('image', {prefix: route_prefix});
        $('#lfm-footer_number_logo').filemanager('image', {prefix: route_prefix});
    </script>



@endpush
