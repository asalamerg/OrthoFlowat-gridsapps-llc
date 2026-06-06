<div class="row">


    <!-- title Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('title', __('galleries.fields.title').'*') !!}
        {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title')?' is-invalid':'')  ]) !!}
        @if ($errors->has('title'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('title') }}</small>
         </span>
        @endif
    </div>

    <!-- category Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('category', __('galleries.fields.category')) !!}
        {!! Form::select('gallery_category_id', \App\Models\GallaryCategory::listsTranslations('name')->pluck('name', 'id')->toArray(), null, ['class' => 'form-control default-select '. ($errors->has('category')?' is-invalid ':'')]) !!}
   <!--  [\App\Models\GalleryCategory::all('name')->pluck('name', 'id')->toArray()], -->
        @if ($errors->has('category'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('category') }}</small>

             </span>
        @endif
    </div>

    <!-- description Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('description', __('galleries.fields.description')) !!}
        {!! Form::textarea('description', null, ['class' => 'form-control' . ($errors->has('description')?' is-invalid':'')  ]) !!}
        @if ($errors->has('description'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('description') }}</small>
         </span>
        @endif
    </div>

    <!-- image Field -->
    <div class="form-group col-sm-6">
        <h2 class="">{{trans('lang.choose_image')}}</h2>
        <div class="input-group">
                <span class="input-group-btn">
                <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary text-white lfm">
                <i class="fa fa-image"></i> {{trans('lang.choose')}}
                </a>
                </span>
                {!! Form::text('image', null, ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has('image')?' is-invalid':'')  ]) !!}
            </div>
            <div id="holder" style="margin-top:15px;max-height:100px;"></div>
    </div>

    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('galleries.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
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
