<div class="d-flex action-button">
     @can('update_admins')
        <a href="{{ route('admins.edit', $admin->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
     @endcan
    @can('delete_admins')
        <a href="javascript:void(0);" id="{{$admin->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['admins.destroy', $admin->id], 'method' => 'delete','id'=>'Row'.$admin->id]) !!}

        {!! Form::close() !!}
     @endcan
</div>

