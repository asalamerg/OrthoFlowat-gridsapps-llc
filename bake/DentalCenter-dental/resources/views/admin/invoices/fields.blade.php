<div class="row">
    <!-- application_id -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('application_id', __(key: 'invoices.fields.application')) !!}
        {!! Form::select('application_id', \App\Models\Application::pluck('id','id')->toArray(), null, ['class'=>'form-control']) !!}
    </div>

    <!-- amount -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('amount', __('invoices.fields.amount')) !!}
        {!! Form::number('amount', null, ['class'=>'form-control','step'=>'0.01']) !!}
    </div>

    <!-- currency -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('currency', __('invoices.fields.currency')) !!}
        {!! Form::text('currency', null, ['class'=>'form-control']) !!}
    </div>

    <!-- status -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('status', __('invoices.fields.status')) !!}
        {!! Form::select('status', ['pending'=>'Pending','paid'=>'Paid','failed'=>'Failed'], null, ['class'=>'form-control']) !!}
    </div>

    <!-- Submit -->
    <div class="form-group col-sm-12">
        <div class="btn-showcase">
            {!! Form::submit(__('lang.save'), ['class' => 'btn btn-primary']) !!}
            <a href="{{ route('invoices.index') }}" class="btn btn-warning">{{ __('lang.cancel') }}</a>
        </div>
    </div>
</div>
