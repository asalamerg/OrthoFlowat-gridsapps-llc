<div class="row">

    <!-- Name -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('name', __('marketing_campaigns.fields.name') . ' *') !!}
        {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name') ? ' is-invalid' : '')]) !!}
        @error('name')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Channel -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('channel', __('marketing_campaigns.fields.channel') . ' *') !!}
        {!! Form::select('channel', [
            'email' => __('marketing_campaigns.channels.email'),
            'sms' => __('marketing_campaigns.channels.sms'),
            'whatsapp' => __('marketing_campaigns.channels.whatsapp'),
            'ads' => __('marketing_campaigns.channels.ads'),
        ], null, ['class' => 'form-control' . ($errors->has('channel') ? ' is-invalid' : ''), 'placeholder' => __('lang.select')]) !!}
        @error('channel')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Target Segment -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('target_segment', __('marketing_campaigns.fields.target_segment')) !!}
        {!! Form::text('target_segment', null, ['class' => 'form-control' . ($errors->has('target_segment') ? ' is-invalid' : '')]) !!}
        @error('target_segment')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Start Date -->
    <div class="form-group col-sm-3 mb-3">
        {!! Form::label('start_date', __('marketing_campaigns.fields.start_date')) !!}
        {!! Form::date('start_date', null, ['class' => 'form-control' . ($errors->has('start_date') ? ' is-invalid' : '')]) !!}
        @error('start_date')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- End Date -->
    <div class="form-group col-sm-3 mb-3">
        {!! Form::label('end_date', __('marketing_campaigns.fields.end_date')) !!}
        {!! Form::date('end_date', null, ['class' => 'form-control' . ($errors->has('end_date') ? ' is-invalid' : '')]) !!}
        @error('end_date')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Status -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('status', __('marketing_campaigns.fields.status')) !!}
        {!! Form::select('status', [
            'draft' => __('marketing_campaigns.statuses.draft'),
            'active' => __('marketing_campaigns.statuses.active'),
            'completed' => __('marketing_campaigns.statuses.completed'),
        ], null, ['class' => 'form-control' . ($errors->has('status') ? ' is-invalid' : ''), 'placeholder' => __('lang.select')]) !!}
        @error('status')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Opens -->
    <div class="form-group col-sm-2 mb-3">
        {!! Form::label('opens', __('marketing_campaigns.fields.opens')) !!}
        {!! Form::number('opens', null, ['class' => 'form-control' . ($errors->has('opens') ? ' is-invalid' : ''), 'min' => 0]) !!}
        @error('opens')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Clicks -->
    <div class="form-group col-sm-2 mb-3">
        {!! Form::label('clicks', __('marketing_campaigns.fields.clicks')) !!}
        {!! Form::number('clicks', null, ['class' => 'form-control' . ($errors->has('clicks') ? ' is-invalid' : ''), 'min' => 0]) !!}
        @error('clicks')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>

    <!-- Conversions -->
    <div class="form-group col-sm-2 mb-3">
        {!! Form::label('conversions', __('marketing_campaigns.fields.conversions')) !!}
        {!! Form::number('conversions', null, ['class' => 'form-control' . ($errors->has('conversions') ? ' is-invalid' : ''), 'min' => 0]) !!}
        @error('conversions')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
    </div>


    <!-- Created By -->
<div class="form-group col-sm-6 mb-3">
    {!! Form::label('created_by', __('marketing_campaigns.fields.created_by') . ' *') !!}
    {!! Form::select('created_by', \App\Models\Employee::pluck('name', 'id'), null, [
        'class' => 'form-control' . ($errors->has('created_by') ? ' is-invalid' : ''),
        'placeholder' => __('lang.select')
    ]) !!}
    @error('created_by')<span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>@enderror
</div>



    <!-- Submit Buttons -->
    <div class="form-group col-sm-12 mt-3">
        <div class="btn-showcase">
            {!! Form::submit(__('lang.save'), ['class' => 'btn btn-primary']) !!}
            <input type="reset" class="btn btn-light" value="{{ __('lang.reset') }}">
            <a href="{{ route('marketing_campaigns.index') }}" class="btn btn-warning">{{ __('lang.cancel') }}</a>
        </div>
    </div>

</div>

@push('css')
<!-- Optional: Add custom CSS here -->
@endpush

@push('vendor-scripts')
<!-- Optional: Vendor Scripts if needed -->
@endpush
