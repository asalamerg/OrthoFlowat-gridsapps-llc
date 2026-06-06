<?php
$page_section_type = isset($page_section) ? $page_section->type : request('type', 'text');
?>
<input hidden name="type" value="{{$page_section_type}}">
<input hidden name="book_page_id" value="{{request('book_page_id')}}">

<div class="row">

    <div class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('layout', __('EBook/page_sections.fields.layout')) !!}

        {!! Form::select('layout',\App\Models\EBook\PageSection::getAllLayouts(),null, array('class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}" )) !!}
        @if ($errors->has('layout'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('layout') }}</small>
         </span>
        @endif
    </div>


    <!-- title Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('title', __('EBook/page_sections.fields.title').'*') !!}
        {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title')?' is-invalid':'')  ]) !!}
        @if ($errors->has('title'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('title') }}</small>
         </span>
        @endif
    </div>

    <!-- description Field -->
    <div class="form-group  col-sm-12 col-lg-12 mb-3">
        {!! Form::label('description', __('EBook/page_sections.fields.description')) !!}
        {!! Form::textarea('description', null, ['class' => 'form-control' . ($errors->has('description')?' is-invalid':'')  ]) !!}
        @if ($errors->has('description'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('description') }}</small>
         </span>
        @endif
    </div>

    <!-- reference Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('reference', __('EBook/page_sections.fields.reference')) !!}
        {!! Form::textarea('reference', null, ['class' => 'form-control' . ($errors->has('reference')?' is-invalid':'')  ]) !!}
        @if ($errors->has('reference'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('reference') }}</small>
         </span>
        @endif
    </div>

    <!-- reference_link Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('reference_link', __('EBook/page_sections.fields.reference_link')) !!}
        {!! Form::url('reference_link', null, ['class' => 'form-control' . ($errors->has('reference_link')?' is-invalid':'')  ]) !!}
        @if ($errors->has('reference'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('reference_link') }}</small>
         </span>
        @endif
    </div>

    {{--Start fields type--}}
    @if($page_section_type==\App\Models\EBook\PageSection::$PAGE_SECTION_TYPE_VIDEO || $page_section_type==\App\Models\EBook\PageSection::$PAGE_SECTION_TYPE_BIG_IMAGE_WITH_VIDEO
    
    || $page_section_type==\App\Models\EBook\PageSection::$PAGE_SECTION_TYPE_BIG_IMAGE_WITH_VIDEO_AUDIO
    )
        <div class="form-group col-sm-6 col-lg-6 mb-3">
            {!! Form::label('video_link', __('EBook/page_sections.fields.video_link')) !!}

            {!! Form::url('video_link',null, array('placeholder' => '','class' => 'form-control')) !!}
        </div>
        @if($page_section_type==\App\Models\EBook\PageSection::$PAGE_SECTION_TYPE_BIG_IMAGE_WITH_VIDEO_AUDIO)
         <div class="form-group col-sm-6 col-lg-6 mb-3">
            {!! Form::label('audio_link', __('EBook/page_sections.fields.audio_link')) !!}

            {!! Form::url('audio_link',null, array('placeholder' => '','class' => 'form-control')) !!}

        </div>
        @endif
    @elseif($page_section_type==\App\Models\EBook\PageSection::$PAGE_SECTION_TYPE_AUDIO || $page_section_type==\App\Models\EBook\PageSection::$PAGE_SECTION_TYPE_BIG_IMAGE_WITH_AUDIO
    
        || $page_section_type==\App\Models\EBook\PageSection::$PAGE_SECTION_TYPE_BIG_IMAGE_WITH_VIDEO_AUDIO
)
        <div class="form-group col-sm-6 col-lg-6 mb-3">
            {!! Form::label('audio_link', __('EBook/page_sections.fields.audio_link')) !!}

            {!! Form::url('audio_link',null, array('placeholder' => '','class' => 'form-control','required'=>'')) !!}

        </div>
    @elseif($page_section_type==\App\Models\EBook\PageSection::$PAGE_SECTION_TYPE_IFRAME
    || $page_section_type==\App\Models\EBook\PageSection::$PAGE_SECTION_TYPE_ACTIVITY
    || $page_section_type==\App\Models\EBook\PageSection::$PAGE_SECTION_TYPE_BIG_IMAGE_WITH_ACTIVITY
    || $page_section_type==\App\Models\EBook\PageSection::$PAGE_SECTION_TYPE_GAME)
        <div class="form-group col-sm-6 col-lg-6 mb-3">
            {!! Form::label('iframe', __('EBook/page_sections.fields.iframe')) !!}

            {!! Form::textarea('iframe',null, array('placeholder' => '','class' => 'form-control','required'=>'')) !!}

        </div>
    @elseif($page_section_type==\App\Models\EBook\PageSection::$PAGE_SECTION_TYPE_QUIZ)
        <div class="form-group col-sm-6 col-lg-6 mb-3">
            {!! Form::label('quiz_id', __('EBook/page_sections.fields.quiz_id')) !!}

            {!! Form::select('quiz_id',\App\Models\EBook\Quiz::listsTranslations('title')->pluck('title','id')->toArray(),null, array('class' => 'form-control ','required'=>'')) !!}

        </div>
    @elseif($page_section_type==\App\Models\EBook\PageSection::$PAGE_SECTION_TYPE_SPEAK_LANGUAGE_ACTIVITY || $page_section_type==\App\Models\EBook\PageSection::$PAGE_SECTION_TYPE_LIST_TEXT_AUDIO_VIDEO )
        @include('admin.e-books.page_sections.form.'.$page_section_type,['page_section'=>isset($page_section)?$page_section:null ])
    @endif
    {{--End fields type--}}


    @if($page_section_type!=\App\Models\EBook\PageSection::$PAGE_SECTION_TYPE_TEXT)
        <div class="form-group col-sm-6 col-lg-6 mb-3">
            <!-- photo_file Field -->
            <div class="form-group col-sm-6">
                <h2 class="">{{__('EBook/page_sections.fields.photo_file')}}</h2>
                <div class="input-group">
                <span class="input-group-btn">
                <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary text-white lfm">
                <i class="fa fa-image"></i> {{trans('lang.choose')}}
                </a>
                </span>
                    {!! Form::text('photo_file', null, ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has('photo_file')?' is-invalid':'')  ]) !!}
                </div>
                <div id="holder" style="margin-top:15px;max-height:100px;"></div>
            </div>


            @if ($errors->has('photo_file'))
                <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('photo_file') }}</small>
         </span>
            @endif

        </div>

        <div class="form-group col-sm-6 col-lg-6 mb-3">

            {!! Form::label('image_direction', __('EBook/page_sections.fields.image_direction')) !!}

            {!! Form::select('image_direction',\App\Models\EBook\PageSection::getImageDirection(),null, array('class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}" )) !!}
            @if ($errors->has('image_direction'))
                <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('image_direction') }}</small>
         </span>
            @endif
        </div>
    @endif

    @if($page_section_type==\App\Models\EBook\PageSection::$PAGE_SECTION_TYPE_TEXT)
        <div class="form-group col-sm-6 col-lg-6 mb-3">
            {!! Form::label('font_name', __('EBook/page_sections.fields.font_name')) !!}

            {!! Form::text('font_name',null, array('placeholder' =>  __('EBook/page_sections.fields.font_name') ,'class' => 'form-control')) !!}

        </div>
        <div class="form-group col-sm-6 col-lg-6 mb-3">
            {!! Form::label('font_url', __('EBook/page_sections.fields.font_url')) !!}

            {!! Form::text('font_url',null, array('placeholder' =>  __('EBook/page_sections.fields.font_url') ,'class' => 'form-control')) !!}

        </div>
    @endif


    <div class="row mt-2">
        <!-- status Field -->
        <div class="form-group col-sm-12 mb-3">
            {!! Form::label('is_active', __('EBook/page_sections.fields.is_active')) !!}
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
            <a href="{{ route('e-books.page_sections.index',['book_page_id'=>request('book_page_id')]) }}" class="btn btn-warning">@lang('lang.cancel')</a>
        </div>
    </div>


</div>

@push('vendor-scripts')
    <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>

    <script>
        var route_prefix = "/admin/laravel-filemanager";
        $('#lfm').filemanager('image', {
            prefix: route_prefix
        });
    </script>
@endpush
