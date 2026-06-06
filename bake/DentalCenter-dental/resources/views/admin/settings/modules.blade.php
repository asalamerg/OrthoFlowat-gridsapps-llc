<div class="row px-5 mx-5">
    <!-- modules Media Field -->
    @foreach(get_all_modules() as $key=>$module)

        <!-- status Field -->
            <div class="form-group col-sm-12 col-lg-12 d-flex justify-content-between align-items-baseline">
                {!! Form::label("{$key}_module_status", $module) !!}
                <div class="custom-control custom-switch custom-control-inline">
                    {!! Form::hidden("{$key}_module_status", 0) !!}
                    {!! Form::checkbox("{$key}_module_status", 1, setting("{$key}_module_status"),  ['id'=>"customSwitch$key",'class' => 'custom-control-input']) !!}
                    <label class="custom-control-label" for="customSwitch{{$key}}"></label>
                </div>
                @if ($errors->has("{$key}_module_status"))
                    <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first("{$key}_module_status") }}</small>

             </span>
                @endif
            </div>

    @endforeach

</div>
