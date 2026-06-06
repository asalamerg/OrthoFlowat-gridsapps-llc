<div class="d-flex action-button">
    {{-- @can('update_jobcategories') --}}
        <a href="{{ route('jobcategories.edit', $jobcategory->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    {{-- @endcan
    @can('delete_jobcategories') --}}
        <a href="javascript:void(0);" id="{{$jobcategory->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['jobcategories.destroy', $jobcategory->id], 'method' => 'delete','id'=>'Row'.$jobcategory->id]) !!}

        {!! Form::close() !!}
    {{-- @endcan --}}
</div>

