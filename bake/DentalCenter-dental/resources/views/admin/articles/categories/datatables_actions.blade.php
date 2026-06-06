<div class="d-flex action-button">
    @can('update_articleCategories')
        <a href="{{ route('articleCategories.edit', $articleCategory->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_articleCategories')
        <a href="javascript:void(0);" id="{{$articleCategory->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['articleCategories.destroy', $articleCategory->id], 'method' => 'delete','id'=>'Row'.$articleCategory->id]) !!}

        {!! Form::close() !!}
    @endcan
</div>

