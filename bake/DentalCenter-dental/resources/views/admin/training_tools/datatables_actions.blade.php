<div class="d-flex action-button">
    @can('update_training_tools')
        <a href="{{ route('training_tools.edit', $training_tool->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_training_tools')
        <a href="javascript:void(0);" id="{{$training_tool->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['training_tools.destroy', $training_tool->id], 'method' => 'delete','id'=>'Row'.$training_tool->id]) !!}

        {!! Form::close() !!}
    @endcan
</div>

