 <div class="row">

    <div class="col-sm-12">
        <div class="row">
            <!-- name Field -->
            <div class="form-group col-sm-6   mb-3">
                {!! Form::label('name', __('consultants.fields.name').'*') !!}
                {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name')?' is-invalid':'')  ]) !!}
                @if ($errors->has('name'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('name') }}</small>
             </span>
                @endif
            </div>

            <div class="form-group col-sm-6   mb-3">
                {!! Form::label('email', __('consultants.fields.email').'*') !!}
                {!! Form::text('email', null, ['class' => 'form-control' . ($errors->has('email')?' is-invalid':'')  ]) !!}
                @if ($errors->has('email'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('email') }}</small>
             </span>
                @endif
            </div>
            <div class="form-group col-sm-6   mb-3">
                {!! Form::label('phone', __('consultants.fields.phone').'*') !!}
                {!! Form::text('phone', null, ['class' => 'form-control' . ($errors->has('phone')?' is-invalid':'')  ]) !!}
                @if ($errors->has('phone'))
                    <span class="invalid-feedback">
                  <small class="text-danger">{{ $errors->first('phone') }}</small>
             </span>
                @endif
            </div>


            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('status', __('consultants.fields.status')) !!}
                <div class="custom-control custom-switch custom-control-inline">
                    {!! Form::hidden('status', 0) !!}
                    {!! Form::checkbox('status', 1, null,  ['id'=>"customSwitch2",'class' => 'custom-control-input']) !!}
                    <label class="custom-control-label" for="customSwitch2"></label>
                </div>
                @if ($errors->has('status'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('status') }}</small>

                     </span>
                @endif
            </div>


            <!-- Submit Field -->
            <div class="form-group col-sm-12 col-lg-12">
                <div class="btn-showcase">
                    {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
                    <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
                    <a href="{{ route('consultants.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
                </div>
            </div>

        </div>
    </div>



</div>
@push('css')
    <!-- Start inputTags -->
    <link rel="stylesheet" href="{{asset('assets/css/inputTags.css')}}"/>
    <!-- End inputTags -->
@endpush
@push('vendor-scripts')


    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>


    <script>
        var route_prefix = "/admin/laravel-filemanager";


    </script>




@endpush
