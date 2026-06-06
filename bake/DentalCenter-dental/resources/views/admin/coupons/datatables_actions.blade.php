<div class="d-flex action-button">
     @can('update_coupons')
        <a href="{{ route('coupons.edit', $coupon->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
     @endcan
    @can('delete_coupons')
        <a href="javascript:void(0);" id="{{$coupon->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['coupons.destroy', $coupon->id], 'method' => 'delete','id'=>'Row'.$coupon->id]) !!}

        {!! Form::close() !!}
     @endcan
</div>

