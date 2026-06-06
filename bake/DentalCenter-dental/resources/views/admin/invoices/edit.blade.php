@extends('layoutes.admin.mastar')
@section('title','Edit ' . $invoice->title)
@section('bredcrumb')
    <div class="partner-title">
        <div class="row">
            <div class="col-6">
                <h3>{{trans('words.invoices')}}</h3>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">{{trans('words.invoices')}}</li>
                    <li class="breadcrumb-item">Edit {{$invoice->title}}</li>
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
                        {!! Form::model($invoice, ['route' => ['invoices.update', $invoice->id], 'method' => 'patch', 'files' => true]) !!}

                        <input type="hidden" value="{{$invoice->id}}" name="id">

                        @include('admin.invoices.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
