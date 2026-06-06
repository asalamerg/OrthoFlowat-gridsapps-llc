@extends('layoutes.admin.mastar')
@section('title','Create New notification_log')
@section('bredcrumb')
    <div class="partner-title">
        <div class="row">
            <div class="col-6">
                <h3>{{trans('notification_logs.plural')}}</h3>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">{{trans('notification_logs.plural')}}</li>
                    <li class="breadcrumb-item">{{trans('notification_logs.add_notification_log')}}</li>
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
                        {!! Form::open(['route' => 'notification_logs.store', 'files' => true]) !!}

                         @include('admin.notification_logs.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@stop
