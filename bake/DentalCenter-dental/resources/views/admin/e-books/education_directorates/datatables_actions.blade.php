<div class="d-flex action-button">
    @can('update_e_books_education_directorates')
        <a href="{{ route('e-books.education_directorates.edit', $education_directorate->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_e_books_education_directorates')

        <a href="javascript:void(0);" id="{{$education_directorate->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['e-books.education_directorates.destroy', $education_directorate->id], 'method' => 'delete','id'=>'Row'.$education_directorate->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

