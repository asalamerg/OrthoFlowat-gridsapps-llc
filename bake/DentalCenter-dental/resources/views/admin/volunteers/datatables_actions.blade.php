<div class="d-flex action-button">
     <a href="https://wa.me/{{ $volunteer->phone ?? '' }}" target="_blank"
       class="btn btn-success btn-sm light m-1">
        <i class="fab fa-whatsapp"></i>
    </a>
    @can('update_volunteers')
        <a href="{{ route('volunteers.edit', $volunteer->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_volunteers')

        <a href="javascript:void(0);" id="{{$volunteer->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['volunteers.destroy', $volunteer->id], 'method' => 'delete','id'=>'Row'.$volunteer->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

