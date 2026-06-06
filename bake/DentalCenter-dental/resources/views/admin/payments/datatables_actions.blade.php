<div class="d-flex action-button">
      <a href="https://wa.me/{{ $payment->phone ?? '' }}" target="_blank"
       class="btn btn-success btn-sm light m-1">
        <i class="fab fa-whatsapp"></i>
    </a>
    @can('update_payments')
        <a href="{{ route('payments.edit', $payment->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_payments')

        <a href="javascript:void(0);" id="{{$payment->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['payments.destroy', $payment->id], 'method' => 'delete','id'=>'Row'.$payment->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

