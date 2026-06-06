<div class="row">


    <!-- name Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('name', __('languages.fields.name').'*') !!}
        {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name')?' is-invalid':'')  ]) !!}
        @if ($errors->has('name'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('name') }}</small>
         </span>
        @endif
    </div>

    <!-- Key Field -->
    <div class="form-group col-sm-12 col-lg-6 mb-3">
        {!! Form::label('key', __('languages.fields.key').':') !!}
        @php
            $languages= LaravelLocalization::getSupportedLocales();

        @endphp
        <select class="form-control selectpicker mb-2 mb-md-0" id="key" name="key" data-live-search="true">

            @foreach($languages as $key=>$lang)



                <option value="{{$key}}" @if(isset($language) && $language->key == $key) selected @endif
                data-content="<div class=''><span>{{$key}}</span></div>">{{$key}}</option>



            @endforeach
        </select>
    </div>

    <!-- abbr Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('abbr', __('languages.fields.abbr')) !!}
        {!! Form::text('abbr', null, ['class' => 'form-control' . ($errors->has('abbr')?' is-invalid':'')  ]) !!}
        @if ($errors->has('abbr'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('abbr') }}</small>
         </span>
        @endif
    </div>

    <!-- direction Field -->
    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('direction', __('languages.fields.direction').':') !!}
        {!! Form::select('direction', \App\Models\Language::getDirectionTypes(), null, ['class' => 'form-control default-select '. ($errors->has('direction')?' is-invalid ':'')]) !!}

        @if ($errors->has('direction'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('direction') }}</small>

             </span>
        @endif
    </div>

    <!-- status Field -->
    <div class="form-group col-sm-12 mb-3">
        {!! Form::label('status', __('sliders.fields.status')) !!}
        <div class="custom-control custom-switch custom-control-inline">
            {!! Form::hidden('is_active', 0) !!}
            {!! Form::checkbox('is_active', 1, null,  ['id'=>"customSwitch2",'class' => 'custom-control-input']) !!}
            <label class="custom-control-label" for="customSwitch2"></label>
        </div>
        @if ($errors->has('status'))
            <span class="invalid-feedback">
                    <small class="text-danger">{{ $errors->first('is_active') }}</small>

                 </span>
        @endif
    </div>



    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('languages.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
        </div>
    </div>

</div>
@push('css')
@endpush
@push('vendor-scripts')


@endpush
