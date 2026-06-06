<div class="row">

    <!-- firstName Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('firstName', __('request_quotes.fields.firstName')) !!}
        {!! Form::text('firstName', null, ['readonly'=>'readonly','class' => 'form-control' . ($errors->has('firstName')?' is-invalid':'')  ]) !!}
    </div>

    <!-- lastName Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('lastName', __('request_quotes.fields.lastName')) !!}
        {!! Form::text('lastName', null, ['readonly'=>'readonly','class' => 'form-control' . ($errors->has('lastName')?' is-invalid':'')  ]) !!}
    </div>

    <!-- email Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('email', __('request_quotes.fields.email')) !!}
        {!! Form::email('email', null, ['readonly'=>'readonly','class' => 'form-control' . ($errors->has('email')?' is-invalid':'')  ]) !!}
    </div>

    <!-- phone Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('phone', __('request_quotes.fields.phone')) !!}
        {!! Form::text('phone', null, ['readonly'=>'readonly','class' => 'form-control' . ($errors->has('phone')?' is-invalid':'')  ]) !!}
    </div>

    <!-- birthDate Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('birthDate', __('request_quotes.fields.birthDate')) !!}
        {!! Form::text('birthDate', null, ['readonly'=>'readonly','class' => 'form-control' . ($errors->has('birthDate')?' is-invalid':'')  ]) !!}
    </div>

    <!-- treatment Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('treatment', __('request_quotes.fields.treatment')) !!}
        {!! Form::text('treatment', null, ['readonly'=>'readonly','class' => 'form-control' . ($errors->has('treatment')?' is-invalid':'')  ]) !!}
    </div>

    <!-- selectedDays Field -->
    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('selectedDays', __('request_quotes.fields.selectedDays')) !!}
        @php
            $days = is_array($request_quote->selectedDays) ? implode(', ', $request_quote->selectedDays) : $request_quote->selectedDays;
        @endphp
        {!! Form::text('selectedDays_formatted', $days, ['readonly'=>'readonly','class' => 'form-control' ]) !!}
    </div>

    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('request_quotes.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
        </div>
    </div>

</div>
@include('includes.intltelinput')
@push('css')
@endpush
@push('vendor-scripts')
<script>
    initPhone('whatsapp_number');
</script>

@endpush
