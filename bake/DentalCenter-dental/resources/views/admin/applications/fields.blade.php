<div class="row">
    <!-- type -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('type', __('applications.fields.type') . ' *') !!}
        {!! Form::select('type', ['new'=>'New','renewal'=>'Renewal'], null, ['class'=>'form-control']) !!}
    </div>

    <!-- center_id -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('center_id', __('applications.fields.center')) !!}
        {!! Form::select('center_id', \App\Models\Center::pluck('name','id')->toArray(), null, ['class'=>'form-control']) !!}
    </div>

    <!-- status -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('status', __('applications.fields.status')) !!}
        {!! Form::select('status', [
            'draft'=>'Draft','precheck'=>'Precheck','intake'=>'Intake',
            'review'=>'Review','inspection'=>'Inspection','payment_pending'=>'Payment Pending',
            'approved'=>'Approved','rejected'=>'Rejected','licensed'=>'Licensed'
        ], null, ['class'=>'form-control']) !!}
    </div>

    <!-- Submit -->
    <div class="form-group col-sm-12">
        <div class="btn-showcase">
            {!! Form::submit(__('lang.save'), ['class' => 'btn btn-primary']) !!}
            <a href="{{ route('applications.index') }}" class="btn btn-warning">{{ __('lang.cancel') }}</a>
        </div>
    </div>
</div>
