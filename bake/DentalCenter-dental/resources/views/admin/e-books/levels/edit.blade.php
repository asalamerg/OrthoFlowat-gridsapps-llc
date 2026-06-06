@extends('layoutes.admin.mastar')
@section('title',trans('lang.edit'). ' '. $level->title)
@section('bredcrumb')
    <div class="level-title">
        <div class="row">
            <div class="col-12">
                <h3>{{trans('words.levels')}}</h3>
            </div>
            <div class="col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">{{trans('EBook/levels.plural')}}</li>
                    <li class="breadcrumb-item">{{trans('lang.edit')}} {{$level->title}}</li>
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
                        {!! Form::model($level, ['route' => ['e-books.levels.update', $level->id], 'method' => 'patch', 'files' => true]) !!}

                        <input type="hidden" value="{{$level->id}}" name="id">

                        @include('admin.e-books.levels.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
