<div class="row">


    <!-- title Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('title', __('donations.fields.title').'*') !!}
        {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title')?' is-invalid':'')  ]) !!}
        @if ($errors->has('title'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('title') }}</small>
         </span>
        @endif
    </div>


    <!-- goal_amount Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('goal_amount', __('donations.fields.goal_amount')) !!}
        {!! Form::number('goal_amount', null, ['step'=>'0.01','class' => 'form-control' . ($errors->has('goal_amount')?' is-invalid':'')  ]) !!}
        @if ($errors->has('goal_amount'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('goal_amount') }}</small>
         </span>
        @endif
    </div>


    <!-- minimum_amount Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('minimum_amount', __('donations.fields.minimum_amount')) !!}
        {!! Form::number('minimum_amount', null, ['step'=>'0.01','class' => 'form-control' . ($errors->has('minimum_amount')?' is-invalid':'')  ]) !!}
        @if ($errors->has('minimum_amount'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('minimum_amount') }}</small>
         </span>
        @endif
    </div>


    <!-- custom_amount Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('custom_amount', __('donations.fields.custom_amount')) !!}
        {!! Form::number('custom_amount', null, ['step'=>'0.01','class' => 'form-control' . ($errors->has('custom_amount')?' is-invalid':'')  ]) !!}
        @if ($errors->has('custom_amount'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('custom_amount') }}</small>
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


    <!-- content Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('content', __('donations.fields.content')) !!}
        {!! Form::textarea('content', null, ['class' => 'form-control' . ($errors->has('content')?' is-invalid':'')  ]) !!}
        @if ($errors->has('content'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('content') }}</small>
         </span>
        @endif
    </div>

    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('donations.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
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
