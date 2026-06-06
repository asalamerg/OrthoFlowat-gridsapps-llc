<div class="d-flex action-button">
    @can('update_testimonials')
        <a href="{{ route('testimonials.edit', $testimonial->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_testimonials')

        <a href="javascript:void(0);" id="{{$testimonial->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['testimonials.destroy', $testimonial->id], 'method' => 'delete','id'=>'Row'.$testimonial->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

