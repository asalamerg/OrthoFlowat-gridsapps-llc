<div class="d-flex action-button">
    @can('update_productCategories')
        <a href="{{ route('productCategories.edit', $productCategory->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_productCategories')
        <a href="javascript:void(0);" id="{{$productCategory->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['productCategories.destroy', $productCategory->id], 'method' => 'delete','id'=>'Row'.$productCategory->id]) !!}

        {!! Form::close() !!}
    @endcan
</div>

