<div class="d-flex action-button">
    {{-- @can('update_services') --}}

        <a href="{{ route('services.edit', $service->id) }}"

           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    {{-- @endcan


{{--    @can('delete_categories')--}}
    <a href="javascript:void(0);" id="{{$service->id}}"
       class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
        <i class="fa fa-trash"></i>
    </a>

    {!! Form::open(['route' => ['services.destroy', $service->id], 'method' => 'delete','id'=>'Row'.$service->id]) !!}

    {!! Form::close() !!}
    {{-- @endcan --}}


    {{-- @endcan --}}
</div>

