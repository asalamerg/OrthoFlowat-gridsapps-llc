<div class="row">

    <!-- name Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('name', __('EBook/teachers.fields.name').'*') !!}
        {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name')?' is-invalid':'')  ]) !!}
        @if ($errors->has('name'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('name') }}</small>
         </span>
        @endif
    </div>

    <!-- speciality Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('speciality', __('EBook/teachers.fields.speciality')) !!}
        {!! Form::text('speciality', null, ['class' => 'form-control' . ($errors->has('name')?' is-invalid':'')  ]) !!}
        @if ($errors->has('speciality'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('speciality') }}</small>
         </span>
        @endif
    </div>

    <!-- bio Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('bio', __('EBook/teachers.fields.bio')) !!}
        {!! Form::textarea('bio', null, ['class' => 'form-control' . ($errors->has('bio')?' is-invalid':'')  ]) !!}
        @if ($errors->has('bio'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('bio') }}</small>
         </span>
        @endif
    </div>


    <!-- email Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('email', __('EBook/teachers.fields.email').'*') !!}

        {!! Form::email('email',null, array('class' => 'form-control','required'=>'required')) !!}
        @if ($errors->has('email'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('email') }}</small>

         </span>
        @endif

    </div>

    <!-- password Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('password', __('EBook/teachers.fields.password')) !!}

        {!! Form::password('password', array('class' => 'form-control')) !!}
        @if ($errors->has('password'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('password') }}</small>

         </span>
        @endif


    </div>


    <!-- mobile Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('mobile', __('EBook/teachers.fields.mobile')) !!}

        {!! Form::text('mobile',null, array('class' => 'form-control')) !!}
        @if ($errors->has('mobile'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('mobile') }}</small>

         </span>
        @endif

    </div>

    <!-- birth_date Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('birth_date', __('EBook/teachers.fields.birth_date')) !!}

        {!! Form::date('birth_date',null, array('class' => 'form-control')) !!}
        @if ($errors->has('established_date'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('established_date') }}</small>

         </span>
        @endif


    </div>


    <!-- gender Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('gender', __('EBook/teachers.fields.gender')) !!}
        {!! Form::select('gender',['male'=>trans('EBook/teachers.gender_type.male'),'female'=>trans('EBook/teachers.gender_type.female')],null, array('placeholder' => __('EBook/teachers.choose_gender'),'class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}" )) !!}
        @if ($errors->has('gender'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('gender') }}</small>

         </span>
        @endif

    </div>

    <!-- school_ids Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('school_ids', __('EBook/teachers.fields.schools')) !!}

        {!! Form::select('school_ids[]',\App\Models\EBook\School::listsTranslations('title')->pluck('title','id')->toArray(),(isset($teacher)?$teacher->schools->pluck('id')->toArray():null), array('id'=>'school_ids','onchange'=>"ajax_get_school_class_form(this.value)",'multiple'=>'multiple','class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}" )) !!}
        @if ($errors->has('school_ids'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('school_ids') }}</small>

         </span>
        @endif


    </div>

    <div class="form-group col-sm-6 col-lg-6 mb-3" id="school_class_div">

        @if(isset($teacher))

            @foreach($teacher->schools as $school)
                    <?php
                    $school_classes = DB::table('school_class_teacher')->where([
                        'teacher_id' => $teacher->id,
                        'school_id' => $school->id
                    ])->pluck('school_class_id')->toArray();

                    ?>
                <div class="form-group col-sm-6 col-lg-6 mb-3">

                    {!! Form::label('school_classes_ids', $school->title .'( '.trans('EBook/school_classes.plural').' )') !!}

                    {!! Form::select('school_classes_ids['.$school->id.'][]',\App\Models\EBook\SchoolClass::listsTranslations('title')->pluck('title','id')->toArray(),$school_classes, array('placeholder' => '','multiple'=>'multiple','class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}" )) !!}
                    @if ($errors->has('school_classes_ids['.$school->id.']'))
                        <span class="invalid-feedback">
                         <small class="text-danger">{{ $errors->first('school_classes_ids['.$school->id.']') }}</small>

                    </span>
                    @endif


                </div>
            @endforeach
        @endif
    </div>


    <!-- country_id Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('country_id', __('EBook/teachers.fields.country_id')) !!}

        {!! Form::select('country_id',\App\Models\EBook\Country::listsTranslations('title')->pluck('title','id')->toArray(),null, array(/*'onchange'=>"ajax_get_cities(this.value)",*/'placeholder' => __('EBook/teachers.choose_country'),'class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}"  )) !!}
        @if ($errors->has('country_id'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('country_id') }}</small>

         </span>
        @endif


    </div>

    <!-- city Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('city_id', __('EBook/teachers.fields.city_id')) !!}

        {!! Form::select('city_id',\App\Models\EBook\City::listsTranslations('title')->pluck('title','id')->toArray(),null, array('id'=>'city_id','placeholder' => __('EBook/teachers.choose_city'),'class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}")) !!}
        @if ($errors->has('city_id'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('city_id') }}</small>

         </span>
        @endif
    </div>

</div>

<?php
$social_media = isset($teacher) ? json_decode($teacher->social_media, true) : null;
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
    <h2 class="">{{__('EBook/teachers.fields.photo_file')}}</h2>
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

<!-- cv_file Field -->
<div class="form-group col-sm-6">
    <h2 class="">{{__('EBook/teachers.fields.cv_file')}}</h2>
    <div class="input-group">
                <span class="input-group-btn">
                <a id="lfm-cv_file" data-input="thumbnail-cv_file" data-preview="holder-cv_file"
                   class="btn btn-primary text-white lfm">
                <i class="fa fa-image"></i> {{trans('lang.choose')}}
                </a>
                </span>
        {!! Form::text('cv_file', null, ['hidden'=>'hidden', 'id'=>'thumbnail-cv_file','class' => 'form-control' . ($errors->has('cv_file')?' is-invalid':'')  ]) !!}
    </div>
    <div id="holder-cv_file" style="margin-top:15px;max-height:100px;"></div>
</div>


<div class="row mt-2">
    <!-- status Field -->
    <div class="form-group col-sm-12 mb-3">
        {!! Form::label('is_active', __('EBook/teachers.fields.is_active')) !!}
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
        <a href="{{ route('e-books.teachers.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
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
                url: '{{ url('admin/crm/cities/ajax_get_city')}}/' + country_id,
                success: function (response) {
                    jQuery('#city_id').html(response);
                    $('#city_id').val(null).trigger('change');
                }
            });
        }

        @if(isset($teacher))
        function ajax_get_school_class_form() {
            console.log($('#school_ids').val());
            $.ajax({
                url: '{{ route('e-books.teachers.ajax_school_class_form')}}',
                data: {'school_ids': $('#school_ids').val()},
                success: function (response) {
                    jQuery('#school_class_div').html(response);
                    $('#school_class_div .select2').select2({
                        'ui-jp': "select2",
                        'ui-options': "{theme: 'bootstrap'}",
                        class: "form-control select2 select2-hidden-accessible",
                    });

                }
            });


        }
        @endif

    </script>

@endpush
