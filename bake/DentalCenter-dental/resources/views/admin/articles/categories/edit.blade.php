@extends('layoutes.admin.mastar')
@section('title','Edit ' . $articleCategory->title)
@section('bredcrumb')
    <div class="page-title">
        <div class="row">
            <div class="col-12">
                <h3>{{trans('words.articleCategories')}}</h3>
            </div>
            <div class="col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">{{trans('words.articleCategories')}}</li>
                    <li class="breadcrumb-item">Edit {{$articleCategory->title}}</li>
                    {{--                    <li class="breadcrumb-item active">Default</li>--}}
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
                        {!! Form::model($articleCategory, ['route' => ['articleCategories.update', $articleCategory->id], 'method' => 'patch', 'files' => true]) !!}

                        <input type="hidden" value="{{$articleCategory->id}}" name="id">

                        @include('admin.articles.categories.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
