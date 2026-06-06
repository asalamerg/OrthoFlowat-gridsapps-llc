<div class="d-flex action-button">
    {{-- @can('update_courseCategories') --}}
        <a href="{{ route('courseCategories.edit', $courseCategory->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    {{-- @endcan
    @can('delete_courseCategories') --}}
        <a href="javascript:void(0);" id="{{$courseCategory->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['courseCategories.destroy', $courseCategory->id], 'method' => 'delete','id'=>'Row'.$courseCategory->id]) !!}

        {!! Form::close() !!}
    {{-- @endcan --}}
</div>

