<div class="d-flex action-button">
    {{-- @can('update_charities') --}}
        <a href="{{ route('charities.edit', $charity->id) }}"
           class="btn btn-info btn-sm light m-1">
            <i class="fa fa-edit"></i>
        </a>
    {{-- @endcan
    @can('delete_charities') --}}
        <a href="javascript:void(0);" id="{{$charity->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['charities.destroy', $charity->id], 'method' => 'delete','id'=>'Row'.$charity->id]) !!}

        {!! Form::close() !!}
    {{-- @endcan --}}
</div>

