<div class="d-flex action-button">
    @can('update_e_books_semesters')
        <a href="{{ route('e-books.semesters.edit', $semester->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_e_books_semesters')

        <a href="javascript:void(0);" id="{{$semester->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['e-books.semesters.destroy', $semester->id], 'method' => 'delete','id'=>'Row'.$semester->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

