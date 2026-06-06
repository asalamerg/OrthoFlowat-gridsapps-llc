<div class="d-flex action-button">
    @can('update_e_books_levels')
        <a href="{{ route('e-books.levels.edit', $level->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_e_books_levels')

        <a href="javascript:void(0);" id="{{$level->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['e-books.levels.destroy', $level->id], 'method' => 'delete','id'=>'Row'.$level->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

