<div class="d-flex action-button">
    @can('update_eventreports')
        <a href="{{ route('eventreports.edit', $eventreport->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_eventreports')
        <a href="javascript:void(0);" id="{{$eventreport->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['eventreports.destroy', $eventreport->id], 'method' => 'delete','id'=>'Row'.$eventreport->id]) !!}

        {!! Form::close() !!}
    @endcan
</div>

