<div class="d-flex action-button">
     @can('update_teams')
    <a href="{{ route('teams.edit', $team->id) }}"
       class="btn btn-info btn-sm light  m-1">
        <i class="fa fa-edit"></i>
    </a>
    @endcan
    @can('delete_teams')

    <a href="javascript:void(0);" id="{{$team->id}}"
       class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
        <i class="fa fa-trash"></i>
    </a>

    {!! Form::open(['route' => ['teams.destroy', $team->id], 'method' => 'delete','id'=>'Row'.$team->id]) !!}

    {!! Form::close() !!}

     @endcan
</div>

