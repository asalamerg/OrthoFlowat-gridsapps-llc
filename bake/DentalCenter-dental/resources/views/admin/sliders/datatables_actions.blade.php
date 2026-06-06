<div class="d-flex action-button">
    @can('update_sliders')
        <a href="{{ route('sliders.edit', $slider->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_sliders')
        <a href="javascript:void(0);" id="{{$slider->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['sliders.destroy', $slider->id], 'method' => 'delete','id'=>'Row'.$slider->id]) !!}

        {!! Form::close() !!}
    @endcan
</div>

