<div class="form-group col-sm-6 col-lg-6 mb-3">
    {!! Form::label('title', __('EBook/answers.title').'*') !!}
    {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title')?' is-invalid':'')  ]) !!}
    @if ($errors->has('title'))
        <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('title') }}</small>
         </span>
    @endif
</div>


<!-- 'bootstrap / Toggle Switch is_correct Field' -->
<div class="row mt-2">
    <!-- status Field -->
    <div class="form-group col-sm-12 mb-3">
        {!! Form::label('is_correct', __('EBook/answers.is_correct')) !!}
        <div class="custom-control custom-switch custom-control-inline">
            {!! Form::hidden("is_correct", 0) !!}
            {!! Form::checkbox("is_correct", 1, null,  ['id'=>"customSwitch2",'class' => 'custom-control-input']) !!}
            <label class="custom-control-label" for="customSwitch2"></label>
        </div>
        @if ($errors->has("is_correct"))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first("is_correct") }}</small>

             </span>
        @endif
    </div>

</div>

