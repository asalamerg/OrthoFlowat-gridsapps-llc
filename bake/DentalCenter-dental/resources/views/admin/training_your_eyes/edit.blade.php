@extends('layoutes.admin.mastar')
@section('title','Edit ' . $training_your_eye->title)
@section('bredcrumb')
    <div class="page-title">
        <div class="row">
            <div class="col-12">
                <h3>{{trans('words.training_your_eyes')}}</h3>
            </div>
            <div class="col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">{{trans('words.training_your_eyes')}}</li>
                    <li class="breadcrumb-item">Edit {{$training_your_eye->title}}</li>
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
                        {!! Form::model($training_your_eye, ['route' => ['training_your_eyes.update',$training_your_eye->id], 'method' => 'patch', 'files' => true]) !!}
                        <input type="hidden" value="{{$training_your_eye->id}}" name="id">

                        @include('admin.training_your_eyes.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
