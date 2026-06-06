<div class="row">
    <div class="col-sm-12">
        <div class="row">
            
            <!-- name Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('name', __('doctors.fields.name').'*') !!}
                {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name')?' is-invalid':'')]) !!}
                @error('name')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <!-- title Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('title', __('doctors.fields.title')) !!}
                {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title')?' is-invalid':'')]) !!}
                @error('title')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <!-- specialty Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('specialty', __('doctors.fields.specialty')) !!}
                {!! Form::text('specialty', null, ['class' => 'form-control' . ($errors->has('specialty')?' is-invalid':'')]) !!}
                @error('specialty')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>
            
            <!-- experience_years Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('experience_years', __('doctors.fields.experience_years')) !!}
                {!! Form::number('experience_years', null, ['class' => 'form-control' . ($errors->has('experience_years')?' is-invalid':'')]) !!}
                @error('experience_years')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <!-- bio Field -->
            <div class="form-group col-sm-12 mb-3">
                {!! Form::label('bio', __('doctors.fields.bio')) !!}
                {!! Form::textarea('bio', null, ['class' => 'form-control' . ($errors->has('bio')?' is-invalid':''), 'rows' => 3]) !!}
                @error('bio')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <!-- education Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('education', __('doctors.fields.education')) !!}
                {!! Form::textarea('education', null, ['class' => 'form-control' . ($errors->has('education')?' is-invalid':''), 'rows' => 2]) !!}
                @error('education')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <!-- certifications Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('certifications', __('doctors.fields.certifications')) !!}
                {!! Form::textarea('certifications', null, ['class' => 'form-control' . ($errors->has('certifications')?' is-invalid':''), 'rows' => 2]) !!}
                @error('certifications')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <!-- video Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('video', __('doctors.fields.video')) !!}
                {!! Form::text('video', null, ['class' => 'form-control' . ($errors->has('video')?' is-invalid':'')]) !!}
                @error('video')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <!-- image Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('image', __('doctors.fields.image')) !!}
                <div class="input-group">
                    <span class="input-group-btn">
                        <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary text-white lfm">
                            <i class="fa fa-image"></i> {{ trans('lang.choose') }}
                        </a>
                    </span>
                    {!! Form::text('image', null, ['hidden' => 'hidden', 'id' => 'thumbnail', 'class' => 'form-control' . ($errors->has('image') ? ' is-invalid' : '')]) !!}
                </div>
                <div id="holder" style="margin-top:15px;max-height:100px;">
                    @if(isset($doctor) && $doctor->image)
                        <img src="{{ $doctor->image }}" style="height: 5rem;">
                    @endif
                </div>
            </div>

            <!-- services Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('services', __('words.services')) !!}
                <select name="services[]" class="form-control select2" multiple="multiple">
                    @foreach($services as $service)
                        <option value="{{ $service->id }}" 
                            {{ (isset($doctor) && $doctor->services->contains($service->id)) ? 'selected' : '' }}>
                            {{ $service->title }}
                        </option>
                    @endforeach
                </select>
                @error('services')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <!-- status Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('status', __('doctors.fields.status')) !!}
                <div class="custom-control custom-switch custom-control-inline">
                    {!! Form::hidden('status', 0) !!}
                    {!! Form::checkbox('status', 1, null,  ['id'=>"customSwitch2",'class' => 'custom-control-input']) !!}
                    <label class="custom-control-label" for="customSwitch2"></label>
                </div>
                @error('status')
                    <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
                @enderror
            </div>

            <!-- Schedule Repeater -->
            <div class="schedules-repeater col-sm-12 col-lg-12 mb-3 mt-4">
                <h4 class="text-primary border-bottom pb-2 mb-3">{{ __('doctors.fields.working_schedule') }}</h4>
                <div data-repeater-list="schedules">
                    <div data-repeater-item>
                        <div class="row d-flex align-items-end">
                            <div class="col-md-3 col-12">
                                <div class="mb-1">
                                    <label class="form-label" for="day_of_week">{{ __('doctors.fields.day_of_week') }}</label>
                                    <select name="day_of_week" class="form-control default-select">
                                        <option value="6">السبت (Saturday)</option>
                                        <option value="0">الأحد (Sunday)</option>
                                        <option value="1">الإثنين (Monday)</option>
                                        <option value="2">الثلاثاء (Tuesday)</option>
                                        <option value="3">الأربعاء (Wednesday)</option>
                                        <option value="4">الخميس (Thursday)</option>
                                        <option value="5">الجمعة (Friday)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 col-12">
                                <div class="mb-1">
                                    <label class="form-label" for="start_time">{{ __('doctors.fields.start_time') }}</label>
                                    <input type="text" onfocus="this.type='time'" onblur="if(!this.value) this.type='text'" class="form-control" name="start_time" placeholder="HH:MM" />
                                </div>
                            </div>
                            <div class="col-md-2 col-12">
                                <div class="mb-1">
                                    <label class="form-label" for="end_time">{{ __('doctors.fields.end_time') }}</label>
                                    <input type="text" onfocus="this.type='time'" onblur="if(!this.value) this.type='text'" class="form-control" name="end_time" placeholder="HH:MM" />
                                </div>
                            </div>
                            <div class="col-md-2 col-12">
                                <div class="mb-1">
                                    <label class="form-label" for="duration">{{ __('doctors.fields.duration') }}</label>
                                    <input type="text" onfocus="this.type='number'" onblur="if(!this.value) this.type='text'" class="form-control" name="duration" value="30" placeholder="30" />
                                </div>
                            </div>
                            <div class="col-md-2 col-12">
                                <div class="mb-1">
                                    <label class="form-label" for="buffer_time">{{ __('doctors.fields.buffer_time') }}</label>
                                    <input type="text" onfocus="this.type='number'" onblur="if(!this.value) this.type='text'" class="form-control" name="buffer_time" value="0" placeholder="0" />
                                </div>
                            </div>
                            <div class="col-md-1 col-12 mb-50">
                                <div class="mb-1">
                                    <button class="btn btn-outline-danger text-nowrap px-1" data-repeater-delete type="button">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <hr />
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <button class="btn btn-icon btn-primary" type="button" data-repeater-create>
                            <i class="fa fa-plus me-25"></i>
                            <span>{{ __('doctors.fields.add_schedule') }}</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Submit Field -->
            <div class="form-group col-sm-12 col-lg-12">
                <div class="btn-showcase">
                    {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
                    <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
                    <a href="{{ route('doctors.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
                </div>
            </div>

        </div>
    </div>
</div>

@push('vendor-scripts')
    <!-- Start repeater -->
    <script src="{{asset('assets/vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>
    <!-- End repeater -->
    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>
    <script>
        var route_prefix = "/admin/laravel-filemanager";
        $('#lfm').filemanager('image', {prefix: route_prefix});

        // Schedules Repeater
        var schedulesRepeater = $('.schedules-repeater').repeater({
            show: function () {
                $(this).slideDown();
            },
            hide: function (deleteElement) {
                if (confirm('Are you sure you want to delete this schedule?')) {
                    $(this).slideUp(deleteElement);
                }
            }
        });

        @if(isset($doctor) && $doctor->schedules->count() > 0)
            schedulesRepeater.setList({!! json_encode($doctor->schedules->map(function($s) {
                return [
                    'day_of_week' => (string)$s->day_of_week,
                    'start_time' => \Carbon\Carbon::parse($s->start_time)->format('H:i'),
                    'end_time' => \Carbon\Carbon::parse($s->end_time)->format('H:i'),
                    'duration' => (string)$s->duration,
                    'buffer_time' => (string)$s->buffer_time,
                ];
            })->values()->toArray()) !!});
        @endif
    </script>
@endpush
