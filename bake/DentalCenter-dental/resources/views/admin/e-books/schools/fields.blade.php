<div class="row">

    <!-- title Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('title', __('EBook/schools.fields.title').'*') !!}
        {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title')?' is-invalid':'')  ]) !!}
        @if ($errors->has('title'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('title') }}</small>
         </span>
        @endif
    </div>

    <!-- address Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('address', __('EBook/schools.fields.address').'*') !!}
        {!! Form::text('address', null, ['class' => 'form-control' . ($errors->has('address')?' is-invalid':'')  ]) !!}
        @if ($errors->has('address'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('address') }}</small>
         </span>
        @endif
    </div>

    <!-- description Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('description', __('EBook/schools.fields.description')) !!}
        {!! Form::textarea('description', null, ['class' => 'form-control' . ($errors->has('description')?' is-invalid':'')  ]) !!}
        @if ($errors->has('description'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('description') }}</small>
         </span>
        @endif
    </div>

    <!-- bio Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('bio', __('EBook/schools.fields.bio')) !!}
        {!! Form::textarea('bio', null, ['class' => 'form-control' . ($errors->has('bio')?' is-invalid':'')  ]) !!}
        @if ($errors->has('bio'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('bio') }}</small>
         </span>
        @endif
    </div>



    <!-- email Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('email', __('EBook/schools.fields.email').'*') !!}

        {!! Form::email('email',null, array('class' => 'form-control','required'=>'required')) !!}
        @if ($errors->has('email'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('email') }}</small>

         </span>
        @endif

    </div>

    <!-- password Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('password', __('EBook/schools.fields.password')) !!}

        {!! Form::password('password', array('class' => 'form-control')) !!}
        @if ($errors->has('password'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('password') }}</small>

         </span>
        @endif


    </div>

    <!-- link Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('link', __('EBook/schools.fields.link')) !!}

        {!! Form::url('link',null, array('class' => 'form-control','required'=>'required')) !!}
        @if ($errors->has('link'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('link') }}</small>

         </span>
        @endif

    </div>

    <!-- phone Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('phone', __('EBook/schools.fields.phone')) !!}

        {!! Form::text('phone',null, array('class' => 'form-control','required'=>'required')) !!}
        @if ($errors->has('phone'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('phone') }}</small>

         </span>
        @endif


    </div>

    <!-- mobile Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('mobile', __('EBook/schools.fields.mobile')) !!}

        {!! Form::text('mobile',null, array('class' => 'form-control')) !!}
        @if ($errors->has('mobile'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('mobile') }}</small>

         </span>
        @endif

    </div>

    <!-- established_date Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('established_date', __('EBook/schools.fields.established_date')) !!}

        {!! Form::date('established_date',null, array('class' => 'form-control')) !!}
        @if ($errors->has('established_date'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('established_date') }}</small>

         </span>
        @endif


    </div>

    <!-- latitude Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('latitude', __('EBook/schools.fields.latitude')) !!}

        {!! Form::text('latitude',null, array('id'=>'latitude','class' => 'form-control','required'=>'required')) !!}
        @if ($errors->has('latitude'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('latitude') }}</small>

         </span>
        @endif

    </div>

    <!-- longitude Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('longitude', __('EBook/schools.fields.longitude')) !!}

        {!! Form::text('longitude',null, array('id'=>'longitude','class' => 'form-control','required'=>'required')) !!}
        @if ($errors->has('longitude'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('longitude') }}</small>

         </span>
        @endif

    </div>

    <div class="form-group col-sm-12 col-lg-12 mb-3">
        <div style="height: 500px" id="map"></div>
    </div>

    <!-- gender_type Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('gender_type', __('EBook/schools.fields.gender_type')) !!}
        {!! Form::select('gender_type',['male'=>trans('EBook/schools.gender_type.male'),'female'=>trans('EBook/schools.gender_type.female'),'both'=>trans('EBook/schools.gender_type.both')],null, array('placeholder' => __('EBook/schools.choose_gender'),'class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}" )) !!}
        @if ($errors->has('gender_type'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('gender_type') }}</small>

         </span>
        @endif

    </div>

    <!-- levels Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('levels', __('EBook/schools.fields.levels')) !!}

        {!! Form::select('level_ids[]',\App\Models\EBook\Level::listsTranslations('title')->pluck('title','id')->toArray(),(isset($school)?$school->levels->pluck('id')->toArray():null), array('placeholder' => __('backend.choose_level'),'multiple'=>'multiple','class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}" )) !!}
        @if ($errors->has('level_ids'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('level_ids') }}</small>

         </span>
        @endif


    </div>

    <!-- levels Field -->
    {{--    <div class="form-group col-sm-6 col-lg-6 mb-3">--}}
    {{--        --}}
    {{--            {!! Form::label('school_peculiarities', __('EBook/schools.fields.school_peculiarities')) !!}--}}

    {{--            {!! Form::select('school_privacy_ids[]',\App\Models\EBook\SchoolPrivacy::listsTranslations('title')->pluck('title','id')->toArray(),(isset($school)?$school->school_peculiarities->pluck('id')->toArray():null), array('placeholder' => __('backend.choose_school_privacy'),'multiple'=>'multiple','class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}" )) !!}--}}
    {{--            @if ($errors->has('school_privacy_ids'))--}}
    {{--                <span class="invalid-feedback">--}}
    {{--              <small class="text-danger">{{ $errors->first('school_privacy_ids') }}</small>--}}

    {{--         </span>--}}
    {{--            @endif--}}
    {{--      --}}

    {{--    </div>--}}

    <!-- country Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('country_id', __('EBook/schools.fields.country_id')) !!}

        {!! Form::select('country_id',\App\Models\EBook\Country::listsTranslations('title')->pluck('title','id')->toArray(),null, array(/*'onchange'=>"ajax_get_cities(this.value)",*/'placeholder' => __('EBook/schools.choose_country'),'class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}"  )) !!}
        @if ($errors->has('country_id'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('country_id') }}</small>

         </span>
        @endif


    </div>

    <!-- city Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('city_id', __('EBook/schools.fields.city_id')) !!}

        {!! Form::select('city_id',\App\Models\EBook\City::listsTranslations('title')->pluck('title','id')->toArray(),null, array('id'=>'city_id','placeholder' => __('EBook/schools.choose_city'),'class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}")) !!}
        @if ($errors->has('city_id'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('city_id') }}</small>

         </span>
        @endif
    </div>

</div>

<?php
$social_media = isset($school) ? json_decode($school->social_media, true) : null;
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
    <h2 class="">{{__('EBook/schools.fields.photo_file')}}</h2>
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
        {!! Form::label('is_active', __('EBook/schools.fields.is_active')) !!}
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
        <a href="{{ route('e-books.schools.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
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
    </script>

    <!-- Async script executes immediately and must be after any DOM elements used in callback. -->
    <script
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBlEtPOpBPVNDAX4qH2880d4hA20iKOOpI&callback=initMap&v=weekly&channel=2"
        async
    ></script>

    <script>
        function initMap() {
            const myLatlng = {lat: 24.774265, lng: 46.738586};
            const map = new google.maps.Map(document.getElementById("map"), {
                zoom: 4,
                center: myLatlng,
            });
            // Create the initial InfoWindow.
            let infoWindow = new google.maps.InfoWindow({
                content: "حدد المنطقة التي تريدها",
                position: myLatlng,
            });

            infoWindow.open(map);
            // Configure the click listener.
            map.addListener("click", (mapsMouseEvent) => {
                // Close the current InfoWindow.
                infoWindow.close();
                // Create a new InfoWindow.
                infoWindow = new google.maps.InfoWindow({
                    position: mapsMouseEvent.latLng,
                });
                infoWindow.setContent(
                    JSON.stringify(mapsMouseEvent.latLng.toJSON(), null, 2)
                );
                infoWindow.open(map);
                document.getElementById('latitude').value = mapsMouseEvent.latLng.toJSON()['lat'];
                document.getElementById('longitude').value = mapsMouseEvent.latLng.toJSON()['lng'];

            });
        }
    </script>
@endpush
