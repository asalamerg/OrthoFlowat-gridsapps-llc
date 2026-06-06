@extends('layoutes.admin.mastar')
@section('title', __('surveys.add_new'))
@section('bredcrumb')
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h3>{{ __('surveys.add_new') }}</h3>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashbord') }}"><i data-feather="home"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('surveys.index') }}">{{ __('surveys.plural') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('surveys.add_new') }}</li>
                </ol>
            </div>
        </div>
    </div>
@stop

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h5>{{ __('surveys.basic_info') }}</h5>
                    </div>
                    <div class="card-body">
                        {!! Form::open(['route' => 'surveys.store', 'method' => 'POST']) !!}
                        
                        <div class="row">
                            <!-- Title -->
                            <div class="form-group col-md-6 mb-3">
                                {!! Form::label('title', __('surveys.fields.title') . '*') !!}
                                {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title') ? ' is-invalid' : ''), 'required']) !!}
                                @error('title')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="form-group col-md-6 mb-3">
                                {!! Form::label('status', __('surveys.fields.status')) !!}
                                {!! Form::select('status', __('surveys.status_options'), 'draft', ['class' => 'form-control']) !!}
                            </div>

                            <!-- Description -->
                            <div class="form-group col-md-12 mb-3">
                                {!! Form::label('description', __('surveys.fields.description')) !!}
                                {!! Form::textarea('description', null, ['class' => 'form-control', 'rows' => 3]) !!}
                            </div>

                            <!-- Start Date -->
                            <div class="form-group col-md-6 mb-3">
                                {!! Form::label('start_date', __('surveys.fields.start_date')) !!}
                                {!! Form::datetimeLocal('start_date', null, ['class' => 'form-control']) !!}
                            </div>

                            <!-- End Date -->
                            <div class="form-group col-md-6 mb-3">
                                {!! Form::label('end_date', __('surveys.fields.end_date')) !!}
                                {!! Form::datetimeLocal('end_date', null, ['class' => 'form-control']) !!}
                            </div>

                            <!-- Response Settings -->
                            <div class="col-12 mb-3">
                                <h5>{{ __('surveys.response_settings') }}</h5>
                            </div>

                            <div class="form-group col-md-4 mb-3">
                                <div class="form-check">
                                    {!! Form::checkbox('allow_anonymous', 1, true, ['class' => 'form-check-input', 'id' => 'allow_anonymous']) !!}
                                    {!! Form::label('allow_anonymous', __('surveys.fields.allow_anonymous'), ['class' => 'form-check-label']) !!}
                                </div>
                            </div>

                            <div class="form-group col-md-4 mb-3">
                                <div class="form-check">
                                    {!! Form::checkbox('allow_multiple', 1, false, ['class' => 'form-check-input', 'id' => 'allow_multiple']) !!}
                                    {!! Form::label('allow_multiple', __('surveys.fields.allow_multiple'), ['class' => 'form-check-label']) !!}
                                </div>
                            </div>

                            <div class="form-group col-md-4 mb-3">
                                <div class="form-check">
                                    {!! Form::checkbox('show_progress', 1, true, ['class' => 'form-check-input', 'id' => 'show_progress']) !!}
                                    {!! Form::label('show_progress', __('surveys.fields.show_progress'), ['class' => 'form-check-label']) !!}
                                </div>
                            </div>

                            <!-- Max Responses -->
                            <div class="form-group col-md-6 mb-3">
                                {!! Form::label('max_responses', __('surveys.fields.max_responses')) !!}
                                {!! Form::number('max_responses', null, ['class' => 'form-control', 'min' => 0, 'placeholder' => 'Leave empty for unlimited']) !!}
                            </div>

                            <!-- Success Message -->
                            <div class="form-group col-md-12 mb-3">
                                {!! Form::label('success_message', __('surveys.fields.success_message')) !!}
                                {!! Form::textarea('success_message', 'Thank you for completing this survey!', ['class' => 'form-control', 'rows' => 2]) !!}
                            </div>

                            <!-- Redirect URL -->
                            <div class="form-group col-md-6 mb-3">
                                {!! Form::label('redirect_url', __('surveys.fields.redirect_url')) !!}
                                {!! Form::url('redirect_url', null, ['class' => 'form-control', 'placeholder' => 'https://example.com']) !!}
                            </div>
                        </div>

                        <div class="form-group mt-3">
                            {!! Form::submit(__('lang.save') . ' & ' . __('surveys.add_question'), ['class' => 'btn btn-primary']) !!}
                            <a href="{{ route('surveys.index') }}" class="btn btn-secondary">{{ __('lang.cancel') }}</a>
                        </div>

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
