<div class="d-flex action-button">
    @can('update_e_books_teachers')
        <a href="{{ route('e-books.teachers.edit', $teacher->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_e_books_teachers')

        <a href="javascript:void(0);" id="{{$teacher->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['e-books.teachers.destroy', $teacher->id], 'method' => 'delete','id'=>'Row'.$teacher->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

