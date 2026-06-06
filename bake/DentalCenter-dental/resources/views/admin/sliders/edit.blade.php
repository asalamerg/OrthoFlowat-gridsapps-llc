@extends('layoutes.admin.mastar')
@section('title','Edit ' . $slider->title)
@section('bredcrumb')
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h3>{{trans('words.sliders')}}</h3>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">{{trans('words.sliders')}}</li>
                    <li class="breadcrumb-item">Edit {{$slider->title}}</li>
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
                        {!! Form::model($slider, ['route' => ['sliders.update',$slider->id], 'method' => 'patch', 'files' => true]) !!}
                        <input type="hidden" value="{{$slider->id}}" name="id">

                        @include('admin.sliders.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
