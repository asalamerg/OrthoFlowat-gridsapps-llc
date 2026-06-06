<div class="d-flex action-button">
      @can('read_boards')
        <a class="btn btn-success btn-sm light  m-1 "
           href="{{ route("boards.index",["project_id"=>$project->id]) }}">
            <small><i class="fa fa-list"></i> {{trans('boards.plural')}}
            </small>
        </a>
    @endcan
    @can('update_projects')
        <a href="{{ route('projects.edit', $project->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_projects')

        <a href="javascript:void(0);" id="{{$project->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['projects.destroy', $project->id], 'method' => 'delete','id'=>'Row'.$project->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

