<div class="d-flex action-button">
    @can('update_speak_languages')
        <a href="{{ route('speak_languages.edit', $speak_language->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_speak_languages')
        <a href="javascript:void(0);" id="{{$speak_language->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['speak_languages.destroy', $speak_language->id], 'method' => 'delete','id'=>'Row'.$speak_language->id]) !!}

        {!! Form::close() !!}
    @endcan
</div>

