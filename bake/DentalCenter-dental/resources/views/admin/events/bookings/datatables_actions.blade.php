<div class="d-flex action-button">
    {{-- @can('update_eventbookings') --}}
        <a href="{{ route('eventbookings.edit', $eventbooking->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    {{-- @endcan
    @can('delete_eventbookings') --}}
        <a href="javascript:void(0);" id="{{$eventbooking->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['eventbookings.destroy', $eventbooking->id], 'method' => 'delete','id'=>'Row'.$eventbooking->id]) !!}

        {!! Form::close() !!}
    {{-- @endcan --}}
</div>

