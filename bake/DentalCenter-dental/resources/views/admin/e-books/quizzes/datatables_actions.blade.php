<div class="d-flex action-button">

    @can('read_e_books_questions')
    <a class="btn btn-success btn-sm light  m-1"
       href="{{ route("e-books.questions.index",["quiz_id"=>$quiz->id]) }}">
        <small><i class="fa fa-question-circle"></i> {{trans('EBook/questions.plural') }}
        </small>
    </a>
    @endcan
    @can('update_e_books_quizzes')
        <a href="{{ route('e-books.quizzes.edit', $quiz->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_e_books_quizzes')

        <a href="javascript:void(0);" id="{{$quiz->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['e-books.quizzes.destroy', $quiz->id], 'method' => 'delete','id'=>'Row'.$quiz->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

