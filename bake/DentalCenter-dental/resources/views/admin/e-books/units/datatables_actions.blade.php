<div class="d-flex action-button">
    @can('read_e_books_lessons')
    <a class="btn btn-success btn-sm light  m-1 "
       href="{{ route("e-books.lessons.index",['unit_id'=>$unit->id]) }}">
        <small><i class="fa fa-th-list"></i> {{trans('EBook/lessons.plural')}}
        </small>
    </a>
    @endcan
    @can('update_e_books_units')
        <a href="{{ route('e-books.units.edit', [$unit->id,'book_id' => \request('book_id')]) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_e_books_units')

        <a href="javascript:void(0);" id="{{$unit->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['e-books.units.destroy', [$unit->id,'book_id' => \request('book_id')]], 'method' => 'delete','id'=>'Row'.$unit->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

