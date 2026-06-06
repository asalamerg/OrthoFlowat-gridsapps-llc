<div class="d-flex action-button">
    {{-- @can('update_gallerycategories') --}}
        <a href="{{ route('gallerycategories.edit', $gallerycategory->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    {{-- @endcan
    @can('delete_gallerycategories') --}}
        <a href="javascript:void(0);" id="{{$gallerycategory->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['gallerycategories.destroy', $gallerycategory->id], 'method' => 'delete','id'=>'Row'.$gallerycategory->id]) !!}

        {!! Form::close() !!}
    {{-- @endcan --}}
</div>

