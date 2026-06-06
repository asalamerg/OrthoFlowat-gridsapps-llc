<div class="d-flex action-button">
    {{-- @can('update_usefullinks') --}}
        <a href="{{ route('usefullinks.edit', $usefullink->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    {{-- @endcan
    @can('delete_usefullinks') --}}
        <a href="javascript:void(0);" id="{{$usefullink->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['usefullinks.destroy', $usefullink->id], 'method' => 'delete','id'=>'Row'.$usefullink->id]) !!}

        {!! Form::close() !!}
    {{-- @endcan --}}
</div>

