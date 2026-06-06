<div class="d-flex action-button">
     @can('update_members')
        <a href="{{ route('members.edit', $member->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
     @endcan
    @can('delete_members')
        <a href="javascript:void(0);" id="{{$member->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['members.destroy', $member->id], 'method' => 'delete','id'=>'Row'.$member->id]) !!}

        {!! Form::close() !!}
     @endcan
</div>

