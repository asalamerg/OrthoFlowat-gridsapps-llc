@extends('layoutes.admin.mastar')
@section('title', 'Patient Points')
@section('bredcrumb')
<div class="partner-title">
    <div class="row">
        <div class="col-6">
            <h3>{{trans('patients.plural')}} - {{ $patient->name }}</h3>
        </div>
        <div class="col-6">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">{{trans('patients.plural')}}</li>
                <li class="breadcrumb-item">{{trans('reward_points.points_history')}}</li>
            </ol>
        </div>
    </div>
</div>
@stop
@section('styles')
<link rel="stylesheet" type="text/css" href="//cdn.datatables.net/1.10.16/css/jquery.dataTables.css">
<style>
    .buttons-print,
    .buttons-reload {
        width: 70px;
        font-size: 10px;
        padding: 2px;
        word-break: break-all;
        line-height: 2;
    }

    .buttons-csv,
    .buttons-excel {
        width: 95px;
        font-size: 10px;
        padding: 2px;
        word-break: break-all;
        line-height: 2;
    }
</style>
@stop
@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/tables/datatable/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/tables/datatable/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/tables/datatable/buttons.bootstrap4.min.css')}}">
@endsection
@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Points Summary Card -->
        <div class="col-sm-12 col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <h2 class="mb-3">{{ trans('reward_points.total_points') }}</h2>
                    <h1 class="display-3 text-success"><i class="fa fa-star"></i> {{ $patient->total_points }}</h1>
                </div>
            </div>
        </div>

        <!-- Award Points Card -->
        <div class="col-sm-12 col-md-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ trans('reward_points.award_points') }}</h4>
                </div>
                <div class="card-body">
                    {!! Form::open(['route' => ['patients.award-points', $patient->id], 'method' => 'POST']) !!}
                    <div class="form-group mb-3">
                        {!! Form::label('reward_point_id', trans('reward_points.singular')) !!}
                        {!! Form::select('reward_point_id', $rewardPoints->pluck('name', 'id')->prepend(trans('lang.select'), ''), null, ['class' => 'form-control']) !!}
                    </div>
                    <div class="form-group mb-3">
                        {!! Form::label('points', trans('reward_points.fields.points') . ' *') !!}
                        {!! Form::number('points', null, ['class' => 'form-control', 'required' => true, 'min' => 1]) !!}
                    </div>
                    <div class="form-group mb-3">
                        {!! Form::label('notes', trans('reward_points.fields.notes')) !!}
                        {!! Form::textarea('notes', null, ['class' => 'form-control', 'rows' => 2]) !!}
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fa fa-plus"></i> {{ trans('reward_points.award_points') }}
                    </button>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>

        <!-- Deduct Points Card -->
        <div class="col-sm-12 col-md-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ trans('reward_points.deduct_points') }}</h4>
                </div>
                <div class="card-body">
                    {!! Form::open(['route' => ['patients.deduct-points', $patient->id], 'method' => 'POST']) !!}
                    <div class="form-group mb-3">
                        {!! Form::label('points', trans('reward_points.fields.points') . ' *') !!}
                        {!! Form::number('points', null, ['class' => 'form-control', 'required' => true, 'min' => 1]) !!}
                    </div>
                    <div class="form-group mb-3">
                        {!! Form::label('notes', trans('reward_points.fields.notes')) !!}
                        {!! Form::textarea('notes', null, ['class' => 'form-control', 'rows' => 2]) !!}
                    </div>
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="fa fa-minus"></i> {{ trans('reward_points.deduct_points') }}
                    </button>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>

    <!-- Transactions History -->
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ trans('reward_points.points_history') }}</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        @include('admin.patients.table')
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop
@section('scripts')
<script type="text/javascript" charset="utf8" src="//cdn.datatables.net/1.10.16/js/jquery.dataTables.js"></script>
@stop

@push('vendor-scripts')
    <script src="{{ asset('assets/vendors/js/tables/datatable/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/tables/datatable/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/tables/datatable/responsive.bootstrap4.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/tables/datatable/datatables.buttons.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/tables/datatable/buttons.bootstrap4.min.js') }}"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.0.3/css/buttons.dataTables.min.css">
    <script src="https://cdn.datatables.net/buttons/1.0.3/js/dataTables.buttons.min.js"></script>
    <script src="/vendor/datatables/buttons.server-side.js"></script>
@endpush