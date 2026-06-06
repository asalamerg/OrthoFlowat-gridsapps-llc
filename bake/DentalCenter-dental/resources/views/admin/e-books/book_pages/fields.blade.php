<div class="row">

    <!-- title Field -->
    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('title', __('EBook/book_pages.fields.title').'*') !!}
        {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title')?' is-invalid':'')  ]) !!}
        @if ($errors->has('title'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('title') }}</small>
         </span>
        @endif
    </div>

    <!-- description Field -->
    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('description', __('EBook/book_pages.fields.description')) !!}
        {!! Form::textarea('description', null, ['class' => 'form-control' . ($errors->has('description')?' is-invalid':'')  ]) !!}
        @if ($errors->has('description'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('description') }}</small>
         </span>
        @endif
    </div>

    <div class="form-group col-sm-6 col-lg-6 mb-3" hidden="">

        {!! Form::label('lesson_id', __('EBook/book_pages.fields.lesson_id')) !!}

        {!! Form::select('lesson_id',\App\Models\EBook\Lesson::listsTranslations('title')->pluck('title','id')->toArray(),request('lesson_id'), array('placeholder' => __('EBook/book_pages.choose_lesson'),'class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}" )) !!}
        @if ($errors->has('lesson_id'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('lesson_id') }}</small>
         </span>
        @endif
    </div>

    <!-- page_index Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('page_index', __('EBook/book_pages.fields.page_index')) !!}
        {!! Form::number('page_index', null, ['min'=>1,'required'=>'required','class' => 'form-control' . ($errors->has('page_index')?' is-invalid':'')  ]) !!}
        @if ($errors->has('page_index'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('page_index') }}</small>
         </span>
        @endif
    </div>

    <!-- sort Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('sort', __('EBook/book_pages.fields.sort')) !!}
        {!! Form::number('sort', null, ['min'=>1,'required'=>'required','class' => 'form-control' . ($errors->has('sort')?' is-invalid':'')  ]) !!}
        @if ($errors->has('sort'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('sort') }}</small>
         </span>
        @endif
    </div>
    <!-- logo_file Field -->
    <div class="form-group col-sm-6">
        <h2 class="">{{__('EBook/book_pages.fields.photo_file')}}</h2>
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


    <div class="row mt-2">
        <!-- status Field -->
        <div class="form-group col-sm-12 mb-3">
            {!! Form::label('is_active', __('EBook/book_pages.fields.is_active')) !!}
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
            <a href="{{ route('e-books.book_pages.index',['lesson_id'=>request('lesson_id')]) }}" class="btn btn-warning">@lang('lang.cancel')</a>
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

    </script>



@endpush
