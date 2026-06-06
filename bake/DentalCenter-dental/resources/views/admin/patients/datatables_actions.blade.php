<div class="d-flex action-button">
    <a href="https://wa.me/{{ $patient->phone ?? '' }}" target="_blank" class="btn btn-success btn-sm light m-1">
        <i class="fab fa-whatsapp"></i>
    </a>
    @can('read_patients')
        <a href="{{ route('patients.points', $patient->id) }}" class="btn btn-warning btn-sm light m-1"
            title="{{trans('patients.view_points')}}">
            <i class="fa fa-star"></i>
        </a>
    @endcan
    @can('update_patients')
        <a href="{{ route('patients.edit', $patient->id) }}" class="btn btn-info btn-sm light m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_patients')
        <a href="javascript:void(0);" id="{{ $patient->id }}" class="me-2 btn btn-sm light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open([
            'route' => ['patients.destroy', $patient->id],
            'method' => 'delete',
            'id' => 'Row' . $patient->id,
        ]) !!}

        {!! Form::close() !!}
    @endcan
</div>