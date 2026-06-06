<div class="row">

    <!-- name Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('name', __('teams.fields.name') . '*') !!}
        {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name') ? ' is-invalid' : '')]) !!}
        @if ($errors->has('name'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('name') }}</small>
            </span>
        @endif
    </div>

    <!-- job Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('job', __('teams.fields.job') . '*') !!}
        {!! Form::text('job', null, ['class' => 'form-control' . ($errors->has('job') ? ' is-invalid' : '')]) !!}
        @if ($errors->has('job'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('job') }}</small>
            </span>
        @endif
    </div>

    <!-- phone Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('phone', __('teams.fields.phone') . '*') !!}
        {!! Form::text('phone', null, ['class' => 'form-control' . ($errors->has('phone') ? ' is-invalid' : '')]) !!}
        @if ($errors->has('phone'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('phone') }}</small>
            </span>
        @endif
    </div>

    <!-- email Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('email', __('teams.fields.email') . '*') !!}
        {!! Form::email('email', null, ['class' => 'form-control' . ($errors->has('email') ? ' is-invalid' : '')]) !!}
        @if ($errors->has('email'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('email') }}</small>
            </span>
        @endif
    </div>

    <!-- description Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('description', __('teams.fields.description')) !!}
        {!! Form::textarea('description', null, ['class' => 'form-control' . ($errors->has('description') ? ' is-invalid' : '')]) !!}
        @if ($errors->has('description'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('description') }}</small>
            </span>
        @endif
    </div>



    <!-- bio Field -->
    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('bio', __('teams.fields.bio')) !!}
        {!! Form::textarea('bio', null, ['class' => 'form-control' . ($errors->has('bio') ? ' is-invalid' : ''), 'rows' => 4]) !!}
        @if ($errors->has('bio'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('bio') }}</small>
            </span>
        @endif
    </div>

    <!-- address Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('address', __('teams.fields.address')) !!}
        {!! Form::text('address', null, ['class' => 'form-control' . ($errors->has('address') ? ' is-invalid' : '')]) !!}
        @if ($errors->has('address'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('address') }}</small>
            </span>
        @endif
    </div>

    <!-- Years of Experience Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('years_of_experience', __('teams.fields.years_of_experience')) !!}
        {!! Form::text('years_of_experience', null, ['class' => 'form-control' . ($errors->has('years_of_experience') ? ' is-invalid' : ''), 'placeholder' => __('teams.fields.years_of_experience_placeholder')]) !!}
        @if ($errors->has('years_of_experience'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('years_of_experience') }}</small>
            </span>
        @endif
    </div>


    <!-- Experience Repeater -->
    <div class="experience-repeater col-sm-12 col-lg-12 mb-3">
        <h2>{{ __('teams.fields.experience')}}:</h2>
        <div data-repeater-list="experience">
            <div data-repeater-item>
                <div class="row d-flex align-items-end">
                    <div class="col-md-4 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="experience_title">{{trans('sections.title')}}</label>
                            <input type="text" class="form-control" id="experience_title" name="title" placeholder="" />
                        </div>
                    </div>
                    <div class="col-md-4 col-12">
                        <div class="mb-1">
                            <label class="form-label"
                                for="experience_description">{{trans('sections.description')}}</label>
                            <input type="text" class="form-control" id="experience_description" name="description"
                                placeholder="" />
                        </div>
                    </div>
                    <div class="col-md-2 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="experience_year">{{trans('sections.year')}}</label>
                            <input type="text" class="form-control" id="experience_year" name="year" placeholder="" />
                        </div>
                    </div>
                    <div class="col-md-2 col-12 mb-50">
                        <div class="mb-1">
                            <button class="btn btn-outline-danger text-nowrap px-1" data-repeater-delete type="button">
                                <i data-feather="x" class="me-25"></i>
                                <span>{{trans('sections.delete')}}</span>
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
                    <i data-feather="plus" class="me-25"></i>
                    <span>{{trans('lang.add_new')}}</span>
                </button>
            </div>
        </div>
    </div>


    <div class="social_media-list-repeater col-sm-12 col-lg-12 mb-3">
        <h2>{{ __('teams.fields.social_media_list')}}:</h2>
        <div data-repeater-list="social_media_list">
            <div data-repeater-item>
                <div class="row d-flex align-items-end">
                    <div class="col-md-3 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="title">{{trans('sections.title')}}</label>
                            <input type="text" class="form-control" id="title" name="title" aria-describedby="title"
                                placeholder="" />
                        </div>
                    </div>
                    <div class="col-md-4 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="link">{{trans('sections.link')}}</label>
                            <input type="text" class="form-control" id="link" name="link" aria-describedby="link"
                                placeholder="" />
                        </div>
                    </div>

                    <div class="col-md-3 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="icon">{{trans('sections.icon')}}</label>
                            <input type="text" class="form-control" id="icon" name="icon" aria-describedby="icon"
                                placeholder="" />
                        </div>
                    </div>


                    <div class="col-md-2 col-12 mb-50">
                        <div class="mb-1">
                            <button class="btn btn-outline-danger text-nowrap px-1" data-repeater-delete type="button">
                                <i data-feather="x" class="me-25"></i>
                                <span>{{trans('sections.delete')}}</span>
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
                    <i data-feather="plus" class="me-25"></i>
                    <span>{{trans('lang.add_new')}}</span>
                </button>
            </div>
        </div>
    </div>



    <!-- Educations Repeater -->
    <div class="educations-repeater col-sm-12 col-lg-12 mb-3">
        <h2>{{ __('teams.fields.educations')}}:</h2>
        <div data-repeater-list="educations">
            <div data-repeater-item>
                <div class="row d-flex align-items-end">
                    <div class="col-md-4 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="degree">{{trans('sections.title')}}</label>
                            <input type="text" class="form-control" id="degree" name="degree" placeholder="" />
                        </div>
                    </div>
                    <div class="col-md-4 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="institution">{{trans('sections.description')}}</label>
                            <input type="text" class="form-control" id="institution" name="institution"
                                placeholder="" />
                        </div>
                    </div>
                    <div class="col-md-2 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="year">{{trans('sections.year')}}</label>
                            <input type="text" class="form-control" id="year" name="year" placeholder="" />
                        </div>
                    </div>
                    <div class="col-md-2 col-12 mb-50">
                        <div class="mb-1">
                            <button class="btn btn-outline-danger text-nowrap px-1" data-repeater-delete type="button">
                                <i data-feather="x" class="me-25"></i>
                                <span>{{trans('sections.delete')}}</span>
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
                    <i data-feather="plus" class="me-25"></i>
                    <span>{{trans('lang.add_new')}}</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Honors & Awards Repeater -->
    <div class="honors_awards-repeater col-sm-12 col-lg-12 mb-3">
        <h2>{{ __('teams.fields.honors_awards')}}:</h2>
        <div data-repeater-list="honors_awards">
            <div data-repeater-item>
                <div class="row d-flex align-items-end">
                    <div class="col-md-5 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="award_title">{{trans('sections.title')}}</label>
                            <input type="text" class="form-control" id="award_title" name="title" placeholder="" />
                        </div>
                    </div>
                    <div class="col-md-5 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="award_description">{{trans('sections.description')}}</label>
                            <input type="text" class="form-control" id="award_description" name="description"
                                placeholder="" />
                        </div>
                    </div>
                    <div class="col-md-2 col-12 mb-50">
                        <div class="mb-1">
                            <button class="btn btn-outline-danger text-nowrap px-1" data-repeater-delete type="button">
                                <i data-feather="x" class="me-25"></i>
                                <span>{{trans('sections.delete')}}</span>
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
                    <i data-feather="plus" class="me-25"></i>
                    <span>{{trans('lang.add_new')}}</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Skills Repeater -->
    <div class="skills-repeater col-sm-12 col-lg-12 mb-3">
        <h2>{{ __('teams.fields.skills')}}:</h2>
        <div data-repeater-list="skills">
            <div data-repeater-item>
                <div class="row d-flex align-items-end">
                    <div class="col-md-10 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="skill_name">{{trans('sections.title')}}</label>
                            <input type="text" class="form-control" id="skill_name" name="name" placeholder="" />
                        </div>
                    </div>
                    <div class="col-md-2 col-12 mb-50">
                        <div class="mb-1">
                            <button class="btn btn-outline-danger text-nowrap px-1" data-repeater-delete type="button">
                                <i data-feather="x" class="me-25"></i>
                                <span>{{trans('sections.delete')}}</span>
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
                    <i data-feather="plus" class="me-25"></i>
                    <span>{{trans('lang.add_new')}}</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Specialties Repeater -->
    <div class="specialties-repeater col-sm-12 col-lg-12 mb-3">
        <h2>{{ __('teams.fields.specialties')}}:</h2>
        <div data-repeater-list="specialties">
            <div data-repeater-item>
                <div class="row d-flex align-items-end">
                    <div class="col-md-10 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="specialty_name">{{trans('sections.title')}}</label>
                            <input type="text" class="form-control" id="specialty_name" name="name" placeholder="" />
                        </div>
                    </div>
                    <div class="col-md-2 col-12 mb-50">
                        <div class="mb-1">
                            <button class="btn btn-outline-danger text-nowrap px-1" data-repeater-delete type="button">
                                <i data-feather="x" class="me-25"></i>
                                <span>{{trans('sections.delete')}}</span>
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
                    <i data-feather="plus" class="me-25"></i>
                    <span>{{trans('lang.add_new')}}</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Opening Times Repeater -->
    <div class="opening_times-repeater col-sm-12 col-lg-12 mb-3">
        <h2>{{ __('teams.fields.opening_times')}}:</h2>
        <div data-repeater-list="opening_times">
            <div data-repeater-item>
                <div class="row d-flex align-items-end">
                    <div class="col-md-4 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="day">{{trans('sections.title')}}</label>
                            <input type="text" class="form-control" id="day" name="day" placeholder="" />
                        </div>
                    </div>
                    <div class="col-md-3 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="from_time">{{trans('sections.from')}}</label>
                            <input type="text" class="form-control" id="from_time" name="from" placeholder="" />
                        </div>
                    </div>
                    <div class="col-md-3 col-12">
                        <div class="mb-1">
                            <label class="form-label" for="to_time">{{trans('sections.to')}}</label>
                            <input type="text" class="form-control" id="to_time" name="to" placeholder="" />
                        </div>
                    </div>
                    <div class="col-md-2 col-12 mb-50">
                        <div class="mb-1">
                            <button class="btn btn-outline-danger text-nowrap px-1" data-repeater-delete type="button">
                                <i data-feather="x" class="me-25"></i>
                                <span>{{trans('sections.delete')}}</span>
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
                    <i data-feather="plus" class="me-25"></i>
                    <span>{{trans('lang.add_new')}}</span>
                </button>
            </div>
        </div>
    </div>



    <!-- image Field -->
    <div class="form-group col-sm-6">
        <h2 class="">{{trans('lang.choose_image')}}</h2>
        <div class="input-group">
            <span class="input-group-btn">
                <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary text-white lfm">
                    <i class="fa fa-image"></i> {{trans('lang.choose')}}
                </a>
            </span>
            {!! Form::text('image', null, ['hidden' => 'hidden', 'id' => 'thumbnail', 'class' => 'form-control' . ($errors->has('image') ? ' is-invalid' : '')]) !!}
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;"></div>
    </div>

    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('teams.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
        </div>
    </div>


</div>
@push('css')
@endpush
@push('vendor-scripts')

    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>


    <script>
        var route_prefix = "/admin/laravel-filemanager";

        $('#lfm').filemanager('image', {
            prefix: route_prefix
        });
    </script>

    <!-- Start repeater -->
    <script src="{{asset('assets/vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>
    <!-- End repeater -->

    <script>
        // form repeater jquery - Social Media
        var socialRepeater = $('.social_media-list-repeater').repeater({
            show: function () {
                $(this).slideDown();
                if (feather) {
                    feather.replace({
                        width: 14,
                        height: 14
                    });
                }
            },
            hide: function (deleteElement) {
                if (confirm('Are you sure you want to delete this element?')) {
                    $(this).slideUp(deleteElement);
                }
            }
        });

        @if(isset($team->social_media_list))
            socialRepeater.setList({!! json_encode($team->social_media_list) !!});
        @endif

        // Experience Repeater
        var experienceRepeater = $('.experience-repeater').repeater({
            show: function () {
                $(this).slideDown();
                if (feather) {
                    feather.replace({
                        width: 14,
                        height: 14
                    });
                }
            },
            hide: function (deleteElement) {
                if (confirm('Are you sure you want to delete this element?')) {
                    $(this).slideUp(deleteElement);
                }
            }
        });

        @if(isset($team->experience))
            experienceRepeater.setList({!! json_encode($team->experience) !!});
        @endif

        // Educations Repeater
        var educationsRepeater = $('.educations-repeater').repeater({
            show: function () {
                $(this).slideDown();
                if (feather) {
                    feather.replace({
                        width: 14,
                        height: 14
                    });
                }
            },
            hide: function (deleteElement) {
                if (confirm('Are you sure you want to delete this element?')) {
                    $(this).slideUp(deleteElement);
                }
            }
        });

        @if(isset($team->educations))
            educationsRepeater.setList({!! json_encode($team->educations) !!});
        @endif

        // Honors & Awards Repeater
        var honorsRepeater = $('.honors_awards-repeater').repeater({
            show: function () {
                $(this).slideDown();
                if (feather) {
                    feather.replace({
                        width: 14,
                        height: 14
                    });
                }
            },
            hide: function (deleteElement) {
                if (confirm('Are you sure you want to delete this element?')) {
                    $(this).slideUp(deleteElement);
                }
            }
        });

        @if(isset($team->honors_awards))
            honorsRepeater.setList({!! json_encode($team->honors_awards) !!});
        @endif

        // Skills Repeater
        var skillsRepeater = $('.skills-repeater').repeater({
            show: function () {
                $(this).slideDown();
                if (feather) {
                    feather.replace({
                        width: 14,
                        height: 14
                    });
                }
            },
            hide: function (deleteElement) {
                if (confirm('Are you sure you want to delete this element?')) {
                    $(this).slideUp(deleteElement);
                }
            }
        });

        @if(isset($team->skills))
            skillsRepeater.setList({!! json_encode($team->skills) !!});
        @endif

        // Specialties Repeater
        var specialtiesRepeater = $('.specialties-repeater').repeater({
            show: function () {
                $(this).slideDown();
                if (feather) {
                    feather.replace({
                        width: 14,
                        height: 14
                    });
                }
            },
            hide: function (deleteElement) {
                if (confirm('Are you sure you want to delete this element?')) {
                    $(this).slideUp(deleteElement);
                }
            }
        });

        @if(isset($team->specialties))
            specialtiesRepeater.setList({!! json_encode($team->specialties) !!});
        @endif

        // Opening Times Repeater
        var openingTimesRepeater = $('.opening_times-repeater').repeater({
            show: function () {
                $(this).slideDown();
                if (feather) {
                    feather.replace({
                        width: 14,
                        height: 14
                    });
                }
            },
            hide: function (deleteElement) {
                if (confirm('Are you sure you want to delete this element?')) {
                    $(this).slideUp(deleteElement);
                }
            }
        });

        @if(isset($team->opening_times))
            openingTimesRepeater.setList({!! json_encode($team->opening_times) !!});
        @endif
    </script>
@endpush