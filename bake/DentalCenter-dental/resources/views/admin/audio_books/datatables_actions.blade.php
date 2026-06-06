<div class="d-flex action-button">
    @can('update_audio_books')
        <a href="{{ route('audio_books.edit', $audio_book->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_audio_books')
        <a href="javascript:void(0);" id="{{$audio_book->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['audio_books.destroy', $audio_book->id], 'method' => 'delete','id'=>'Row'.$audio_book->id]) !!}

        {!! Form::close() !!}
    @endcan
</div>

