<div class="d-flex action-button">
    {{-- @can('update_shippings') --}}
        <a href="{{ route('shippings.edit', $shipping->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    {{-- @endcan
    @can('delete_shippings') --}}
        <a href="javascript:void(0);" id="{{$shipping->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['shippings.destroy', $shipping->id], 'method' => 'delete','id'=>'Row'.$shipping->id]) !!}

        {!! Form::close() !!}
    {{-- @endcan --}}
</div>

