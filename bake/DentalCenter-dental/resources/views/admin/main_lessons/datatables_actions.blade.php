<div class="d-flex action-button">
    @can('update_main_lessons')
        <a href="{{ route('main_lessons.edit', $main_lesson->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_main_lessons')
        <a href="javascript:void(0);" id="{{$main_lesson->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['main_lessons.destroy', $main_lesson->id], 'method' => 'delete','id'=>'Row'.$main_lesson->id]) !!}

        {!! Form::close() !!}
    @endcan
</div>

