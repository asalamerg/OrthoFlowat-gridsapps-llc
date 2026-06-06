<div class="row">

    <div class="form-group col-sm-12 col-lg-4 mb-3">
        {!! Form::label('MAILCHIMP_DRIVER', __('settings.MAILCHIMP_DRIVER').' :') !!}
        {!! Form::select('MAILCHIMP_DRIVER',['api'=>'API','log'=>'Log'], setting('MAILCHIMP_DRIVER'), ['class' => 'form-control default-select  '. ($errors->has('MAILCHIMP_DRIVER')?' is-invalid ':'')]) !!}
        @if ($errors->has('MAILCHIMP_DRIVER'))
            <span class="invalid-feedback">
            <small class="text-danger">{{ $errors->first('MAILCHIMP_DRIVER') }}</small>
        </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-4 mb-3">
        {!! Form::label('MAILCHIMP_APIKEY', __('settings.MAILCHIMP_APIKEY').' :') !!}
        {!! Form::text('MAILCHIMP_APIKEY', setting('MAILCHIMP_APIKEY'), ['class' => 'form-control  '. ($errors->has('MAILCHIMP_APIKEY')?' is-invalid ':'')]) !!}
        @if ($errors->has('MAILCHIMP_APIKEY'))
            <span class="invalid-feedback">
            <small class="text-danger">{{ $errors->first('MAILCHIMP_APIKEY') }}</small>
        </span>
        @endif
    </div>
    <div class="form-group col-sm-12 col-lg-4 mb-3">
        {!! Form::label('MAILCHIMP_LIST_ID', __('settings.MAILCHIMP_LIST_ID').' :') !!}
        {!! Form::text('MAILCHIMP_LIST_ID', setting('MAILCHIMP_LIST_ID'), ['class' => 'form-control  '. ($errors->has('MAILCHIMP_LIST_ID')?' is-invalid ':'')]) !!}
        @if ($errors->has('MAILCHIMP_LIST_ID'))
            <span class="invalid-feedback">
            <small class="text-danger">{{ $errors->first('MAILCHIMP_LIST_ID') }}</small>
        </span>
        @endif
    </div>

</div>
