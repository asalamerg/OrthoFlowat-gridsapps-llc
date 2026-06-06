<div class="d-flex action-button">
    @can('update_e_books_answers')
        <a href="{{ route('e-books.answers.edit', [$answer->id,'question_id'=>request('question_id'),'parent_id'=>request('parent_id')]) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_e_books_answers')

        <a href="javascript:void(0);" id="{{$answer->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['e-books.answers.destroy', [$answer->id,'question_id'=>request('question_id'),'parent_id'=>request('parent_id')]], 'method' => 'delete','id'=>'Row'.$answer->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

