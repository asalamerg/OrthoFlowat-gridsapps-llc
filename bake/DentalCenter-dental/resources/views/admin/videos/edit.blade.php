@extends('layoutes.admin.mastar')
@section('title',trans('videos.plural'))
@section('bredcrumb')
    <div class="video-title">
        <div class="row">
            <div class="col-6">
                <h3>{{trans('videos.edit_video')}}</h3>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashbord') }}"><i data-feather="home"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('videos.index') }}">{{trans('videos.plural')}}</a></li>
                    <li class="breadcrumb-item active">{{trans('videos.edit_video')}}</li>
                </ol>
            </div>
        </div>
    </div>
@stop
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        {!! Form::model($video, ['route' => ['videos.update', $video->id], 'method' => 'patch', 'files' => true]) !!}
                        @include('admin.videos.fields')
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
