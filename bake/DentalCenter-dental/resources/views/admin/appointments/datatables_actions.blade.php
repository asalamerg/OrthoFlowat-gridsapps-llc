<div class="d-flex action-button">
    @can('update_appointments')
        <a href="{{ route('appointments.edit', $appointment->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_appointments')
        <a href="javascript:void(0);" id="{{$appointment->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['appointments.destroy', $appointment->id], 'method' => 'delete','id'=>'Row'.$appointment->id]) !!}

        {!! Form::close() !!}
    @endcan
</div>

