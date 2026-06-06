
<div class="row">


    @include('admin.e-books.answers.answer_type_form.'.$question->question_type)
    <input hidden name="question_id" value="{{request('question_id')}}">

    <!-- answer_order Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('answer_order', __('EBook/answers.fields.answer_order')) !!}
        {!! Form::number('answer_order', null, ['class' => 'form-control' . ($errors->has('answer_order')?' is-invalid':'')  ]) !!}
        @if ($errors->has('answer_order'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('answer_order') }}</small>
         </span>
        @endif
    </div>

    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('e-books.answers.index',['question_id'=>request('question_id'),'parent_id'=>request('parent_id')]) }}" class="btn btn-warning">@lang('lang.cancel')</a>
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
