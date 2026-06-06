@extends('layoutes.admin.mastar')
@section('title', trans('fcm_notifications.plural'))
@section('bredcrumb')
    <div class="book-title">
        <div class="row">
            <div class="col-12">
                <h3>{{trans('fcm_notifications.plural')}}</h3>
            </div>
        </div>
    </div>

@stop
@section('styles')
    <link rel="stylesheet" type="text/css" href="//cdn.datatables.net/1.10.16/css/jquery.dataTables.css">
    <style>
        .buttons-print, .buttons-reload  {
            width: 70px;
            font-size: 10px;
            padding: 2px;
            word-break: break-all;
            line-height: 2;
        }
        .buttons-csv, .buttons-excel {
            width: 95px;
            font-size: 10px;
            padding: 2px;
            word-break: break-all;
            line-height: 2;
        }
        div.dt-buttons {
            margin-top: 5px;
            margin-left: 10px;
        }


    </style>
@stop
@section('vendor-style')
    {{-- Page Css files --}}
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/tables/datatable/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/tables/datatable/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/tables/datatable/buttons.bootstrap4.min.css')}}">
@endsection
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">

                        <form action="{{ route('fcm_notify.send') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="form-group col-sm-12 col-lg-12 mb-3">
                                    <label for="title">{{ trans('fcm_notifications.fields.title') }}</label>
                                    <input required="required" name="title" type="text"
                                           class="form-control @error('title') is-invalid @enderror" id="title"
                                           placeholder="Enter title">
                                    @error('title')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>


                                <div class="form-group col-sm-12 col-lg-12 mb-3">
                                    <label for="body">{{ trans('fcm_notifications.fields.body') }}</label>
                                    <textarea required="required" name="body"
                                              class="form-control @error('body') is-invalid @enderror"
                                              id="body"></textarea>
                                    @error('body')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group col-sm-12 col-lg-12 mb-3">
                                    <label for="date">{{ trans('fcm_notifications.fields.date') }}</label>
                                    <input required="required" name="date" type="datetime-local"
                                           class="form-control @error('date') is-invalid @enderror" id="date"
                                           >
                                    @error('date')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- type Field -->
                                <div class="form-group col-sm-12 col-lg-12 mb-3">
                                    {!! Form::label('type', __('lang.type')) !!}
                                    {!! Form::select(
                                        'type',
                                        ['product'=>'product','blog'=>'blog','service'=>'service','article'=>'article'],
                                        null,
                                        ['id'=>'type','class' => 'form-control default-select ' . ($errors->has('item_type_id') ? ' is-invalid ' : '')],
                                    ) !!}
                                    @if ($errors->has('type'))
                                        <span class="invalid-feedback">
                                            <small class="text-danger">{{ $errors->first('type') }}</small>

                                        </span>
                                    @endif
                                </div>

                                <!-- item_type_id Field -->
                                <div id="product_div" class="form-group col-sm-12 col-lg-12 mb-3">
                                    {!! Form::label('item_type_id', __('products.plural')) !!}
                                    {!! Form::select(
                                        'item_type_id',
                                        \App\Models\Product::listsTranslations('title')->pluck('title', 'id')->toArray(),
                                        null,
                                        ['id'=>'product','onchange'=>'handelType("product")','class' => 'form-control default-select ' . ($errors->has('item_type_id') ? ' is-invalid ' : '')],
                                    ) !!}
                                    @if ($errors->has('item_type_id'))
                                        <span class="invalid-feedback">
                                            <small class="text-danger">{{ $errors->first('item_type_id') }}</small>

                                        </span>
                                    @endif
                                </div>

                                <!-- item_type_id Field -->
                                <div id="blog_div" class="form-group col-sm-12 col-lg-12 mb-3">
                                    {!! Form::label('item_type_id', __('blogs.plural')) !!}
                                    {!! Form::select(
                                        'item_type_id',
                                        \App\Models\Blog::listsTranslations('title')->pluck('title', 'id')->toArray(),
                                        null,
                                        ['id'=>'blog','onchange'=>'handelType("blog")','class' => 'form-control default-select ' . ($errors->has('item_type_id') ? ' is-invalid ' : '')],
                                    ) !!}
                                    @if ($errors->has('item_type_id'))
                                        <span class="invalid-feedback">
                                            <small class="text-danger">{{ $errors->first('item_type_id') }}</small>

                                        </span>
                                    @endif
                                </div>
                                <div id="service_div" class="form-group col-sm-12 col-lg-12 mb-3">
                                    {!! Form::label('item_type_id', __('services.plural')) !!}
                                    {!! Form::select(
                                        'item_type_id',
                                        \App\Models\Services::listsTranslations('title')->pluck('title', 'id')->toArray(),
                                        null,
                                        ['id'=>'service','onchange'=>'handelType("service")','class' => 'form-control default-select ' . ($errors->has('item_type_id') ? ' is-invalid ' : '')],
                                    ) !!}
                                    @if ($errors->has('item_type_id'))
                                        <span class="invalid-feedback">
                                            <small class="text-danger">{{ $errors->first('item_type_id') }}</small>

                                        </span>
                                    @endif
                                </div>
                                <div id="article_div" class="form-group col-sm-12 col-lg-12 mb-3">
                                    {!! Form::label('item_type_id', __('articles.plural')) !!}
                                    {!! Form::select(
                                        'item_type_id',
                                        \App\Models\Article::listsTranslations('title')->pluck('title', 'id')->toArray(),
                                        null,
                                        ['id'=>'article','onchange'=>'handelType("article")','class' => 'form-control default-select ' . ($errors->has('item_type_id') ? ' is-invalid ' : '')],
                                    ) !!}
                                    @if ($errors->has('item_type_id'))
                                        <span class="invalid-feedback">
                                            <small class="text-danger">{{ $errors->first('item_type_id') }}</small>

                                        </span>
                                    @endif
                                </div>

                                <input hidden="" id="item_type_id_final" name="item_type_id" value="">
                                <div class="form-group col-sm-12 mb-3">
                                    <div class="form-group">
                                        <input type="submit" class="btn btn-primary"
                                               value="{{trans('fcm_notifications.fields.send')}}">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-sm-12">
                <div class="card">

                    <div class="card-header d-sm-flex d-block">
                        <h3 class="text-white">{{trans('fcm_notifications.plural')}}</h3>
                    </div>
                    <div class="card-body">

                        <div class="table-responsive">

                            @include('admin.notifications.fcm.table')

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
    {{-- Vendor js files --}}
    <script src="{{ asset('assets/vendors/js/tables/datatable/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/tables/datatable/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/tables/datatable/responsive.bootstrap4.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/tables/datatable/datatables.buttons.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/tables/datatable/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/forms/validation/jquery.validate.min.js') }}"></script>
    @include('includes.notify.delete')
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.0.3/css/buttons.dataTables.min.css">
    <script src="https://cdn.datatables.net/buttons/1.0.3/js/dataTables.buttons.min.js"></script>
    <script src="{{ asset('vendor/datatables/buttons.server-side.js') }}"></script>

@endpush
@push('vendor-scripts')
    <script>
        handleDiv();
        handelType();
        $('#type').on('change', function () {
            handleDiv()
        });
        function handleDiv(){
            var type = $('#type').val();
            if (type == "blog") {
                $('#blog_div').show();
                $('#product_div').hide();
                $('#service_div').hide();
                $('#article_div').hide();

            } else if (type == "service") {
                $('#blog_div').hide();
                $('#product_div').hide();
                $('#article_div').hide();
                $('#service_div').show();
            }else if (type == "article") {
                $('#blog_div').hide();
                $('#product_div').hide();
                $('#article_div').show();
                $('#service_div').hide();
            } else {
                $('#blog_div').hide();
                $('#product_div').show();
                $('#service_div').hide();
                $('#article_div').hide();
            }
        }
        function handelType(type){
            if (type == "blog") {

                $('#item_type_id_final').val($('#blog').val());


            } else if (type == "service") {
                $('#item_type_id_final').val($('#service').val());

            }else if (type == "article") {
                $('#item_type_id_final').val($('#article').val());

            } else {
                $('#item_type_id_final').val($('#product').val());

            }
        }
    </script>
@endpush
