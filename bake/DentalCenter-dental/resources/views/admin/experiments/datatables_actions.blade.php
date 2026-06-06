<div class="d-flex action-button">
    @can('update_experiments')
        <a href="{{ route('experiments.edit', $experiment->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_experiments')
        <a href="javascript:void(0);" id="{{$experiment->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['experiments.destroy', $experiment->id], 'method' => 'delete','id'=>'Row'.$experiment->id]) !!}

        {!! Form::close() !!}
    @endcan
</div>

