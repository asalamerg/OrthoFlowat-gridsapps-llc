<div class="d-flex action-button">
      
    @can('update_licenses')
        <a href="{{ route('licenses.edit', $license->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_licenses')

        <a href="javascript:void(0);" id="{{$license->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['licenses.destroy', $license->id], 'method' => 'delete','id'=>'Row'.$license->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

