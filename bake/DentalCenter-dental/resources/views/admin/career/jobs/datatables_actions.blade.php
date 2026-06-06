<div class="d-flex action-button">
    {{-- @can('update_jobs') --}}
        <a href="{{ route('jobs.edit', $job->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    {{-- @endcan
    @can('delete_jobs') --}}
        <a href="javascript:void(0);" id="{{$job->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['jobs.destroy', $job->id], 'method' => 'delete','id'=>'Row'.$job->id]) !!}

        {!! Form::close() !!}
    {{-- @endcan --}}
</div>

