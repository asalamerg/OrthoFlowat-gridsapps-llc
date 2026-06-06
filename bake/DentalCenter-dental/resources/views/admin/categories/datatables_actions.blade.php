<div class="d-flex action-button">
    {{-- @can('update_categories') --}}
        <a href="{{ route('categories.edit', $category->id) }}"
           class="btn btn-info btn-sm light m-1">
            <i class="fa fa-edit"></i>
        </a>
    {{-- @endcan
    @can('delete_categories') --}}
        <a href="javascript:void(0);" id="{{$category->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['categories.destroy', $category->id], 'method' => 'delete','id'=>'Row'.$category->id]) !!}

        {!! Form::close() !!}
    {{-- @endcan --}}
</div>

