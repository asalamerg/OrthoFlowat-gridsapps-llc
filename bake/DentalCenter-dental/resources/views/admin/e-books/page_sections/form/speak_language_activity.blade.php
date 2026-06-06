<div class="speak-list-repeater col-sm-12 col-lg-12 mb-3">
    <h2>{{ __('sections.list')}}:</h2>
    <div data-repeater-list="speak_list">
        <div data-repeater-item>
            <div class="row d-flex align-items-end">
                <div class="col-md-4 col-12">
                    <div class="mb-1">
                        <label class="form-label" for="title">{{trans('sections.title')}}</label>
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
                <div class="col-md-4 col-12">
                    <div class="mb-1">
                        <label class="form-label" for="link">{{trans('sections.link_audio')}}</label>
                        <input
                            type="text"
                            class="form-control"
                            id="link"
                            name="link"
                            aria-describedby="link"
                            placeholder=""
                        />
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
            <hr/>
            <!-- innner repeater -->
            <div class="inner-repeater mx-3">
                <div data-repeater-list="words_list">
                    <div data-repeater-item>
                        <div class="row d-flex align-items-end">
                            <div class="col-md-6 col-12">
                                <div class="mb-1">
                                    <label class="form-label" for="title_word">{{trans('sections.title_word')}}</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="title_word"
                                        name="title_word"
                                        aria-describedby="title_word"
                                        placeholder=""
                                    />
                                </div>
                            </div>

                            <div class="col-md-4 col-12">
                                <div class="mb-1">
                                    <label class="form-label" for="translate_word">{{trans('sections.translate_word')}}</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="translate_word"
                                        name="translate_word"
                                        aria-describedby="translate_word"
                                        placeholder=""
                                    />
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
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-12">
                        <button class="btn btn-icon btn-primary" type="button" data-repeater-create>
                            <i data-feather="plus" class="me-25"></i>
                            <span>{{trans('lang.add_new')}}</span>
                        </button>
                    </div>
                </div>
            </div>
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
@push('vendor-scripts')
    <!-- Start repeater -->
    <script src="{{asset('assets/vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>
    <!-- End repeater -->

    <script>
        // form repeater jquery
        repeater = $('.speak-list-repeater, .repeater-default').repeater({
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
            },
            repeaters: [{
                // (Required)
                // Specify the jQuery selector for this nested repeater
                selector: '.inner-repeater',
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
                },

            }]
        });

        @if(!empty($page_section->speak_list) )
        repeater.setList({!! ($page_section->speak_list) !!});
        @endif

    </script>


@endpush
