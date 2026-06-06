<div class="d-flex action-button">
    {{-- @can('update_courseBookings') --}}
        <a href="{{ route('courseBookings.edit', $courseBooking->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    {{-- @endcan
    @can('delete_courseBookings') --}}
        <a href="javascript:void(0);" id="{{$courseBooking->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['courseBookings.destroy', $courseBooking->id], 'method' => 'delete','id'=>'Row'.$courseBooking->id]) !!}

        {!! Form::close() !!}
    {{-- @endcan --}}
</div>

