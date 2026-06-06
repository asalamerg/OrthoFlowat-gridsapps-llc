<div class="d-flex action-button">
    {{-- @can('update_footers') --}}
        <a href="{{ route('footers.edit', $footer->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    {{-- @endcan
    @can('delete_footers') --}}
        <a href="javascript:void(0);" id="{{$footer->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['footers.destroy', $footer->id], 'method' => 'delete','id'=>'Row'.$footer->id]) !!}

        {!! Form::close() !!}
    {{-- @endcan --}}
</div>

