<div class="d-flex action-button">
    @can('update_courses')
        <a href="{{ route('courses.edit', $course->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_courses')
        <a href="javascript:void(0);" id="{{$course->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['courses.destroy', $course->id], 'method' => 'delete','id'=>'Row'.$course->id]) !!}

        {!! Form::close() !!}
    @endcan
</div>

