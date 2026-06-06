<div class="d-flex action-button">
    @can('update_consultants')
        <a href="{{ route('consultants.edit', $consultant->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_consultants')
        <a href="javascript:void(0);" id="{{$consultant->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['consultants.destroy', $consultant->id], 'method' => 'delete','id'=>'Row'.$consultant->id]) !!}

        {!! Form::close() !!}
    @endcan
</div>

