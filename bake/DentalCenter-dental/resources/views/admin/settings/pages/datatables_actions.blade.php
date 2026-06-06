<div class="d-flex action-button">
    @can('update_pages')
        <a href="{{ route('pages.edit', $page->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_pages')

        @if($page->id>4)
            <a href="javascript:void(0);" id="{{$page->id}}"
               class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
                <i class="fa fa-trash"></i>
            </a>

            {!! Form::open(['route' => ['pages.destroy', $page->id], 'method' => 'delete','id'=>'Row'.$page->id]) !!}

            {!! Form::close() !!}
        @endif
    @endcan
</div>

