<div class="row">
    <!-- invoice_id -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('invoice_id', __('payments.fields.invoice')) !!}
        {!! Form::select('invoice_id', $invoices, null, ['class'=>'form-control']) !!}
    </div>

    <!-- provider -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('provider', __('payments.fields.provider')) !!}
        {!! Form::text('provider', null, ['class'=>'form-control']) !!}
    </div>

    <!-- transaction_id -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('transaction_id', __('payments.fields.transaction_id')) !!}
        {!! Form::text('transaction_id', null, ['class'=>'form-control']) !!}
    </div>

    <!-- status -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('status', __('payments.fields.status')) !!}
        {!! Form::select('status', ['pending'=>'Pending','success'=>'Success','failed'=>'Failed'], null, ['class'=>'form-control']) !!}
    </div>

    <!-- Submit -->
    <div class="form-group col-sm-12">
        <div class="btn-showcase">
            {!! Form::submit(__('lang.save'), ['class' => 'btn btn-primary']) !!}
            <a href="{{ route('payments.index') }}" class="btn btn-warning">{{ __('lang.cancel') }}</a>
        </div>
    </div>
</div>
