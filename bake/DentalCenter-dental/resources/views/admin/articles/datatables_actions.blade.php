<div class="d-flex action-button">
    @can('update_articles')
        <a href="{{ route('articles.edit', $article->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_articles')
        <a href="javascript:void(0);" id="{{$article->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['articles.destroy', $article->id], 'method' => 'delete','id'=>'Row'.$article->id]) !!}

        {!! Form::close() !!}
    @endcan
</div>

