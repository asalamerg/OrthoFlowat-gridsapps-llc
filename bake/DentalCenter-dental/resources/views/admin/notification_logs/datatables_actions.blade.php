<div class="d-flex action-button">
      <a href="https://wa.me/{{ $notification_log->phone ?? '' }}" target="_blank"
       class="btn btn-success btn-sm light m-1">
        <i class="fab fa-whatsapp"></i>
    </a>
    @can('update_notification_logs')
        <a href="{{ route('notification_logs.edit', $notification_log->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_notification_logs')

        <a href="javascript:void(0);" id="{{$notification_log->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['notification_logs.destroy', $notification_log->id], 'method' => 'delete','id'=>'Row'.$notification_log->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

