<div class="row">

    <!-- title Field -->
    <div class="form-group  col-sm-12 col-lg-12 mb-3">
        {!! Form::label('title', __('EBook/quizzes.fields.title') . '*') !!}
        {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title') ? ' is-invalid' : '')]) !!}
        @if ($errors->has('title'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('title') }}</small>
            </span>
        @endif
    </div>

    <!-- description Field -->
    <div class="form-group  col-sm-12 col-lg-12 mb-3">
        {!! Form::label('description', __('EBook/quizzes.fields.description')) !!}
        {!! Form::textarea('description', null, ['class' => 'form-control' . ($errors->has('description') ? ' is-invalid' : '')]) !!}
        @if ($errors->has('description'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('description') }}</small>
            </span>
        @endif
    </div>

    <!-- per_q_mark Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('per_q_mark', __('EBook/quizzes.fields.per_q_mark')) !!}
        {!! Form::number('per_q_mark', null, ['min' => 1, 'class' => 'form-control' . ($errors->has('per_q_mark') ? ' is-invalid' : ''), 'required' => '']) !!}
        @if ($errors->has('per_q_mark'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('per_q_mark') }}</small>
            </span>
        @endif
    </div>

    <!-- timer Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('timer', __('EBook/ .fields.timer')) !!}
        {!! Form::number('timer', null, array('min' => 1, 'placeholder' => '', 'class' => 'form-control', 'required' => '')) !!}
        @if ($errors->has('timer'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('timer') }}</small>
            </span>
        @endif
    </div>

    <div id="question_category_id_div" class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('question_category_id', __('EBook/questions.fields.question_category_trial')) !!}

        {!! Form::select(
    'question_category_id',
    \App\Models\EBook\QuestionCategory::pluck('title', 'id')->toArray(),
    null,
    [
        'id' => 'question_category_id',
        'class' => 'form-control select2 select2-hidden-accessible',
        'ui-jp' => 'select2',
        'ui-options' => "{theme: 'bootstrap'}",
    ],
) !!}
        @if ($errors->has('question_category_id'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('question_category_id') }}</small>
            </span>
        @endif
    </div>

    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('skills', 'Skills') !!}
        {!! Form::select(
    'skills[]',
    \App\Models\EBook\Skill::pluck('title', 'id')->toArray(),
    isset($quiz) ? $quiz->skills->pluck('id')->toArray() : null,
    [
        'class' => 'form-control select2',
        'multiple' => 'multiple',
        'id' => 'skills'
    ]
) !!}
    </div>

    <div class="row mt-2">
        <!-- status Field -->
        <div class="form-group col-sm-12 mb-3">
            {!! Form::label('show_ans', __('EBook/quizzes.fields.show_ans')) !!}
            <div class="custom-control custom-switch custom-control-inline">
                {!! Form::hidden("show_ans", 0) !!}
                {!! Form::checkbox("show_ans", 1, null, ['id' => "customSwitch1", 'class' => 'custom-control-input']) !!}
                <label class="custom-control-label" for="customSwitch1"></label>
            </div>
            @if ($errors->has("is_active"))
                <span class="invalid-feedback">
                    <small class="text-danger">{{ $errors->first("is_active") }}</small>

                </span>
            @endif
        </div>
        <div class="form-group col-sm-12 mb-3">
            {!! Form::label('is_active', __('EBook/quizzes.fields.is_active')) !!}
            <div class="custom-control custom-switch custom-control-inline">
                {!! Form::hidden("is_active", 0) !!}
                {!! Form::checkbox("is_active", 1, null, ['id' => "customSwitch2", 'class' => 'custom-control-input']) !!}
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
            <a href="{{ route('e-books.quizzes.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
        </div>
    </div>


</div>