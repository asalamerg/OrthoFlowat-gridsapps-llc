@extends('layoutes.admin.mastar')
@section('title', 'Create New Before After')
@section('bredcrumb')
<div class="before-after-title">
    <div class="row">
        <div class="col-6">
            <h3>{{trans('before_afters.plural')}}</h3>
        </div>
        <div class="col-6">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">{{trans('before_afters.plural')}}</li>
                <li class="breadcrumb-item">{{trans('before_afters.add_before_after')}}</li>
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
                            <h4 class="card-title mb-2"> {{trans('lang.add_new')}} </h4>
                        </div>
                    </div>
                    <div class="card-body ">
                        {!! Form::open(['route' => 'before_afters.store', 'files' => true]) !!}

                        @include('admin.before_afters.fields')

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@stop