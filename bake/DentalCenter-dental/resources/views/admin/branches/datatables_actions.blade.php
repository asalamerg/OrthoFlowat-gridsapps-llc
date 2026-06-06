<div class="d-flex action-button">
    {{-- @can('update_branches') --}}
        <a href="{{ route('branches.edit', $branch->id) }}"
           class="btn btn-info btn-sm light m-1">
            <i class="fa fa-edit"></i>
        </a>
    {{-- @endcan
    @can('delete_branches') --}}
        <a href="javascript:void(0);" id="{{$branch->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['branches.destroy', $branch->id], 'method' => 'delete','id'=>'Row'.$branch->id]) !!}

        {!! Form::close() !!}
    {{-- @endcan --}}
</div>

