<div class="d-flex action-button">
      
    @can('update_invoices')
        <a href="{{ route('invoices.edit', $invoice->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_invoices')

        <a href="javascript:void(0);" id="{{$invoice->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['invoices.destroy', $invoice->id], 'method' => 'delete','id'=>'Row'.$invoice->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

