<div class="row">
    <div class="col-sm-12">
        <h5 class="mb-3 text-primary border-bottom pb-2">{{ __('appointments.singular') }}</h5>
        <div class="row">
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('patient_id', __('patients.singular')) !!}
                {!! Form::select('patient_id', $patients?->pluck('name', 'id')->prepend(__('lang.select'), '') ?? [], null, ['class' => 'form-control default-select ' . ($errors->has('patient_id') ? ' is-invalid' : ''), 'id' => 'patient_id']) !!}
                @error('patient_id')
                    <span class="invalid-feedback" role="alert"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('doctor_id', __('doctors.singular')) !!}
                {!! Form::select('doctor_id', $doctors?->pluck('name', 'id')->prepend(__('lang.select'), '') ?? [], null, ['class' => 'form-control default-select ' . ($errors->has('doctor_id') ? ' is-invalid' : ''), 'id' => 'doctor_id']) !!}
                @error('doctor_id')
                    <span class="invalid-feedback" role="alert"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('related_service_id', __('services.singular')) !!}
                {!! Form::select('related_service_id', $services?->pluck('title', 'id')->prepend(__('lang.select'), '') ?? [], null, ['class' => 'form-control default-select ' . ($errors->has('related_service_id') ? ' is-invalid' : ''), 'id' => 'related_service_id']) !!}
                @error('related_service_id')
                    <span class="invalid-feedback" role="alert"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('date', __('appointments.fields.date') ?? 'Date') !!}
                {!! Form::date('date', old('date', isset($appointment) && $appointment->date ? \Carbon\Carbon::parse($appointment->date)->format('Y-m-d') : null), ['class' => 'form-control' . ($errors->has('date') ? ' is-invalid' : '')]) !!}
                @error('date')
                    <span class="invalid-feedback" role="alert"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('start_time', __('appointments.fields.start_time') ?? 'Start Time') !!}
                {!! Form::time('start_time', old('start_time', isset($appointment) && $appointment->start_time ? \Carbon\Carbon::parse($appointment->start_time)->format('H:i') : null), ['class' => 'form-control' . ($errors->has('start_time') ? ' is-invalid' : '')]) !!}
                @error('start_time')
                    <span class="invalid-feedback" role="alert"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('end_time', __('appointments.fields.end_time') ?? 'End Time') !!}
                {!! Form::time('end_time', old('end_time', isset($appointment) && $appointment->end_time ? \Carbon\Carbon::parse($appointment->end_time)->format('H:i') : null), ['class' => 'form-control' . ($errors->has('end_time') ? ' is-invalid' : '')]) !!}
                @error('end_time')
                    <span class="invalid-feedback" role="alert"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('source', __('patients.source')) !!}
                {!! Form::text('source', null, ['class' => 'form-control' . ($errors->has('source') ? ' is-invalid' : '')]) !!}
                @error('source')
                    <span class="invalid-feedback" role="alert"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('meeting_link', __('appointments.fields.meeting_link')) !!}
                {!! Form::url('meeting_link', null, ['class' => 'form-control' . ($errors->has('meeting_link') ? ' is-invalid' : ''), 'placeholder' => 'https://meet.example.com/abc']) !!}
                @error('meeting_link')
                    <span class="invalid-feedback" role="alert"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('consultant_id', __('appointments.fields.consultant_id')) !!}
                {!! Form::select('consultant_id', $consultants?->pluck('name', 'id')->prepend(__('lang.select'), '') ?? [], null, ['class' => 'form-control default-select ' . ($errors->has('consultant_id') ? ' is-invalid' : ''), 'id' => 'consultant_id']) !!}
                @error('consultant_id')
                    <span class="invalid-feedback" role="alert"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('status', __('appointments.fields.status')) !!}
                {!! Form::select('status', array_combine(\App\Models\Appointment::STATUSES, array_map(fn($s) => __('appointments.status.' . $s) ?? ucfirst(str_replace('_', ' ', $s)), \App\Models\Appointment::STATUSES)), null, ['class' => 'form-control default-select ' . ($errors->has('status') ? ' is-invalid' : '')]) !!}
                @error('status')
                    <span class="invalid-feedback" role="alert"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <div class="form-group col-sm-12 mb-3">
                {!! Form::label('notes', __('appointments.fields.notes') ?? 'Notes') !!}
                {!! Form::textarea('notes', null, ['class' => 'form-control' . ($errors->has('notes') ? ' is-invalid' : ''), 'rows' => 3]) !!}
                @error('notes')
                    <span class="invalid-feedback" role="alert"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>
        </div>

        <h5 class="mb-3 mt-4 text-warning border-bottom pb-2">{{ __('appointments.fields.guest_info') ?? 'Guest Info' }}</h5>
        <div class="row">
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('client_name', __('appointments.fields.client_name')) !!}
                {!! Form::text('client_name', null, ['class' => 'form-control' . ($errors->has('client_name') ? ' is-invalid' : '')]) !!}
                @error('client_name')
                    <span class="invalid-feedback" role="alert"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('client_email', __('appointments.fields.client_email')) !!}
                {!! Form::email('client_email', null, ['class' => 'form-control' . ($errors->has('client_email') ? ' is-invalid' : '')]) !!}
                @error('client_email')
                    <span class="invalid-feedback" role="alert"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('client_phone', __('appointments.fields.client_phone')) !!}
                {!! Form::text('client_phone', null, ['class' => 'form-control' . ($errors->has('client_phone') ? ' is-invalid' : '')]) !!}
                @error('client_phone')
                    <span class="invalid-feedback" role="alert"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>
        </div>

        <div class="row">
            <div class="form-group col-sm-12 col-lg-12 mt-4">
                <div class="btn-showcase">
                    {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
                    <input class="btn btn-light" type="reset" value="{{ ucfirst(__('lang.reset')) }}">
                    <a href="{{ route('appointments.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
                </div>
            </div>
        </div>
    </div>
</div>
