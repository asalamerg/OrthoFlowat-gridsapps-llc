<div class="d-flex action-button">
    @can('update_doctors')
        <a href="{{ route('doctors.edit', $doctor->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_doctors')
        <a href="javascript:void(0);" id="{{$doctor->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['doctors.destroy', $doctor->id], 'method' => 'delete','id'=>'Row'.$doctor->id]) !!}

        {!! Form::close() !!}
    @endcan
</div>

