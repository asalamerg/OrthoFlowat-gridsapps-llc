<div class="d-flex action-button">
      <a href="https://wa.me/{{ $center->phone ?? '' }}" target="_blank"
       class="btn btn-success btn-sm light m-1">
        <i class="fab fa-whatsapp"></i>
    </a>
    @can('update_centers')
        <a href="{{ route('centers.edit', $center->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_centers')

        <a href="javascript:void(0);" id="{{$center->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['centers.destroy', $center->id], 'method' => 'delete','id'=>'Row'.$center->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

