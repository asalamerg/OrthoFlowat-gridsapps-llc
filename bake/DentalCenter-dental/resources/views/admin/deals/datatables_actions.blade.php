<div class="d-flex action-button">
    @can('update_deals')
        <a href="{{ route('deals.edit', $deal->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_deals')

        <a href="javascript:void(0);" id="{{$deal->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['deals.destroy', $deal->id], 'method' => 'delete','id'=>'Row'.$deal->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

