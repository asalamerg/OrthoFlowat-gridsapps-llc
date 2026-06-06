<div class="row">

    <!-- name Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('name', __('EBook/students.fields.name').'*') !!}
        {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name')?' is-invalid':'')  ]) !!}
        @if ($errors->has('name'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('name') }}</small>
         </span>
        @endif
    </div>
    <!-- username Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('username', __('EBook/students.fields.username').'*') !!}
        {!! Form::text('username', null, ['class' => 'form-control' . ($errors->has('username')?' is-invalid':'')  ]) !!}
        @if ($errors->has('username'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('username') }}</small>
         </span>
        @endif
    </div>

    <!-- email Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('email', __('EBook/students.fields.email').'*') !!}

        {!! Form::email('email',null, array('class' => 'form-control','required'=>'required')) !!}
        @if ($errors->has('email'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('email') }}</small>

         </span>
        @endif

    </div>

    <!-- password Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('password', __('EBook/students.fields.password')) !!}

        {!! Form::password('password', array('class' => 'form-control')) !!}
        @if ($errors->has('password'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('password') }}</small>

         </span>
        @endif


    </div>


    <!-- phone Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('phone', __('EBook/students.fields.phone')) !!}

        {!! Form::text('phone',null, array('class' => 'form-control')) !!}
        @if ($errors->has('phone'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('phone') }}</small>

         </span>
        @endif

    </div>

    <!-- mobile Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('mobile', __('EBook/students.fields.mobile')) !!}

        {!! Form::text('mobile',null, array('class' => 'form-control')) !!}
        @if ($errors->has('mobile'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('mobile') }}</small>

         </span>
        @endif

    </div>

    <!-- birth_date Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('birth_date', __('EBook/students.fields.birth_date')) !!}

        {!! Form::date('birth_date',null, array('class' => 'form-control')) !!}
        @if ($errors->has('established_date'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('established_date') }}</small>

         </span>
        @endif


    </div>


    <!-- gender Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('gender', __('EBook/students.fields.gender')) !!}
        {!! Form::select('gender',['male'=>trans('EBook/students.gender_type.male'),'female'=>trans('EBook/students.gender_type.female')],null, array('placeholder' => __('EBook/students.choose_gender'),'class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}" )) !!}
        @if ($errors->has('gender'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('gender') }}</small>

         </span>
        @endif

    </div>


    <!-- semester Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('semester_id', __('EBook/students.fields.semester_id')) !!}

        {!! Form::select('semester_id',\App\Models\EBook\Semester::listsTranslations('title')->pluck('title','id')->toArray(),null, array('class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}"  )) !!}
        @if ($errors->has('semester_id'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('semester_id') }}</small>

         </span>
        @endif


    </div>

    <!-- level Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('level_id', __('EBook/students.fields.level_id')) !!}

        {!! Form::select('level_id',\App\Models\EBook\Level::listsTranslations('title')->pluck('title','id')->toArray(),null, array('onchange'=>"ajax_get_school_classes(this.value)",'class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}"  )) !!}
        @if ($errors->has('level_id'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('level_id') }}</small>

         </span>
        @endif


    </div>

    <!-- school_class Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('school_class_id', __('EBook/students.fields.school_class_id')) !!}

        {!! Form::select('school_class_id',\App\Models\EBook\SchoolClass::listsTranslations('title')->pluck('title','id')->toArray(),null, array('id'=>'school_class_id','class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}"  )) !!}
        @if ($errors->has('school_class_id'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('school_class_id') }}</small>

         </span>
        @endif


    </div>


    <!-- country_id Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('country_id', __('EBook/students.fields.country_id')) !!}

        {!! Form::select('country_id',\App\Models\EBook\Country::listsTranslations('title')->pluck('title','id')->toArray(),null, array(/*'onchange'=>"ajax_get_cities(this.value)",*/'placeholder' => __('EBook/students.choose_country'),'class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}"  )) !!}
        @if ($errors->has('country_id'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('country_id') }}</small>

         </span>
        @endif


    </div>

    <!-- city Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('city_id', __('EBook/students.fields.city_id')) !!}

        {!! Form::select('city_id',\App\Models\EBook\City::listsTranslations('title')->pluck('title','id')->toArray(),null, array('id'=>'city_id','placeholder' => __('EBook/students.choose_city'),'class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}")) !!}
        @if ($errors->has('city_id'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('city_id') }}</small>

         </span>
        @endif
    </div>

</div>

<?php
$social_media = isset($student) ? json_decode($student->social_media, true) : null;
?>
{{--@foreach(getSocialMediaEbook($social_media) as $key=>$social)--}}
{{--    <div class="form-group col-sm-6 col-lg-6 mb-3">--}}

{{--        <label--}}
{{--            class=" form-control-label">{!!  $social['title']!!}--}}
{{--            <span class="label light text-dark lang-label">--}}
{{--                <i class="{{$social['icon']}}"></i>--}}
{{--            </span>--}}
{{--        </label>--}}
{{--        {!! Form::url('social_media['.$key.']',$social['url'], array('class' => 'form-control')) !!}--}}
{{--        @if ($errors->has('social_media['.$key.']'))--}}
{{--            <span class="invalid-feedback">--}}
{{--              <small class="text-danger">{{ $errors->first('social_media['.$key.']') }}</small>--}}

{{--         </span>--}}
{{--        @endif--}}

{{--    </div>--}}
{{--@endforeach--}}



<!-- logo_file Field -->
<div class="form-group col-sm-6">
    <h2 class="">{{__('EBook/students.fields.photo_file')}}</h2>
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
        {!! Form::label('is_active', __('EBook/students.fields.is_active')) !!}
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
        <a href="{{ route('e-books.students.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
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
        $('#lfm-cv_file').filemanager('image', {prefix: route_prefix});

    </script>

    <script type="text/javascript">

        function ajax_get_cities(country_id) {
            console.log(country_id);
            $.ajax({
                url: '{{ url('admin/e-books/cities/ajax_get_city')}}/' + country_id,
                success: function (response) {
                    jQuery('#city_id').html(response);
                    $('#city_id').val(null).trigger('change');
                }
            });
        }

        function ajax_get_school_classes(level_id) {
            console.log(level_id);
            $.ajax({
                url: '{{ url('admin/e-books/school_classes/ajax_get_school_classes')}}/' + level_id,
                success: function (response) {
                    jQuery('#school_class_id').html(response);
                    $('#school_class_id').val(null).trigger('change');
                }
            });
        }
    </script>

@endpush
