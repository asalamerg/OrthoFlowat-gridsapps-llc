@extends('layoutes.admin.mastar')
@section('title', __('lang.edit') . ' ' . __('appointments.singular'))
@section('bredcrumb')
    <div class="page-title">
        <div class="row">
            <div class="col-12">
                <h3>{{ __('appointments.plural') }}</h3>
            </div>
            <div class="col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('appointments.index') }}">{{ __('appointments.plural') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('lang.edit') }}</li>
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
                            <h4 class="card-title mb-2"> {{ __('lang.edit') }} </h4>
                        </div>
                    </div>
                    <div class="card-body">
                        {!! Form::model($appointment, ['route' => ['appointments.update',$appointment->id], 'method' => 'patch']) !!}

                        @include('admin.appointments.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
