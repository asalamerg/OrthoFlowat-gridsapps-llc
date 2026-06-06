<div class="d-flex action-button">
    @can('update_e_books_school_privacies')
        <a href="{{ route('e-books.school_privacies.edit', $school_privacy->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_e_books_school_privacies')

        <a href="javascript:void(0);" id="{{$school_privacy->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['e-books.school_privacies.destroy', $school_privacy->id], 'method' => 'delete','id'=>'Row'.$school_privacy->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

