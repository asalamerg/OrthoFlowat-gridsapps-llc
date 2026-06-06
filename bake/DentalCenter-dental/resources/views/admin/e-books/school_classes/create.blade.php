@extends('layoutes.admin.mastar')
@section('title',trans('EBook/school_classes.add_school_class'))
@section('bredcrumb')
    <div class="school_class-title">
        <div class="row">
            <div class="col-12">
                <h3>{{trans('EBook/school_classes.plural')}}</h3>
            </div>
            <div class="col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">{{trans('EBook/school_classes.plural')}}</li>
                    <li class="breadcrumb-item">{{trans('EBook/school_classes.add_school_class')}}</li>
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
                        {!! Form::open(['route' => 'e-books.school_classes.store', 'files' => true]) !!}

                         @include('admin.e-books.school_classes.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@stop
