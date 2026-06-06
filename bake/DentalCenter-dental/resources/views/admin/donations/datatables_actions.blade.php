<div class="d-flex action-button">
     @can('update_donations')
        <a href="{{ route('donations.edit', $donation->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
     @endcan
    @can('delete_donations')
        <a href="javascript:void(0);" id="{{$donation->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['donations.destroy', $donation->id], 'method' => 'delete','id'=>'Row'.$donation->id]) !!}

        {!! Form::close() !!}
     @endcan
</div>

