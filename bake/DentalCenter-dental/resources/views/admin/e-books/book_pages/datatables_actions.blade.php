<div class="d-flex action-button">

    @can('update_e_books_page_sections')
    <a class="btn btn-success btn-sm light  m-0 "
       href="{{ route("e-books.page_sections.index",['book_page_id'=>$book_page->id]) }}">
        <small><i class="fa fa-files-o"></i> {{ trans('EBook/page_sections.plural')}}
        </small>
    </a>
    @endcan
    @can('update_e_books_book_pages')
        <a href="{{ route('e-books.book_pages.edit', [$book_page->id,'lesson_id'=>request('lesson_id')]) }}"
           class="btn btn-info btn-sm light  mx-1 ">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_e_books_book_pages')

        <a href="javascript:void(0);" id="{{$book_page->id}}"
           class="me-2 btn btn-sm  light btn-danger mx-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['e-books.book_pages.destroy', [$book_page->id,'lesson_id'=>request('lesson_id')]], 'method' => 'delete','id'=>'Row'.$book_page->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

