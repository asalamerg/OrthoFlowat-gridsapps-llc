<div class="d-flex action-button">
     <a href="https://wa.me/{{ $complaint->phone ?? '' }}" target="_blank"
       class="btn btn-success btn-sm light m-1">
        <i class="fab fa-whatsapp"></i>
    </a>
    @can('update_complaints')
        <a href="{{ route('complaints.edit', $complaint->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_complaints')

        <a href="javascript:void(0);" id="{{$complaint->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['complaints.destroy', $complaint->id], 'method' => 'delete','id'=>'Row'.$complaint->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

