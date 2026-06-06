<div class="d-flex action-button">
    @can('update_tickets')
        <a href="{{ route('tickets.edit', $ticket->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_tickets')
        <a href="javascript:void(0);" id="{{$ticket->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['tickets.destroy', $ticket->id], 'method' => 'delete','id'=>'Row'.$ticket->id]) !!}

        {!! Form::close() !!}
    @endcan
</div>

