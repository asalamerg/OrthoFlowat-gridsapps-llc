@extends('layoutes.admin.mastar')
@section('title','Reports')
@section('bredcrumb')
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h3>Report</h3>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    {{--                    <li class="breadcrumb-item"><a href="index.html"><i data-feather="home"></i></a></li>--}}
                    <li class="breadcrumb-item">Report</li>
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
    <div class="mt-4">
        <form action="{{route('eventBookings.getEventReport')}}" method="GET">
            <div class="row mt-3">
                <div class="col-4">
                    <div class="form-group">
                        <label>from</label>
                        <input value="{{old('from')}}" required="required" type="date" class="form-control" id="" name="from">
                    </div>
                </div>
                <div class="col-4">
                    <div class="form-group">
                        <label>to</label>
                        <input value="{{old('to')}} required="required" type="date" class="form-control" id="" name="to">
                    </div>
                </div>
                <div class="col-4">
                    <div class="form-group">
                        <label>Payment Status</label>
                        <select class="form-control" name="payment_status">
                            <option value="pending">Pending</option>
                            <option value="success">Success</option>
                        </select>
                    </div>
                </div>
                <div class="col-12 mt-3">
                    <div class="form-group">
                        <input type="submit" class="btn btn-success btn-block" value="Search" >
                    </div>
                </div>
            </div>
        </form>
    </div>

    <table id="datatable" class="table table-striped">
        <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Image</th>
            <th scope="col">Category</th>
            <th scope="col">Title</th>
            <th scope="col">Event Date</th>
            <th scope="col">Amount</th>
            <th scope="col">Payment Status</th>
        </tr>
        </thead>
        <tbody>
        @isset($details)
            @foreach($details as $event)
                <tr>
                    <th scope="row">{{$event->id}}</th>
                    <td><img width="100" src="{{$event->event->photo}}"></td>
                    <td>{{$event->event->category->name}}</td>
                    <td>{{$event->event->title}}</td>
                    <td>{{$event->event->date}}</td>
                    <td>{{$event->event->ticket_cost}}</td>
                    <td>{{$event->payment_status}}</td>
                </tr>
            @endforeach
        @endisset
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
