@extends('layoutes.admin.mastar')
@section('title',trans('EBook/answers.add_answer'))
@section('bredcrumb')
    <div class="unit-title">
        <div class="row">
            <div class="col-12">
                <h3>{{trans('EBook/answers.plural')}}</h3>
            </div>
            <div class="col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('e-books.answers.index',['question_id'=>request('question_id'),'parent_id'=>request('parent_id')]) }}">{{trans('EBook/answers.plural')}}</a></li>
                    <li class="breadcrumb-item">{{trans('EBook/answers.add_answer')}}</li>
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
                            <h4 class="card-title mb-2"> {{trans('lang.add_new')}} </h4>
                        </div>
                    </div>
                    <div class="card-body ">
                        {!! Form::open(['route' => 'e-books.answers.store', 'files' => true]) !!}

                         @include('admin.e-books.answers.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@stop
