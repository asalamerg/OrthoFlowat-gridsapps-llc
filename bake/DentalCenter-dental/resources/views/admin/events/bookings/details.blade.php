@extends('layoutes.admin.mastar')
@section('title','Booking Details')
@section('bredcrumb')
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h3>Booking Details</h3>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    {{--                    <li class="breadcrumb-item"><a href="index.html"><i data-feather="home"></i></a></li>--}}
                    <li class="breadcrumb-item">Booking Details</li>
                    {{--                    <li class="breadcrumb-item active">Default</li>--}}
                </ol>
            </div>
        </div>
    </div>

@stop
@section('styles')
    <link rel="stylesheet" type="text/css" href="//cdn.datatables.net/1.10.16/css/jquery.dataTables.css">
@stop
@section('content')
    <table id="datatable" class="table table-striped">
        <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Event Name</th>
            <th scope="col">Ticket ID</th>
            <th scope="col">Amount</th>
            <th scope="col">User Name</th>
            <th scope="col">Email</th>
            <th scope="col">Payment Method</th>
            <th scope="col">Payment Status</th>
        </tr>
        </thead>
        <tbody>
            <tr>
                <th scope="row">{{$details->id}}</th>
                <td>{{$details->event->title}}</td>
                <td>{{$details->ticket_id}}</td>
                <td>${{$details->event->ticket_cost}}</td>
                <td>{{$details->user->name}}</td>
                <td>{{$details->user->email}}</td>
                <td>{{$details->payment_method}}</td>
                <td>{{$details->payment_status}}</td>
            </tr>
        </tbody>
    </table>
@stop
@section('scripts')
    <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/1.10.16/js/jquery.dataTables.js"></script>
    <script>
        $(document).ready( function () {
            $('#datatable').DataTable();
            $('.btn_confirm').on('click',function(){
                return confirm('Are You Sure ?');
            });
        });
    </script>
@stop

