<div class="row">
    <div class="form-group col-sm-12 col-lg-4 mb-3">
        {!! Form::label('chat_widget_whatsapp_label', __('settings.chat_widget_whatsapp_label').' :') !!}
        {!! Form::text('chat_widget_whatsapp_label', setting('chat_widget_whatsapp_label'), ['class' => 'form-control  '. ($errors->has('chat_widget_whatsapp_label')?' is-invalid ':'')]) !!}
        @if ($errors->has('chat_widget_whatsapp_label'))
            <span class="invalid-feedback">
            <small class="text-danger">{{ $errors->first('chat_widget_whatsapp_label') }}</small>
        </span>
        @endif
    </div>
    <div class="form-group col-sm-12 col-lg-4 mb-3">
        {!! Form::label('chat_widget_whatsapp_number', __('settings.chat_widget_whatsapp_number').' :') !!}
        {!! Form::text('chat_widget_whatsapp_number', setting('chat_widget_whatsapp_number'), ['class' => 'form-control  '. ($errors->has('chat_widget_whatsapp_number')?' is-invalid ':'')]) !!}
        @if ($errors->has('chat_widget_whatsapp_number'))
            <span class="invalid-feedback">
            <small class="text-danger">{{ $errors->first('chat_widget_whatsapp_number') }}</small>
        </span>
        @endif
    </div>

</div>
