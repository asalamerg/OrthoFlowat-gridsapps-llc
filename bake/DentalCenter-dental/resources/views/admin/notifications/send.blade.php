@extends('layoutes.admin.mastar')
@section('title', 'Send Notifications')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">

                        <form action="{{ route('notify.send') }}" method="GET" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="form-group col-sm-6 col-lg-6 mb-3">
                                    <label for="title">{{ trans('notifications.fields.title') }}</label>
                                    <input required="required" name="title" type="text"
                                        class="form-control @error('title') is-invalid @enderror" id="title"
                                        placeholder="Enter title">
                                    @error('title')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group col-sm-6 col-lg-6 mb-3">
                                    <label for="subject">{{ trans('notifications.fields.subject') }}</label>
                                    <input required="required" name="subject" type="text"
                                        class="form-control @error('subject') is-invalid @enderror" id="subject"
                                        placeholder="Enter subject">
                                    @error('subject')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group col-sm-6 col-lg-6 mb-3">
                                    <label for="email">{{ trans('notifications.fields.email') }}</label>
                                    <input required="required" name="email" type="email"
                                        class="form-control @error('email') is-invalid @enderror" id="email"
                                        placeholder="Enter email">
                                    @error('email')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group col-sm-6 col-lg-6 mb-3">
                                    <label for="message">{{ trans('notifications.fields.message') }}</label>
                                    <textarea required="required" name="message" class="form-control @error('message') is-invalid @enderror" id="message"
                                        placeholder="Enter Message"></textarea>
                                    @error('message')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group col-sm-12 mb-3">
                                    <div class="form-group">
                                        <input type="submit" class="btn btn-primary" value="Send">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


@stop
