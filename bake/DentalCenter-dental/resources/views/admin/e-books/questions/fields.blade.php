<div class="row">
    <input hidden name="quiz_id" value="{{request('quiz_id')}}">
    <input hidden name="parent_id" value="{{request('parent_id')}}">
    <!-- title Field -->
    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('title', __('EBook/questions.fields.title') . '*') !!}
        {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title') ? ' is-invalid' : '')]) !!}
        @if ($errors->has('title'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('title') }}</small>
            </span>
        @endif
    </div>

    <!-- title_left Field -->
    <div id="div_title_left" class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('title_left', __('EBook/questions.fields.title_left') . '*') !!}
        {!! Form::text('title_left', null, ['class' => 'form-control' . ($errors->has('title_left') ? ' is-invalid' : '')]) !!}
        @if ($errors->has('title_left'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('title_left') }}</small>
            </span>
        @endif
    </div>

    <!-- title_right Field -->
    <div id="div_title_right" class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('title_right', __('EBook/questions.fields.title_right') . '*') !!}
        {!! Form::text('title_right', null, ['class' => 'form-control' . ($errors->has('title_right') ? ' is-invalid' : '')]) !!}
        @if ($errors->has('title_right'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('title_right') }}</small>
            </span>
        @endif
    </div>

    <!-- description Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('description', __('EBook/questions.fields.description')) !!}
        {!! Form::textarea('description', null, ['class' => 'form-control' . ($errors->has('description') ? ' is-invalid' : '')]) !!}
        @if ($errors->has('description'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('description') }}</small>
            </span>
        @endif
    </div>

    <!-- colored_image Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3" id="colored_image_div">
        {!! Form::label('colored_image', __('EBook/questions.fields.colored_image')) !!}
        {!! Form::textarea('colored_image', null, ['id' => 'colored_image', 'class' => 'form-control' . ($errors->has('colored_image') ? ' is-invalid' : '')]) !!}
        @if ($errors->has('colored_image'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('colored_image') }}</small>
            </span>
        @endif
    </div>

    <!-- white_image Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3" id="white_image_div">
        {!! Form::label('white_image', __('EBook/questions.fields.white_image')) !!}
        {!! Form::textarea('white_image', null, ['id' => 'white_image', 'class' => 'form-control' . ($errors->has('white_image') ? ' is-invalid' : '')]) !!}
        @if ($errors->has('white_image'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('white_image') }}</small>
            </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-12 mb-3" id="colors_div">
        {!! Form::label('colors', __('EBook/questions.fields.colors')) !!}
        {!! Form::text('colors', null, ['id' => 'colors', 'class' => 'form-control  ' . ($errors->has('colors') ? ' is-invalid ' : '')]) !!}

        @if ($errors->has('colors'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('colors') }}</small>

            </span>
        @endif
    </div>

    <div class="form-group col-sm-12 col-lg-12 mb-3" id="tags_div">
        {!! Form::label('tags', __('EBook/questions.fields.tags')) !!}
        {!! Form::text('tags', null, ['id' => 'tags', 'class' => 'form-control  ' . ($errors->has('tags') ? ' is-invalid ' : '')]) !!}

        @if ($errors->has('tags'))
            <span class="invalid-feedback">

                <small class="text-danger">{{ $errors->first('tags') }}</small>

            </span>
        @endif
    </div>

    <!-- code_snippet Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('code_snippet', __('EBook/questions.fields.code_snippet')) !!}
        {!! Form::textarea('code_snippet', null, ['class' => 'form-control' . ($errors->has('code_snippet') ? ' is-invalid' : '')]) !!}
        @if ($errors->has('code_snippet'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('code_snippet') }}</small>
            </span>
        @endif
    </div>

    <!-- answer_exp Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('answer_exp', __('EBook/questions.fields.answer_exp')) !!}
        {!! Form::textarea('answer_exp', null, ['class' => 'form-control' . ($errors->has('answer_exp') ? ' is-invalid' : '')]) !!}
        @if ($errors->has('answer_exp'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('answer_exp') }}</small>
            </span>
        @endif
    </div>

    <!-- answer_exp Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('answer_exp', __('EBook/questions.fields.answer_exp')) !!}
        {!! Form::textarea('answer_exp', null, ['class' => 'form-control' . ($errors->has('answer_exp') ? ' is-invalid' : '')]) !!}
        @if ($errors->has('answer_exp'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('answer_exp') }}</small>
            </span>
        @endif
    </div>

    <!-- question_video_link Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('question_video_link', __('EBook/questions.fields.question_video_link')) !!}
        {!! Form::url('question_video_link', null, ['class' => 'form-control' . ($errors->has('question_video_link') ? ' is-invalid' : '')]) !!}
        @if ($errors->has('question_video_link'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('question_video_link') }}</small>
            </span>
        @endif
    </div>

    <!-- question_audio Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('question_audio', __('EBook/questions.fields.question_audio')) !!}
        {!! Form::url('question_audio', null, ['class' => 'form-control' . ($errors->has('question_audio') ? ' is-invalid' : '')]) !!}
        @if ($errors->has('question_audio'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('question_audio') }}</small>
            </span>
        @endif
    </div>

    <!-- question_mark Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('question_mark', __('EBook/questions.fields.question_mark')) !!}
        {!! Form::number('question_mark', null, array('min' => 1, 'step' => '0.1', 'placeholder' => '', 'class' => 'form-control', 'required' => '')) !!}
        @if ($errors->has('question_mark'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('question_mark') }}</small>
            </span>
        @endif
    </div>

    <!-- question_type Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('question_type', __('EBook/questions.fields.question_type')) !!}

        {!! Form::select('question_type', \App\Models\EBook\Question::getAllQuestionTypeWithFilter(request('parent_id')), null, array('disabled' => isset($question), 'id' => 'question_type', 'class' => 'form-control select2 select2-hidden-accessible', 'required' => 'required', 'ui-jp' => "select2", 'ui-options' => "{theme: 'bootstrap'}")) !!}
        @if ($errors->has('question_type'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('question_type') }}</small>
            </span>
        @endif
    </div>

    <!-- question_category Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('question_category', __('EBook/questions.fields.question_category')) !!}

        {!! Form::select('question_category', \App\Models\EBook\Question::getAllCategories(), null, array('class' => 'form-control select2 select2-hidden-accessible', 'required' => 'required', 'ui-jp' => "select2", 'ui-options' => "{theme: 'bootstrap'}")) !!}
        @if ($errors->has('question_category'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('question_category') }}</small>
            </span>
        @endif
    </div>

    <!-- question_level Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('question_level', __('EBook/questions.fields.question_level')) !!}

        {!! Form::select('question_level', \App\Models\EBook\Question::getAllQuestionLevels(), null, array('class' => 'form-control select2 select2-hidden-accessible', 'required' => 'required', 'ui-jp' => "select2", 'ui-options' => "{theme: 'bootstrap'}")) !!}
        @if ($errors->has('question_level'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('question_level') }}</small>
            </span>
        @endif
    </div>


    <div id="question_category_id_div" class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('question_category_id', __('EBook/questions.fields.question_category_trial')) !!}

        {!! Form::select(
    'question_category_id',
    \App\Models\EBook\QuestionCategory::pluck('title', 'id')->toArray(),
    null,
    [
        'id' => 'question_category_id',
        'class' => 'form-control select2 select2-hidden-accessible',
        'ui-jp' => 'select2',
        'ui-options' => "{theme: 'bootstrap'}",
    ],
) !!}
        @if ($errors->has('question_category_id'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('question_category_id') }}</small>
            </span>
        @endif
    </div>


    <!-- question_order Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('question_order', __('EBook/questions.fields.question_order')) !!}
        {!! Form::number('question_order', null, ['class' => 'form-control' . ($errors->has('question_order') ? ' is-invalid' : '')]) !!}
        @if ($errors->has('question_order'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('question_order') }}</small>
            </span>
        @endif
    </div>


    <div class="form-group col-sm-6 col-lg-6 mb-3">
        <!-- question_img Field -->
        <div class="form-group col-sm-6">
            <h2 class="">{{__('EBook/questions.fields.question_img')}}</h2>
            <div class="input-group">
                <span class="input-group-btn">
                    <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary text-white lfm">
                        <i class="fa fa-image"></i> {{trans('lang.choose')}}
                    </a>
                </span>
                {!! Form::text('question_img', null, ['hidden' => 'hidden', 'id' => 'thumbnail', 'class' => 'form-control' . ($errors->has('question_img') ? ' is-invalid' : '')]) !!}
            </div>
            <div id="holder" style="margin-top:15px;max-height:100px;"></div>
        </div>


        @if ($errors->has('photo_file'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('photo_file') }}</small>
            </span>
        @endif

    </div>


    <div class="row mt-2">
        <!-- status Field -->
        <div class="form-group col-sm-12 mb-3">
            {!! Form::label('is_active', __('EBook/questions.fields.is_active')) !!}
            <div class="custom-control custom-switch custom-control-inline">
                {!! Form::hidden("is_active", 0) !!}
                {!! Form::checkbox("is_active", 1, null, ['id' => "customSwitch2", 'class' => 'custom-control-input']) !!}
                <label class="custom-control-label" for="customSwitch2"></label>
            </div>
            @if ($errors->has("is_active"))
                <span class="invalid-feedback">
                    <small class="text-danger">{{ $errors->first("is_active") }}</small>

                </span>
            @endif
        </div>

    </div>


    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('e-books.questions.index', ['quiz_id' => request('quiz_id'), 'parent_id' => request('parent_id')]) }}"
                class="btn btn-warning">@lang('lang.cancel')</a>
        </div>
    </div>


</div>
@push('css')
    <!-- Start inputTags -->
    <link rel="stylesheet" href="{{asset('assets/css/inputTags.css')}}" />
    <!-- End inputTags -->
@endpush
@push('vendor-scripts')
    <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
    <!-- Start inputTags -->
    <script src="{{asset('assets/js/scripts/inputTags.jquery.js')}}"></script>
    <!-- End inputTags -->


    <script>
        var route_prefix = "/admin/laravel-filemanager";
        $('#lfm').filemanager('image', {
            prefix: route_prefix
        });
    </script>
    <script>
        handleQuestionType();
        $('#question_type').on('change', function (e) {
            handleQuestionType();
        });

        function handleQuestionType() {
            let question_type = $('#question_type').val();
            console.log(question_type);
            if (question_type === "matching_with_two_titles" || question_type === "matching_with_table_dragging") {
                $('#div_title_right').show();
                $('#div_title_left').show();
            } else {
                $('#div_title_right').hide();
                $('#div_title_left').hide();
            }

            if (question_type === "drawing" || question_type === "coloring") {
                $('#colored_image_div').show();
                $('#white_image_div').show();
                $('#colors_div').show();

            } else {
                $('#colored_image_div').hide();
                $('#white_image_div').hide();
                $('#colors_div').hide();

            }
            if (question_type === "group_raw_fill_in_blank") {
                $('#tags_div').show();

            } else {
                $('#tags_div').hide();

            }

        }

        $('#colors').inputTags({
            max: 100,
            init: function ($elem) {
                //console.log('Event called on plugin init', $elem);
                $('.inputTags-field').attr('onkeydown', 'return event.key!==\'Enter\';')
            },
            create: function () {
                // console.log('Event called when an item is created');
            },
            update: function () {
                //  console.log('Event called when an item is updated');
            },
            destroy: function () {
                // console.log('Event called when an item is deleted');
            },
            selected: function () {
                //console.log('Event called when an item is selected');
            },
            unselected: function () {
                // console.log('Event called when an item is unselected');
            },
            change: function ($elem) {

                //  console.log('Event called on item change', $elem);
            },
            autocompleteTagSelect: function ($elem) {
                // console.log('Event called on tag selection', $elem);
            }
        });

        $('#tags').inputTags({
            max: 100,
            init: function ($elem) {
                //console.log('Event called on plugin init', $elem);
                $('.inputTags-field').attr('onkeydown', 'return event.key!==\'Enter\';')
            },
            create: function () {
                // console.log('Event called when an item is created');
            },
            update: function () {
                //  console.log('Event called when an item is updated');
            },
            destroy: function () {
                // console.log('Event called when an item is deleted');
            },
            selected: function () {
                //console.log('Event called when an item is selected');
            },
            unselected: function () {
                // console.log('Event called when an item is unselected');
            },
            change: function ($elem) {

                //  console.log('Event called on item change', $elem);
            },
            autocompleteTagSelect: function ($elem) {
                // console.log('Event called on tag selection', $elem);
            }
        });
    </script>

@endpush
