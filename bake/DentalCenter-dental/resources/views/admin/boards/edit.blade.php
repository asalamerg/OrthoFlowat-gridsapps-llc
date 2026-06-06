@extends('layoutes.admin.mastar')
@section('title','Edit ' . $board->title)
@section('bredcrumb')
    <div class="partner-title">
        <div class="row">
            <div class="col-6">
                <h3>{{trans('words.boards')}}</h3>
            </div>
             <div class="col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('boards.index',['project_id'=>request('project_id')]) }}">{{trans('boards.plural')}}</a></li>
                    <li class="breadcrumb-item">{{trans('lang.edit')}} {{$board->title}}</li>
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
                        {!! Form::model($board, ['route' => ['boards.update', $board->id], 'method' => 'patch', 'files' => true]) !!}

                        <input type="hidden" value="{{$board->id}}" name="id">

                        @include('admin.boards.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
