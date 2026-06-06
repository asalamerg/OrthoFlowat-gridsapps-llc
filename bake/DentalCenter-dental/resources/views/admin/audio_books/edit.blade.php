@extends('layoutes.admin.mastar')
@section('title','Edit ' . $audio_book->title)
@section('bredcrumb')
    <div class="page-title">
        <div class="row">
            <div class="col-12">
                <h3>{{trans('words.audio_books')}}</h3>
            </div>
            <div class="col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">{{trans('words.audio_books')}}</li>
                    <li class="breadcrumb-item">Edit {{$audio_book->title}}</li>
                    {{--                    <li class="breadcrumb-item active">Default</li>--}}
                </ol>
            </div>
        </div>
    </div>
@stop
@section('content')
<div class="content-body">
    <div class="container-fluid">

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header d-sm-flex d-block">
                        <div class="ms-auto mb-sm-0 mb-3">
                            <h4 class="card-title mb-2"> {{trans('lang.edit')}} </h4>
                        </div>
                    </div>
                    <div class="card-body ">
                        {!! Form::model($audio_book, ['route' => ['audio_books.update',$audio_book->id], 'method' => 'patch', 'files' => true]) !!}
                        <input type="hidden" value="{{$audio_book->id}}" name="id">

                        @include('admin.audio_books.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
