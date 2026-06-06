<div class="d-flex action-button">
    @can('update_e_books_question_categories')
        <a href="{{ route('e-books.question_categories.edit', $question_category->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_e_books_question_categories')

        <a href="javascript:void(0);" id="{{$question_category->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['e-books.question_categories.destroy', $question_category->id], 'method' => 'delete','id'=>'Row'.$question_category->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

