
<!-- {{$key}} Field -->
<div class="form-group col-sm-6">
    <h2 class="">{{trans($title)}}</h2>
    <div class="input-group">
                    <span class="input-group-btn">
                    <a id="lfm-{{$key}}" data-input="thumbnail-{{$key}}" data-preview="holder-{{$key}}" class="btn btn-primary text-white lfm">
                    <i class="fa fa-file"></i> {{trans('lang.choose')}}
                    </a>
                    </span>
        {!! Form::text($key, null, ['hidden'=>'hidden', 'id'=>'thumbnail-'.$key,'class' => 'form-control' . ($errors->has($key)?' is-invalid':'')  ]) !!}
    </div>
    <div id="holder-{{$key}}" style="margin-top:15px;max-height:100px;"></div>
</div>

@push('vendor-scripts')
    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>

    <script>

        var route_prefix = "/admin/laravel-filemanager";
        $('#lfm-{{$key}}').filemanager('{{$type}}', {prefix: route_prefix});
    </script>

@endpush
