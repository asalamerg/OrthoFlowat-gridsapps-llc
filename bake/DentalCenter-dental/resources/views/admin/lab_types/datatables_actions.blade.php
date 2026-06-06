<div class="d-flex action-button">
    @can('update_lab_types')
        <a href="{{ route('lab_types.edit', $lab_type->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_lab_types')
        <a href="javascript:void(0);" id="{{$lab_type->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['lab_types.destroy', $lab_type->id], 'method' => 'delete','id'=>'Row'.$lab_type->id]) !!}

        {!! Form::close() !!}
    @endcan
</div>

