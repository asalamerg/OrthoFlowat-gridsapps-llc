<div class="row">


    <!-- title Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('title', __('articles.fields.title').'*') !!}
        {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title')?' is-invalid':'')  ]) !!}
        @if ($errors->has('title'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('title') }}</small>
         </span>
        @endif
    </div>

    <!-- article_category_id Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('article_category_id', __('articles.fields.article_category_id')) !!}
        {!! Form::select('article_category_id', \App\Models\ArticleCategory::listsTranslations('name')->pluck('name', 'id')->toArray(), null, ['class' => 'form-control default-select '. ($errors->has('article_category_id')?' is-invalid ':'')]) !!}
   <!-- \App\Models\ArticleCategory::article_category_translation()->all('name')->pluck('name', 'id')->toArray() -->
        @if ($errors->has('article_category_id'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('article_category_id') }}</small>

             </span>
        @endif
    </div>


    <!-- content Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('text', __('articles.fields.text')) !!}
        {!! Form::textarea('text', null, ['class' => 'form-control' . ($errors->has('text')?' is-invalid':'')  ]) !!}
        @if ($errors->has('text'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('text') }}</small>
         </span>
        @endif
    </div>

    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('articles.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
        </div>
    </div>

</div>
@push('css')
@endpush
@push('vendor-scripts')


@endpush
