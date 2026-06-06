@extends('layoutes.admin.mastar')
@section('title','Edit ' . $team->title)
@section('bredcrumb')
    <div class="team-title">
        <div class="row">
            <div class="col-6">
                <h3>{{trans('words.teams')}}</h3>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">{{trans('words.teams')}}</li>
                    <li class="breadcrumb-item">Edit {{$team->title}}</li>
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
                        {!! Form::model($team, ['route' => ['teams.update', $team->id], 'method' => 'patch', 'files' => true]) !!}

                        <input type="hidden" value="{{$team->id}}" name="id">

                        @include('admin.teams.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
