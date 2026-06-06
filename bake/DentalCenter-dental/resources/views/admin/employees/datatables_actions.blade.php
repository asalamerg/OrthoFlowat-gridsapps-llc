<div class="d-flex action-button">
      <a href="https://wa.me/{{ $employee->phone ?? '' }}" target="_blank"
       class="btn btn-success btn-sm light m-1">
        <i class="fab fa-whatsapp"></i>
    </a>
    @can('update_employees')
        <a href="{{ route('employees.edit', $employee->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_employees')

        <a href="javascript:void(0);" id="{{$employee->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['employees.destroy', $employee->id], 'method' => 'delete','id'=>'Row'.$employee->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

