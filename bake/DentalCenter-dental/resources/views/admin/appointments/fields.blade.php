<div class="row">
    <div class="col-sm-12">
        <!-- New Booking Engine Fields -->
        <h5 class="mb-3 text-primary border-bottom pb-2">Booking Engine Fields</h5>
        <div class="row">
            <!-- patient_id Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('patient_id', 'Patient') !!}
                {!! Form::select('patient_id', ['' => 'Select Patient'] + ($patients ?? []), null, ['class' => 'form-control default-select '. ($errors->has('patient_id')?' is-invalid ':'')]) !!}
                @error('patient_id')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <!-- doctor_id Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('doctor_id', 'Doctor') !!}
                {!! Form::select('doctor_id', ['' => 'Select Doctor'] + ($doctors ?? []), null, ['class' => 'form-control default-select '. ($errors->has('doctor_id')?' is-invalid ':'')]) !!}
                @error('doctor_id')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <!-- related_service_id Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('related_service_id', 'Service') !!}
                {!! Form::select('related_service_id', ['' => 'Select Service'] + ($services ?? []), null, ['class' => 'form-control default-select '. ($errors->has('related_service_id')?' is-invalid ':'')]) !!}
                @error('related_service_id')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <!-- date Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('date', 'Date') !!}
                {!! Form::date('date', old('date', isset($appointment) && $appointment->date ? \Carbon\Carbon::parse($appointment->date)->format('Y-m-d') : null), ['class' => 'form-control' . ($errors->has('date') ? ' is-invalid' : '')]) !!}
                @error('date')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <!-- start_time Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('start_time', 'Start Time') !!}
                {!! Form::time('start_time', old('start_time', isset($appointment) && $appointment->start_time ? \Carbon\Carbon::parse($appointment->start_time)->format('H:i') : null), ['class' => 'form-control' . ($errors->has('start_time') ? ' is-invalid' : '')]) !!}
                @error('start_time')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <!-- end_time Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('end_time', 'End Time') !!}
                {!! Form::time('end_time', old('end_time', isset($appointment) && $appointment->end_time ? \Carbon\Carbon::parse($appointment->end_time)->format('H:i') : null), ['class' => 'form-control' . ($errors->has('end_time') ? ' is-invalid' : '')]) !!}
                @error('end_time')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <!-- source Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('source', 'Source (e.g. App, Web)') !!}
                {!! Form::text('source', null, ['class' => 'form-control' . ($errors->has('source') ? ' is-invalid' : '')]) !!}
                @error('source')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <!-- notes Field -->
            <div class="form-group col-sm-12 mb-3">
                {!! Form::label('notes', 'Notes') !!}
                {!! Form::textarea('notes', null, ['class' => 'form-control' . ($errors->has('notes') ? ' is-invalid' : ''), 'rows' => 3]) !!}
                @error('notes')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>
        </div>

        <!-- Legacy Fields -->
        <h5 class="mb-3 mt-4 text-warning border-bottom pb-2">Legacy / Guest Fields</h5>
        <div class="row">
            <!-- client_name Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('client_name', __('appointments.fields.client_name')) !!}
                {!! Form::text('client_name', null, ['class' => 'form-control' . ($errors->has('client_name')?' is-invalid':'')  ]) !!}
                @error('client_name')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('client_email', __('appointments.fields.client_email')) !!}
                {!! Form::text('client_email', null, ['class' => 'form-control' . ($errors->has('client_email')?' is-invalid':'')  ]) !!}
                @error('client_email')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>
            
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('client_phone', __('appointments.fields.client_phone')) !!}
                {!! Form::text('client_phone', null, ['class' => 'form-control' . ($errors->has('client_phone')?' is-invalid':'')  ]) !!}
                @error('client_phone')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('appointment_time', __('appointments.fields.appointment_time')) !!}
                {!! Form::input('datetime-local', 'appointment_time', old('appointment_time', isset($appointment) && $appointment->appointment_time ? \Carbon\Carbon::parse($appointment->appointment_time)->format('Y-m-d\TH:i') : null), ['class' => 'form-control' . ($errors->has('appointment_time') ? ' is-invalid' : '')]) !!}
                @error('appointment_time')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <!-- consultant_id Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('consultant_id', __('appointments.fields.consultant_id')) !!}
                {!! Form::select('consultant_id', ['' => 'Select Consultant'] + \App\Models\Consultant::pluck('name', 'id')->toArray(), null, ['class' => 'form-control default-select '. ($errors->has('consultant_id')?' is-invalid ':'')]) !!}
                @error('consultant_id')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <!-- status Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('status', __('appointments.fields.status')) !!}
                {!! Form::select('status', ['pending'=>'pending','confirmed'=>'confirmed', 'cancelled'=>'cancelled'], null, ['class' => 'form-control default-select '. ($errors->has('status')?' is-invalid ':'')]) !!}
                @error('status')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>
        </div>

        <div class="row">
            <!-- Submit Field -->
            <div class="form-group col-sm-12 col-lg-12 mt-4">
                <div class="btn-showcase">
                    {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
                    <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
                    <a href="{{ route('appointments.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
                </div>
            </div>
        </div>
    </div>
</div>
@push('css')
    <!-- Start inputTags -->
    <link rel="stylesheet" href="{{asset('assets/css/inputTags.css')}}"/>
    <!-- End inputTags -->
@endpush
@push('vendor-scripts')


    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>


    <script>
        var route_prefix = "/admin/laravel-filemanager";


    </script>




@endpush
