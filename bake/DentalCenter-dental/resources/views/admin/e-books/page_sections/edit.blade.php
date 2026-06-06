@extends('layoutes.admin.mastar')
@section('title',trans('lang.edit'). ' '. $page_section->title)
@section('bredcrumb')
    <div class="unit-title">
        <div class="row">
            <div class="col-12">
                <h3>{{trans('EBook/page_sections.plural')}}</h3>
            </div>
            <div class="col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('e-books.page_sections.index',['book_page_id'=>request('book_page_id')]) }}">{{trans('EBook/page_sections.plural')}}</a></li>
                    <li class="breadcrumb-item">{{trans('lang.edit')}} {{$page_section->title}}</li>
                </ol>
            </div>
        </div>
    </div>

@stop
@section('content')
<div class="content-body">
    <div class="container-fluid">
         @include('includes.errors')
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header d-sm-flex d-block">
                        <div class="ms-auto mb-sm-0 mb-3">
                            <h4 class="card-title mb-2"> {{trans('lang.edit')}} </h4>
                        </div>
                    </div>
                    <div class="card-body ">
                        {!! Form::model($page_section, ['route' => ['e-books.page_sections.update', $page_section->id], 'method' => 'patch', 'files' => true]) !!}

                        <input type="hidden" value="{{$page_section->id}}" name="id">

                        @include('admin.e-books.page_sections.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
