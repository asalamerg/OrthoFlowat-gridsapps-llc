<div class="d-flex action-button">
    @can('update_videos')
        <a href="{{ route('videos.edit', $video->id) }}" class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_videos')

        <a href="javascript:void(0);" id="{{$video->id}}" class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['videos.destroy', $video->id], 'method' => 'delete', 'id' => 'Row' . $video->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>