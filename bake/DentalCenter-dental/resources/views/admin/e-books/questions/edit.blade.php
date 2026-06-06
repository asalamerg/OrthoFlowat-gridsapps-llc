@extends('layoutes.admin.mastar')
@section('title',trans('lang.edit'). ' '. $question->title)
@section('bredcrumb')
    <div class="unit-title">
        <div class="row">
            <div class="col-12">
                <h3>{{trans('EBook/questions.plural')}}</h3>
            </div>
            <div class="col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('e-books.questions.index',['quiz_id'=>request('quiz_id'),'parent_id'=>request('parent_id')]) }}">{{trans('EBook/questions.plural')}}</a></li>
                    <li class="breadcrumb-item">{{trans('lang.edit')}} {{$question->title}}</li>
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
                        {!! Form::model($question, ['route' => ['e-books.questions.update', $question->id], 'method' => 'patch', 'files' => true]) !!}

                        <input type="hidden" value="{{$question->id}}" name="id">

                        @include('admin.e-books.questions.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
