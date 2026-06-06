@extends('layoutes.admin.mastar')
@section('title','Edit ' . $speak_language->title)
@section('bredcrumb')
    <div class="page-title">
        <div class="row">
            <div class="col-12">
                <h3>{{trans('words.speak_languages')}}</h3>
            </div>
            <div class="col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">{{trans('words.speak_languages')}}</li>
                    <li class="breadcrumb-item">Edit {{$speak_language->title}}</li>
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
                        {!! Form::model($speak_language, ['route' => ['speak_languages.update',$speak_language->id], 'method' => 'patch', 'files' => true]) !!}
                        <input type="hidden" value="{{$speak_language->id}}" name="id">

                        @include('admin.speak_languages.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
