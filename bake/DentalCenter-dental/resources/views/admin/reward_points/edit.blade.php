@extends('layoutes.admin.mastar')
@section('title', 'Edit Reward Point')
@section('bredcrumb')
<div class="partner-title">
    <div class="row">
        <div class="col-6">
            <h3>{{trans('reward_points.plural')}}</h3>
        </div>
        <div class="col-6">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">{{trans('reward_points.plural')}}</li>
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
                        <h4 class="card-title mb-2">{{trans('lang.edit')}}</h4>
                    </div>
                    <div class="card-body">
                        {!! Form::model($rewardPoint, ['route' => ['reward-points.update', $rewardPoint->id], 'method' => 'patch']) !!}
                        @include('admin.reward_points.fields')
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop