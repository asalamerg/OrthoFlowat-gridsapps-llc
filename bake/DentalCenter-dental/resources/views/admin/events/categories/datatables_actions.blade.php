<div class="d-flex action-button">
     @can('update_eventcategories')
        <a href="{{ route('eventcategories.edit', $eventcategory->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_eventcategories')
        <a href="javascript:void(0);" id="{{$eventcategory->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['eventcategories.destroy', $eventcategory->id], 'method' => 'delete','id'=>'Row'.$eventcategory->id]) !!}

        {!! Form::close() !!}
     @endcan
</div>

