<div class="d-flex action-button">
    @can('update_languages')
        <a href="{{ route('languages.edit', $language->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_languages')
        <a href="javascript:void(0);" id="{{$language->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['languages.destroy', $language->id], 'method' => 'delete','id'=>'Row'.$language->id]) !!}

        {!! Form::close() !!}
    @endcan
</div>

