<div class="row">


    <div class=" col-sm-12">
        <div class="row">
            <!-- title Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('title', __('jobs.fields.title') . '*') !!}
                {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('title'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('title') }}</small>
                    </span>
                @endif
            </div>

            <!-- category_id Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('category_id', __('jobs.fields.category')) !!}
                {!! Form::select(
                    'category_id',
                    \App\Models\JobCategory::listsTranslations('name')->pluck('name', 'id')->toArray(),
                    null,
                    ['class' => 'form-control default-select ' . ($errors->has('job_category_id') ? ' is-invalid ' : '')],
                ) !!}
                <!--  [\App\Models\jobCategory::all('name')->pluck('name', 'id')->toArray()], -->
                @if ($errors->has('category_id'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('category_id') }}</small>

                    </span>
                @endif
            </div>

            <!-- employment_status Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('employment_status', __('jobs.fields.employment_status')) !!}
                {!! Form::select(
                    'employment_status',
                    ['' => 'select', 'full_time' => trans('jobs.fields.full_time'), 'part_time' => trans('jobs.fields.part_time')],
                    null,
                    ['class' => 'form-control default-select ' . ($errors->has('employment_status') ? ' is-invalid ' : '')],
                ) !!}
                @if ($errors->has('employment_status'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('employment_status') }}</small>

                    </span>
                @endif
            </div>


            <!-- application_deadline Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('application_deadline', __('jobs.fields.application_deadline')) !!}
                {!! Form::date('application_deadline', null, [
                    'class' => 'form-control' . ($errors->has('application_deadline') ? ' is-invalid' : ''),
                ]) !!}
                @if ($errors->has('application_deadline'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('application_deadline') }}</small>
                    </span>
                @endif
            </div>
            <!-- experience_in_years Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('experience_in_years', __('jobs.fields.experience_in_years')) !!}
                {!! Form::number('experience_in_years', null, [
                    'class' => 'form-control' . ($errors->has('experience_in_years') ? ' is-invalid' : ''),
                ]) !!}
                @if ($errors->has('experience_in_years'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('experience_in_years') }}</small>
                    </span>
                @endif
            </div>

            <!-- order Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('order', __('jobs.fields.order')) !!}
                {!! Form::number('order', null, ['class' => 'form-control' . ($errors->has('order') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('order'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('order') }}</small>
                    </span>
                @endif
            </div>

            <!-- description Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('description', __('jobs.fields.description')) !!}
                {!! Form::textarea('description', null, [
                    'class' => 'form-control' . ($errors->has('description') ? ' is-invalid' : ''),
                ]) !!}
                @if ($errors->has('description'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('description') }}</small>
                    </span>
                @endif
            </div>

            <!-- job_responsibilities Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('job_responsibilities', __('jobs.fields.job_responsibilities')) !!}
                {!! Form::textarea('job_responsibilities', null, [
                    'class' => 'form-control' . ($errors->has('job_responsibilities') ? ' is-invalid' : ''),
                ]) !!}
                @if ($errors->has('job_responsibilities'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('job_responsibilities') }}</small>
                    </span>
                @endif
            </div>

            <!-- skills Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('skills', __('jobs.fields.skills')) !!}
                {!! Form::textarea('skills', null, ['class' => 'form-control' . ($errors->has('skills') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('skills'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('skills') }}</small>
                    </span>
                @endif
            </div>

            <!-- read_before_apply Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('read_before_apply', __('jobs.fields.read_before_apply')) !!}
                {!! Form::textarea('read_before_apply', null, [
                    'class' => 'form-control' . ($errors->has('read_before_apply') ? ' is-invalid' : ''),
                ]) !!}
                @if ($errors->has('read_before_apply'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('read_before_apply') }}</small>
                    </span>
                @endif
            </div>

            <!-- educational_requirements Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('educational_requirements', __('jobs.fields.educational_requirements')) !!}
                {!! Form::textarea('educational_requirements', null, [
                    'class' => 'form-control' . ($errors->has('educational_requirements') ? ' is-invalid' : ''),
                ]) !!}
                @if ($errors->has('educational_requirements'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('educational_requirements') }}</small>
                    </span>
                @endif
            </div>

            <!-- experience_requirements Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('experience_requirements', __('jobs.fields.experience_requirements')) !!}
                {!! Form::textarea('experience_requirements', null, [
                    'class' => 'form-control' . ($errors->has('experience_requirements') ? ' is-invalid' : ''),
                ]) !!}
                @if ($errors->has('experience_requirements'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('experience_requirements') }}</small>
                    </span>
                @endif
            </div>

            <!-- salary Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('salary', __('jobs.fields.salary')) !!}
                {!! Form::number('salary', null, ['class' => 'form-control' . ($errors->has('salary') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('salary'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('salary') }}</small>
                    </span>
                @endif
            </div>

            <!-- job_location Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('job_location', __('jobs.fields.job_location')) !!}
                {!! Form::text('job_location', null, [
                    'class' => 'form-control' . ($errors->has('job_location') ? ' is-invalid' : ''),
                ]) !!}
                @if ($errors->has('job_location'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('job_location') }}</small>
                    </span>
                @endif
            </div>

            <!-- email Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('email', __('jobs.fields.email')) !!}
                {!! Form::email('email', null, ['class' => 'form-control' . ($errors->has('email') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('email'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('email') }}</small>
                    </span>
                @endif
            </div>

            <!-- image Field -->
            <div class="form-group col-sm-6">
                <h2 class="">{{ trans('lang.choose_image') }}</h2>
                <div class="input-group">
                    <span class="input-group-btn">
                        <a id="lfm" data-input="thumbnail" data-preview="holder"
                            class="btn btn-primary text-white lfm">
                            <i class="fa fa-image"></i> {{ trans('lang.choose') }}
                        </a>
                    </span>
                    {!! Form::text('photo', null, [
                        'hidden' => 'hidden',
                        'id' => 'thumbnail',
                        'class' => 'form-control' . ($errors->has('photo') ? ' is-invalid' : ''),
                    ]) !!}
                </div>
                <div id="holder" style="margin-top:15px;max-height:100px;"></div>
            </div>

            <!-- status Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('status', __('categories.fields.status')) !!}
                <div class="custom-control custom-switch custom-control-inline">
                    {!! Form::hidden('status', 0) !!}
                    {!! Form::checkbox('status', 1, null, ['id' => 'customSwitch2', 'class' => 'custom-control-input']) !!}

                    <label class="custom-control-label" for="customSwitch2"></label>
                </div>
                @if ($errors->has('status'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('status') }}</small>

                    </span>
                @endif
            </div>

            <!-- Submit Field -->
            <div class="form-group col-sm-12 col-lg-12">
                <div class="btn-showcase">
                    {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
                    <input class="btn btn-light" type="reset" value="{{ ucfirst(__('lang.reset')) }}">
                    <a href="{{ route('jobs.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
                </div>
            </div>

        </div>
    </div>
    

</div>
@push('css')
@endpush
@push('vendor-scripts')
    <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>


    <script>
        var route_prefix = "/admin/laravel-filemanager";

        $('#lfm').filemanager('image', {
            prefix: route_prefix
        });
    </script>
@endpush
