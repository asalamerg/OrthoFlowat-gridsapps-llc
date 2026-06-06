@extends('layoutes.admin.mastar')
@section('title', 'Edit Patient')
@section('bredcrumb')
<div class="partner-title">
    <div class="row">
        <div class="col-6">
            <h3>{{trans('patients.plural')}}</h3>
        </div>
        <div class="col-6">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">{{trans('patients.plural')}}</li>
                <li class="breadcrumb-item">{{trans('lang.edit')}}</li>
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
                        {!! Form::model($patient, ['route' => ['patients.update', $patient->id], 'method' => 'patch', 'files' => true]) !!}

                        @include('admin.patients.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop