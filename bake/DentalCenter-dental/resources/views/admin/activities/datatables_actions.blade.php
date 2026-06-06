<div class="d-flex action-button">
   
    @can('update_activities')
        <a href="{{ route('activities.edit', $activity->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_activities')

        <a href="javascript:void(0);" id="{{$activity->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['activities.destroy', $activity->id], 'method' => 'delete','id'=>'Row'.$activity->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

