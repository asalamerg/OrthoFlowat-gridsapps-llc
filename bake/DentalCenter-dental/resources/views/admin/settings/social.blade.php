<div class="row">

    <!-- Social Media Field -->
    @foreach(getSocialMedia() as $key=>$social)
        <div class="form-group col-sm-12 col-lg-6 mb-3">
            {!! Form::label($key, $social['title'].':') !!}
            {!! Form::text($key, $social['url'], ['class' => 'form-control' . ($errors->has($key)?' is-invalid':'')  ]) !!}

            @if ($errors->has($key))
                <span class="invalid-feedback">

            <small class="text-danger">{{ $errors->first($key) }}</small>

       </span>
            @endif
        </div>
    @endforeach
</div>
