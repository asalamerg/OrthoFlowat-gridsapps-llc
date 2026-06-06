<div class="d-flex action-button">
    @can('read_e_books_units')
        <a class="btn btn-success btn-sm light  m-1 "
           href="{{ route("e-books.units.index",["book_id"=>$book->id]) }}">
            <small><i class="fa fa-list"></i> {{trans('EBook/units.plural')}}
            </small>
        </a>
    @endcan


    @can('update_e_books_books')
        <a href="{{ route('e-books.books.edit', $book->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_e_books_books')

        <a href="javascript:void(0);" id="{{$book->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['e-books.books.destroy', $book->id], 'method' => 'delete','id'=>'Row'.$book->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

