<div class="d-flex action-button">
     @can('update_products')
        <a href="{{ route('products.edit', $product->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
     @endcan
    @can('delete_products')
        <a href="javascript:void(0);" id="{{$product->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['products.destroy', $product->id], 'method' => 'delete','id'=>'Row'.$product->id]) !!}

        {!! Form::close() !!}
     @endcan
</div>

