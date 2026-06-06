@extends('layoutes.admin.mastar')
@section('title',trans('EBook/book_pages.plural'))
@section('bredcrumb')
    <div class="unit-title">
        <div class="row">
            <div class="col-12">
                <h3>{{trans('EBook/book_pages.plural') }}  ({{$lesson->title}})</h3>
            </div>
            <div class="col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashbord') }}"><i data-feather="home"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('e-books.books.index') }}">{{ __('EBook/books.plural')  }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('e-books.units.index',['book_id'=>$lesson->unit->book_id]) }}">{{ __('EBook/units.plural')  }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('e-books.lessons.index',['unit_id'=>$lesson->unit_id]) }}">{{ __('EBook/lessons.plural')  }}</a></li>
                    <li class="breadcrumb-item active">{{ __('EBook/book_pages.plural') }}</li>
                </ol>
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
    {{-- book_page Css files --}}
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/tables/datatable/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/tables/datatable/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/tables/datatable/buttons.bootstrap4.min.css')}}">
@endsection
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">

                    <div class="card-header d-sm-flex d-block">

                         @can('create_e_books_book_pages')
                            <a href="{{route('e-books.book_pages.create',['lesson_id'=>request('lesson_id')])}}" class="btn btn-primary">
                                <i class="fa fa-plus"></i>
                                {{trans('EBook/book_pages.add_book_page')}}
                            </a>
                         @endcan
                    </div>
                    <div class="card-body">

                        <div class="table-responsive">

                            @include('admin.e-books.book_pages.table')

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
    <script src="/vendor/datatables/buttons.server-side.js"></script>
@endpush
