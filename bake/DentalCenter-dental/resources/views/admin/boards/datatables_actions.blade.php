<div class="d-flex action-button">
       @can('read_boards')
        <a href="{{ route('boards.show', [$board->id,'project_id' => \request('project_id')]) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-eye"></i>
        </a>
    @endcan
    @can('update_boards')
        <a href="{{ route('boards.edit', [$board->id,'project_id' => \request('project_id')]) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_boards')

        <a href="javascript:void(0);" id="{{$board->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['boards.destroy',  [$board->id,'project_id' => \request('project_id')]], 'method' => 'delete','id'=>'Row'.$board->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

