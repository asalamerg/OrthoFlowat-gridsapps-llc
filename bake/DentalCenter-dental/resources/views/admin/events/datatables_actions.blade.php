<div class="d-flex action-button">
    @can('update_events')
        <a href="{{ route('events.edit', $event->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_events')
        <a href="javascript:void(0);" id="{{$event->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['events.destroy', $event->id], 'method' => 'delete','id'=>'Row'.$event->id]) !!}

        {!! Form::close() !!}
    @endcan
</div>

