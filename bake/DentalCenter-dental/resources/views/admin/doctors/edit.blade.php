@extends('layoutes.admin.mastar')
@section('title','Edit ' . $doctor->title)
@section('bredcrumb')
    <div class="page-title">
        <div class="row">
            <div class="col-12">
                <h3>{{trans('words.doctors')}}</h3>
            </div>
            <div class="col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">{{trans('words.doctors')}}</li>
                    <li class="breadcrumb-item">Edit {{$doctor->title}}</li>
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
                        {!! Form::model($doctor, ['route' => ['doctors.update',$doctor->id], 'method' => 'patch', 'files' => true]) !!}
                        <input type="hidden" value="{{$doctor->id}}" name="id">

                        @include('admin.doctors.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
