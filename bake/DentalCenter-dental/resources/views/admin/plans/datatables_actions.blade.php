<div class="d-flex action-button">
    @can('update_plans')
        <a href="{{ route('plans.edit', $plan->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_plans')
        <a href="javascript:void(0);" id="{{$plan->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['plans.destroy', $plan->id], 'method' => 'delete','id'=>'Row'.$plan->id]) !!}

        {!! Form::close() !!}
    @endcan
</div>

