<div class="d-flex action-button">
    @can('update_blogs')
        <a href="{{ route('blogs.edit', $blog->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_blogs')
        <a href="javascript:void(0);" id="{{$blog->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['blogs.destroy', $blog->id], 'method' => 'delete','id'=>'Row'.$blog->id]) !!}

        {!! Form::close() !!}
    @endcan
</div>

