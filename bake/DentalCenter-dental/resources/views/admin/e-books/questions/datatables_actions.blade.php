<div class="d-flex action-button">

    @if(App\Models\EBook\Question::checkQuestionsIsGroupQuestions($question->question_type))
        <a class="btn btn-info btn-sm info mx-1"
           href="{{ route("e-books.questions.index",['quiz_id'=>request('quiz_id'),'parent_id'=>$question->id]) }}">
            <small><i class="fa fa-question-circle"></i> {{ trans('EBook/questions.plural') }}
            </small>
        </a>
        <a class="btn btn-info btn-sm success"
           href="{{ route("e-books.questions.create",['quiz_id'=>request('quiz_id'),'parent_id'=>$question->id]) }}">
            <small><i class="fa fa-question-circle"></i> {{ trans('EBook/questions.add_question') }}
            </small>
        </a>

    @else
        @if( App\Models\EBook\Question::checkQuestionsTypeHaveAnswers($question->question_type))
            <a class="btn btn-info btn-sm success"
               href="{{ route("e-books.answers.index",['question_id'=>$question->id,'parent_id'=>$question->parent_id]) }}">
                <small><i class="fa fa-question-circle"></i> {{ trans('EBook/answers.plural') }}
                </small>
            </a>
        @endif
    @endif
    @can('update_e_books_questions')
            <a href="{{ route('e-books.questions.edit', [$question->id,'parent_id'=>$question->parent_id,'quiz_id'=>request('quiz_id')]) }}"
               class="btn btn-info btn-sm light  m-1">
                <i class="fa fa-edit"></i>
            </a>
    @endcan
    @can('delete_e_books_questions')

        <a href="javascript:void(0);" id="{{$question->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['e-books.questions.destroy', [$question->id,'quiz_id'=>request('quiz_id'),'parent_id'=>$question->parent_id]], 'method' => 'delete','id'=>'Row'.$question->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

