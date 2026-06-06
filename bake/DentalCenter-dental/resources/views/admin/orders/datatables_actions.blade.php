<div class="d-flex action-button">

     @can('delete_orders')
        <a href="javascript:void(0);" id="{{$order->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['orders.destroy', $order->id], 'method' => 'delete','id'=>'Row'.$order->id]) !!}

        {!! Form::close() !!}
     @endcan
</div>

