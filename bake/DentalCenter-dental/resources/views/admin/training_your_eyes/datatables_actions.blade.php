<div class="d-flex action-button">
    @can('update_training_your_eyes')
        <a href="{{ route('training_your_eyes.edit', $training_your_eye->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_training_your_eyes')
        <a href="javascript:void(0);" id="{{$training_your_eye->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['training_your_eyes.destroy', $training_your_eye->id], 'method' => 'delete','id'=>'Row'.$training_your_eye->id]) !!}

        {!! Form::close() !!}
    @endcan
</div>

