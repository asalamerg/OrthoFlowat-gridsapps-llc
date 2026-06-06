@extends('layoutes.admin.mastar')
@section('title','Edit ' . $marketing_campaign->title)
@section('bredcrumb')
    <div class="partner-title">
        <div class="row">
            <div class="col-6">
                <h3>{{trans('words.marketing_campaigns')}}</h3>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">{{trans('words.marketing_campaigns')}}</li>
                    <li class="breadcrumb-item">Edit {{$marketing_campaign->title}}</li>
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
                        {!! Form::model($marketing_campaign, ['route' => ['marketing_campaigns.update', $marketing_campaign->id], 'method' => 'patch', 'files' => true]) !!}

                        <input type="hidden" value="{{$marketing_campaign->id}}" name="id">

                        @include('admin.marketing_campaigns.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
