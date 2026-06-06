<div class="d-flex action-button">
    @can('update_e_books_countries')
        <a href="{{ route('e-books.countries.edit', $country->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_e_books_countries')

        <a href="javascript:void(0);" id="{{$country->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['e-books.countries.destroy', $country->id], 'method' => 'delete','id'=>'Row'.$country->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

