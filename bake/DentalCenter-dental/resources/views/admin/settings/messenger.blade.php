<div class="row">
    <div class="form-group col-sm-12 col-lg-4 mb-3">
        {!! Form::label('chat_widget_messenger_label', __('settings.chat_widget_messenger_label').' :') !!}
        {!! Form::text('chat_widget_messenger_label', setting('chat_widget_messenger_label'), ['class' => 'form-control  '. ($errors->has('chat_widget_messenger_label')?' is-invalid ':'')]) !!}
        @if ($errors->has('chat_widget_messenger_label'))
            <span class="invalid-feedback">
            <small class="text-danger">{{ $errors->first('chat_widget_messenger_label') }}</small>
        </span>
        @endif
    </div>
    <div class="form-group col-sm-12 col-lg-4 mb-3">
        {!! Form::label('chat_widget_messenger_id', __('settings.chat_widget_messenger_id').' :') !!}
        {!! Form::text('chat_widget_messenger_id', setting('chat_widget_messenger_id'), ['class' => 'form-control  '. ($errors->has('chat_widget_messenger_id')?' is-invalid ':'')]) !!}
        @if ($errors->has('chat_widget_messenger_id'))
            <span class="invalid-feedback">
            <small class="text-danger">{{ $errors->first('chat_widget_messenger_id') }}</small>
        </span>
        @endif
    </div>

</div>
