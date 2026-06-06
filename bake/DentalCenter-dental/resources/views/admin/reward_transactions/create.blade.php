@extends('layoutes.admin.mastar')
@section('title', 'Create Transaction')
@section('bredcrumb')
<div class="partner-title">
    <div class="row">
        <div class="col-6">
            <h3>{{trans('reward_points.transactions')}}</h3>
        </div>
        <div class="col-6">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">{{trans('reward_points.transactions')}}</li>
                <li class="breadcrumb-item">{{trans('reward_points.add_transaction')}}</li>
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
                        <h4 class="card-title mb-2">{{trans('reward_points.add_transaction')}}</h4>
                    </div>
                    <div class="card-body">
                        {!! Form::open(['route' => 'reward-transactions.store']) !!}

                        <div class="row">
                            <!-- patient_id -->
                            <div class="form-group col-sm-6 mb-3">
                                {!! Form::label('patient_id', __('reward_points.fields.patient') . ' *') !!}
                                {!! Form::select('patient_id', $patients->pluck('name', 'id')->prepend(trans('lang.select'), ''), null, ['class' => 'form-control' . ($errors->has('patient_id') ? ' is-invalid' : ''), 'required' => true]) !!}
                                @error('patient_id')
                                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                                @enderror
                            </div>

                            <!-- type -->
                            <div class="form-group col-sm-6 mb-3">
                                {!! Form::label('type', __('reward_points.fields.type') . ' *') !!}
                                {!! Form::select('type', [
    'earn' => __('reward_points.types.earn'),
    'redeem' => __('reward_points.types.redeem'),
    'adjustment' => __('reward_points.types.adjustment'),
], null, ['class' => 'form-control' . ($errors->has('type') ? ' is-invalid' : ''), 'required' => true]) !!}
                                @error('type')
                                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                                @enderror
                            </div>

                            <!-- reward_point_id -->
                            <div class="form-group col-sm-6 mb-3">
                                {!! Form::label('reward_point_id', __('reward_points.singular')) !!}
                                {!! Form::select('reward_point_id', $rewardPoints->pluck('name', 'id')->prepend(trans('lang.select'), ''), null, ['class' => 'form-control']) !!}
                            </div>

                            <!-- points -->
                            <div class="form-group col-sm-6 mb-3">
                                {!! Form::label('points', __('reward_points.fields.points') . ' *') !!}
                                {!! Form::number('points', null, ['class' => 'form-control' . ($errors->has('points') ? ' is-invalid' : ''), 'required' => true]) !!}
                                <small class="text-muted">{{ __('reward_points.points_hint') }}</small>
                                @error('points')
                                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                                @enderror
                            </div>

                            <!-- notes -->
                            <div class="form-group col-sm-12 mb-3">
                                {!! Form::label('notes', __('reward_points.fields.notes')) !!}
                                {!! Form::textarea('notes', null, ['class' => 'form-control', 'rows' => 3]) !!}
                            </div>

                            <!-- Submit buttons -->
                            <div class="form-group col-sm-12">
                                <div class="btn-showcase">
                                    {!! Form::submit(__('lang.save'), ['class' => 'btn btn-primary']) !!}
                                    <a href="{{ route('reward-transactions.index') }}"
                                        class="btn btn-warning">{{ __('lang.cancel') }}</a>
                                </div>
                            </div>
                        </div>

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop