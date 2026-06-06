<div class="d-flex action-button">
     @can('update_faqs')
        <a href="{{ route('faqs.edit', $faq->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
     @endcan

     @can('delete_faqs')
    <a href="javascript:void(0);" id="{{$faq->id}}"
       class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
        <i class="fa fa-trash"></i>
    </a>

    {!! Form::open(['route' => ['faqs.destroy', $faq->id], 'method' => 'delete','id'=>'Row'.$faq->id]) !!}

    {!! Form::close() !!}
     @endcan
</div>

