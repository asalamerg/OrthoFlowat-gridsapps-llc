<div class="d-flex action-button">
      <a hidden href="https://wa.me/{{ $application->phone ?? '' }}" target="_blank"
       class="btn btn-success btn-sm light m-1">
        <i class="fab fa-whatsapp"></i>
    </a>
    @can('update_applications')
        <a href="{{ route('applications.edit', $application->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_applications')

        <a href="javascript:void(0);" id="{{$application->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['applications.destroy', $application->id], 'method' => 'delete','id'=>'Row'.$application->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

