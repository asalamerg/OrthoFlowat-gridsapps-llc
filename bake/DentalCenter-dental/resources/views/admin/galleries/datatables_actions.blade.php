<div class="d-flex action-button">
    {{-- @can('update_galleries') --}}
        <a href="{{ route('galleries.edit', $gallery->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    {{-- @endcan
    @can('delete_galleries') --}}
        <a href="javascript:void(0);" id="{{$gallery->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['galleries.destroy', $gallery->id], 'method' => 'delete','id'=>'Row'.$gallery->id]) !!}

        {!! Form::close() !!}
    {{-- @endcan --}}
</div>

