<div class="d-flex action-button">
    @can('update_partners')
        <a href="{{ route('partners.edit', $partner->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_partners')

        <a href="javascript:void(0);" id="{{$partner->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['partners.destroy', $partner->id], 'method' => 'delete','id'=>'Row'.$partner->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

