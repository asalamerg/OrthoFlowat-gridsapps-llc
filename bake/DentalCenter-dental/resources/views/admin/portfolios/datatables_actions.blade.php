<div class="d-flex action-button">
    {{-- @can('update_services') --}}
        <a href="{{ route('portfolios.edit', $portfolio->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    {{-- @endcan
    @can('delete_services') --}}
        <a href="javascript:void(0);" id="{{$portfolio->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['portfolios.destroy', $portfolio->id], 'method' => 'delete','id'=>'Row'.$portfolio->id]) !!}

        {!! Form::close() !!}
    {{-- @endcan --}}
</div>

