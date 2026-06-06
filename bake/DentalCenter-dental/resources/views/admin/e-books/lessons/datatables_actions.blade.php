<div class="d-flex action-button">

    @can('update_e_books_book_pages')

    <a class="btn btn-success btn-sm light  m-1 "
       href="{{ route("e-books.book_pages.index",['lesson_id'=>$lesson->id]) }}">
        <small><i class="fa fa-files-o"></i>  {{trans('EBook/book_pages.plural')}}
        </small>
    </a>
    @endcan
    @can('update_e_books_lessons')
        <a href="{{ route('e-books.lessons.edit', [$lesson->id,'unit_id' => \request('unit_id')]) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_e_books_lessons')

        <a href="javascript:void(0);" id="{{$lesson->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['e-books.lessons.destroy', [$lesson->id,'unit_id' => \request('unit_id')]], 'method' => 'delete','id'=>'Row'.$lesson->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

