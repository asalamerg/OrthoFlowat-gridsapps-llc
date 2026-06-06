<div class="row">
    <!-- user_id -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('user_id', __('notifications.fields.user')) !!}
        {!! Form::select('user_id', $users, null, ['class'=>'form-control']) !!}
    </div>

    <!-- application_id -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('application_id', __('notifications.fields.application')) !!}
        {!! Form::select('application_id', $applications, null, ['class'=>'form-control']) !!}
    </div>

    <!-- channel -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('channel', __('notifications.fields.channel')) !!}
        {!! Form::select('channel', ['sms'=>'SMS','email'=>'Email','whatsapp'=>'Whatsapp'], null, ['class'=>'form-control']) !!}
    </div>

    <!-- message -->
    <div class="form-group col-sm-12 mb-3">
        {!! Form::label('message', __('notifications.fields.message')) !!}
        {!! Form::textarea('message', null, ['class'=>'form-control','rows'=>3]) !!}
    </div>

    <!-- status -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('status', __('notifications.fields.status')) !!}
        {!! Form::select('status', ['sent'=>'Sent','failed'=>'Failed'], null, ['class'=>'form-control']) !!}
    </div>

    <!-- Submit -->
    <div class="form-group col-sm-12">
        <div class="btn-showcase">
            {!! Form::submit(__('lang.save'), ['class' => 'btn btn-primary']) !!}
            <a href="{{ route('notification-logs.index') }}" class="btn btn-warning">{{ __('lang.cancel') }}</a>
        </div>
    </div>
</div>
