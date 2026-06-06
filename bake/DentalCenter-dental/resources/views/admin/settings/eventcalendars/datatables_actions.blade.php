<div class="d-flex action-button">
     @can('update_eventcalendars')
        <a href="{{ route('eventcalendars.edit', $eventcalendar->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_eventcalendars')
        <a href="javascript:void(0);" id="{{$eventcalendar->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['eventcalendars.destroy', $eventcalendar->id], 'method' => 'delete','id'=>'Row'.$eventcalendar->id]) !!}

        {!! Form::close() !!}
     @endcan
</div>

