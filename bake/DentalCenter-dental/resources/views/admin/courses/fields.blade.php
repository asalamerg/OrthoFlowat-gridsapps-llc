<div class="row">


    <!-- title Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('title', __('courses.fields.title').'*') !!}
        {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title')?' is-invalid':'')  ]) !!}
        @if ($errors->has('title'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('title') }}</small>
         </span>
        @endif
    </div>


    <!-- course_duration Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('course_duration', __('courses.fields.course_duration')) !!}
        {!! Form::text('course_duration', null, ['class' => 'form-control' . ($errors->has('course_duration')?' is-invalid':'')  ]) !!}
        @if ($errors->has('course_duration'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('course_duration') }}</small>
         </span>
        @endif
    </div>


    <!-- course_video Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('course_video', __('courses.fields.course_video')) !!}
        {!! Form::text('course_video', null,  ['class' => 'form-control' . ($errors->has('course_video')?' is-invalid':'') , 'placeholder' => 'Enter course video link' ]) !!}
        @if ($errors->has('course_video'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('course_video') }}</small>
         </span>
        @endif
    </div>

    <!-- current_price Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('current_price', __('courses.fields.current_price')) !!}
        {!! Form::number('current_price', null, ['class' => 'form-control' . ($errors->has('current_price')?' is-invalid':'')  ]) !!}
        @if ($errors->has('current_price'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('current_price') }}</small>
         </span>
        @endif
    </div>

    <!-- previous_price Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('previous_price', __('courses.fields.previous_price')) !!}
        {!! Form::number('previous_price', null, ['class' => 'form-control' . ($errors->has('previous_price')?' is-invalid':'')  ]) !!}
        @if ($errors->has('previous_price'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('previous_price') }}</small>
         </span>
        @endif
    </div>


    <!-- course_category_id Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('course_category_id', __('courses.fields.course_category_id')) !!}
        {!! Form::select('course_category_id', \App\Models\CourseCategory::listsTranslations('name')->pluck('name', 'id')->toArray(), null, ['class' => 'form-control default-select '. ($errors->has('course_category_id')?' is-invalid ':'')]) !!}
        @if ($errors->has('course_category_id'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('course_category_id') }}</small>

             </span>
        @endif
    </div>


    <!-- instructor_name Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('instructor_name', __('courses.fields.instructor_name')) !!}
        {!! Form::text('instructor_name', null, ['class' => 'form-control' . ($errors->has('instructor_name')?' is-invalid':'')  ]) !!}
        @if ($errors->has('instructor_name'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('instructor_name') }}</small>
         </span>
        @endif
    </div>



    <!-- instructor_occupation Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('instructor_occupation', __('courses.fields.instructor_occupation')) !!}
        {!! Form::text('instructor_occupation', null, ['class' => 'form-control' . ($errors->has('instructor_occupation')?' is-invalid':'')  ]) !!}
        @if ($errors->has('instructor_occupation'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('instructor_occupation') }}</small>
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

    <!-- instructor_details Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('instructor_details', __('courses.fields.instructor_details')) !!}
        {!! Form::textarea('instructor_details', null, ['class' => 'form-control' . ($errors->has('instructor_details')?' is-invalid':'')  ]) !!}
        @if ($errors->has('instructor_details'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('instructor_details') }}</small>
         </span>
        @endif
    </div>

    <!-- summary Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('summary', __('courses.fields.summary')) !!}
        {!! Form::textarea('summary', null, ['class' => 'form-control' . ($errors->has('summary')?' is-invalid':'')  ]) !!}
        @if ($errors->has('summary'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('summary') }}</small>
         </span>
        @endif
    </div>


    <!-- overview Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('overview', __('courses.fields.overview')) !!}
        {!! Form::textarea('overview', null, ['class' => 'form-control' . ($errors->has('overview')?' is-invalid':'')  ]) !!}
        @if ($errors->has('overview'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('overview') }}</small>
         </span>
        @endif
    </div>


    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('courses.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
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
