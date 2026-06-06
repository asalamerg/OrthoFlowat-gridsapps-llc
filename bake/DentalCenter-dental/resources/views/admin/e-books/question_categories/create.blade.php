@extends('layoutes.admin.mastar')
@section('title',trans('EBook/question_categories.add_question_category'))
@section('bredcrumb')
    <div class="question_category-title">
        <div class="row">
            <div class="col-12">
                <h3>{{trans('EBook/question_categories.plural')}}</h3>
            </div>
            <div class="col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">{{trans('EBook/question_categories.plural')}}</li>
                    <li class="breadcrumb-item">{{trans('EBook/question_categories.add_question_category')}}</li>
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
                            <h4 class="card-title mb-2"> {{trans('lang.add_new')}} </h4>
                        </div>
                    </div>
                    <div class="card-body ">
                        {!! Form::open(['route' => 'e-books.question_categories.store', 'files' => true]) !!}

                         @include('admin.e-books.question_categories.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@stop
