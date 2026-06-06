@extends('layoutes.admin.mastar')
@section('title','Edit ' . $eventcalendar->title)
@section('bredcrumb')
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h3>{{trans('words.eventcalendars')}}</h3>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">{{trans('words.eventcalendars')}}</li>
                    <li class="breadcrumb-item">Edit {{$eventcalendar->title}}</li>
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
                        {!! Form::model($eventcalendar, ['route' => ['eventcalendars.update', $eventcalendar->id], 'method' => 'patch', 'files' => true]) !!}

                        <input type="hidden" value="{{$eventcalendar->id}}" name="id">

                        @include('admin.settings.eventcalendars.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection