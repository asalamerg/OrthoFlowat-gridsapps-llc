@if(isset($section_key))
<input
        type="hidden"
        class="form-control"
        id="section_key"
        name="section_key"
        value="{{$section_key}}"  />
        
    <div class="row form-group col-sm-12 my-2">
        <hr>
        <hr>

        <div class="pages_{{$section_key}}-list-repeater col-sm-12 col-lg-12 mb-3">
            <h2 class="col-12">{{__('sections.pages')}}</h2>


            {{-- Wrapper for all repeater items --}}
            <div data-repeater-list="pages_{{$section_key}}_list">
                {{-- Single repeater item --}}
                <div data-repeater-item>
                    <div class="row d-flex align-items-end">
                        {{-- Title --}}
                        <div class="col-md-3 col-12">
                            <div class="mb-1">
                                <label class="form-label" for="title">{{ trans('sections.title') }}</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="title"
                                    name="title"
                                    aria-describedby="title"
                                    placeholder=""
                                />
                            </div>
                        </div>

                        {{-- Page Select --}}
                        <div class="col-md-3 col-12">
                            <div class="mb-1">
                                <label class="form-label">{{ trans('sections.page') }}</label>
                                <select class="form-control" name="page_id">
                                    @foreach(\App\Models\Page::all() as $page)
                                        <option value="{{ $page->id }}">{{ $page->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Position Select --}}
                        <div class="col-md-3 col-12">
                            <div class="mb-1">
                                <label class="form-label">{{ trans('sections.position') }}</label>
                                <select class="form-control" name="position">
                                    @foreach(getAllPositionsSection() as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Delete Button --}}
                        <div class="col-md-1 col-12 mb-50">
                            <div class="mb-1">
                                <button class="btn btn-outline-danger text-nowrap px-1" data-repeater-delete type="button">
                                    <i data-feather="x" class="me-25"></i>
                                    <span>{{ trans('sections.delete') }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <hr />
                </div>
            </div>

            {{-- Add New Button --}}
            <div class="row">
                <div class="col-12">
                    <button class="btn btn-icon btn-primary" type="button" data-repeater-create>
                        <i data-feather="plus" class="me-25"></i>
                        <span>{{ trans('lang.add_new') }}</span>
                    </button>
                </div>
            </div>
        </div>

        <hr/>




    </div>

    <div class="row form-group col-sm-12 my-2">
        <h2 class="col-12">{{__('sections.background_section')}}</h2>
        <hr>

        <!-- font size Field -->
        <div class="form-group col-sm-12 col-lg-3 mb-3">
            {!! Form::label("{$section_key}_font_size_section", __('sections.font_size_section').':') !!}
            {!! Form::number("{$section_key}_font_size_section", setting_section("{$section_key}_font_size_section"), ['class' => 'form-control  '. ($errors->has("{$section_key}_font_size_section")?' is-invalid ':'')]) !!}
            @if ($errors->has("{$section_key}_font_size_section"))
                <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first("{$section_key}_font_size_section") }}</small>
            </span>
            @endif
        </div>

        <!-- _background_active_section Field -->
        <div class="form-group col-sm-12 col-lg-3 mb-3">
            {!! Form::label("{$section_key}_background_active_section", __('sections.background_active_section').':') !!}
            {!! Form::select("{$section_key}_background_active_section",['none'=>trans('sections.none'),'image'=>trans('sections.image'),'color'=>trans('sections.color')], setting_section("{$section_key}_background_active_section"), ['class' => 'form-control  '. ($errors->has("{$section_key}_background_active_section")?' is-invalid ':'')]) !!}
            @if ($errors->has("{$section_key}_background_active_section"))
                <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first("{$section_key}_background_active_section") }}</small>
            </span>
            @endif
        </div>

        <!-- _background_color_section Field -->
        <div class="form-group col-sm-12 col-lg-3 mb-3">
            {!! Form::label("{$section_key}_background_color_section", __('sections.background_color_section').':') !!}
            {!! Form::color("{$section_key}_background_color_section", setting_section("{$section_key}_background_color_section"), ['class' => 'form-control  '. ($errors->has("{$section_key}_background_color_section")?' is-invalid ':'')]) !!}

            @if ($errors->has("{$section_key}_background_color_section"))
                <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first("{$section_key}_background_color_section") }}</small>

        </span>
            @endif
        </div>

        <!--     background_image_section -->
        <div class="form-group col-sm-6 col-lg-3 mb-3">
            <h2 class="">{{trans('sections.background_image_section')}}</h2>
            <div class="input-group">
                <span class="input-group-btn">
                    <a id="lfm-{{$section_key}}_background_image_section"
                       data-input="thumbnail-{{$section_key}}_background_image_section"
                       data-preview="holder-{{$section_key}}_background_image_section"
                       class="btn btn-primary text-white lfm">
                        <i class="fa fa-image"></i> {{trans('lang.choose')}}
                    </a>
                </span>
                {!! Form::text("{$section_key}_background_image_section", setting_section("{$section_key}_background_image_section"), ['hidden'=>'hidden', 'id'=>"thumbnail-{$section_key}_background_image_section",'class' => 'form-control' . ($errors->has("{$section_key}_background_image_section")?' is-invalid':'')  ]) !!}
            </div>
            <div id="holder-{{$section_key}}_background_image_section" style="margin-top:15px;max-height:100px;"></div>
        </div>

    </div>
    <div class="row col-sm-12 my-2">
        <h2 class="col-12">{{__('sections.border_section')}}</h2>
        <hr>
        <!-- border type Field -->
        <div class="form-group col-sm-6 col-lg-3 mb-3">
            {!! Form::label("{$section_key}_border_type_section", __('sections.border_type_section').':') !!}
            {!! Form::select("{$section_key}_border_type_section",getAllBorderType(), setting_section("{$section_key}_border_type_section"), ['class' => 'form-control  '. ($errors->has("{$section_key}_border_type_section")?' is-invalid ':'')]) !!}
            @if ($errors->has("{$section_key}_border_type_section"))
                <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first("{$section_key}_border_type_section") }}</small>
            </span>
            @endif
        </div>

        <!-- border position Field -->
        <div class="form-group col-sm-6 col-lg-3 mb-3">
            {!! Form::label("{$section_key}_border_position_section", __('sections.border_position_section').':') !!}
            {!! Form::select("{$section_key}_border_position_section",getAllBorderPosition(), setting_section("{$section_key}_border_position_section"), ['class' => 'form-control  '. ($errors->has("{$section_key}_border_position_section")?' is-invalid ':'')]) !!}
            @if ($errors->has("{$section_key}_border_position_section"))
                <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first("{$section_key}_border_position_section") }}</small>
            </span>
            @endif
        </div>

        <!-- border color Field -->
        <div class="form-group col-sm-6 col-lg-3 mb-3">
            {!! Form::label("{$section_key}_border_color_section", __('sections.border_color_section').':') !!}
            {!! Form::color("{$section_key}_border_color_section", setting_section("{$section_key}_border_color_section"), ['class' => 'form-control  '. ($errors->has("{$section_key}_border_color_section")?' is-invalid ':'')]) !!}
            @if ($errors->has("{$section_key}_border_color_section"))
                <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first("{$section_key}_border_color_section") }}</small>
            </span>
            @endif
        </div>

        <!-- border size Field -->
        <div class="form-group col-sm-6 col-lg-3 mb-3">
            {!! Form::label("{$section_key}_border_size_section", __('sections.border_size_section').':') !!}
            {!! Form::number("{$section_key}_border_size_section", setting_section("{$section_key}_border_size_section"), ['class' => 'form-control  '. ($errors->has("{$section_key}_border_size_section")?' is-invalid ':'')]) !!}
            @if ($errors->has("{$section_key}_border_size_section"))
                <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first("{$section_key}_border_size_section") }}</small>
            </span>
            @endif
        </div>


    </div>

    @push('vendor-scripts')
        <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>
        <script>

        var route_prefix = "/admin/laravel-filemanager";
            $('#lfm-{{$section_key}}_background_image_section').filemanager('image', {prefix: route_prefix});
        </script>

        <!-- Start repeater -->
        <script src="{{asset('assets/vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>
        <!-- End repeater -->

        <script>
            // form repeater jquery
            repeater = $('.pages_{{$section_key}}-list-repeater, .repeater-default').repeater({
                show: function () {
                    $(this).slideDown();
                    // Feather Icons
                    if (feather) {
                        feather.replace({width: 14, height: 14});
                    }
                },
                hide: function (deleteElement) {
                    if (confirm('Are you sure you want to delete this element?')) {
                        $(this).slideUp(deleteElement);
                    }
                }
            });

            @if(setting_section("pages_{$section_key}_list"))
            repeater.setList({!! (setting_section("pages_{$section_key}_list")) !!});
            @endif

        </script>

    @endpush


@endif
