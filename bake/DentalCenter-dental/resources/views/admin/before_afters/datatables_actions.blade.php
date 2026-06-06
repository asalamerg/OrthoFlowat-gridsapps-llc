<div class="d-flex action-button">
    @can('update_before_afters')
        <a href="{{ route('before_afters.edit', $beforeAfter->id) }}" class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_before_afters')

        <a href="javascript:void(0);" id="{{$beforeAfter->id}}" class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['before_afters.destroy', $beforeAfter->id], 'method' => 'delete', 'id' => 'Row' . $beforeAfter->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>