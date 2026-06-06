@extends('layoutes.admin.mastar')
@section('title', __('surveys.edit') . ' - ' . $survey->title)
@section('bredcrumb')
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h3>{{ __('surveys.edit') }}</h3>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashbord') }}"><i data-feather="home"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('surveys.index') }}">{{ __('surveys.plural') }}</a></li>
                    <li class="breadcrumb-item active">{{ $survey->title }}</li>
                </ol>
            </div>
        </div>
    </div>
@stop

@section('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    --card-shadow: 0 10px 40px rgba(0,0,0,0.1);
    --hover-shadow: 0 20px 60px rgba(0,0,0,0.15);
}

/* Custom Scrollbar */
.custom-scroll::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}
.custom-scroll::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}
.custom-scroll::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #667eea, #764ba2);
    border-radius: 10px;
}
.custom-scroll::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(180deg, #5a6fd6, #6a4190);
}

/* Questions Container with Custom Scroll */
#questions-container {
    max-height: 600px;
    overflow-y: auto;
    padding-right: 10px;
    scroll-behavior: smooth;
}

/* Question Card Styles */
.question-card {
    border: none;
    border-radius: 16px;
    margin-bottom: 16px;
    background: #fff;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    overflow: hidden;
    position: relative;
}

.question-card::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
    background: var(--primary-gradient);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.question-card:hover {
    box-shadow: var(--hover-shadow);
    transform: translateY(-4px);
}

.question-card:hover::before {
    opacity: 1;
}

.question-card.dragging {
    opacity: 0.9;
    transform: rotate(2deg) scale(1.02);
    box-shadow: 0 25px 80px rgba(102, 126, 234, 0.4);
    z-index: 1000;
}

.question-card .card-header {
    background: linear-gradient(135deg, #f8f9ff 0%, #f0f4ff 100%);
    border-bottom: 1px solid rgba(102, 126, 234, 0.1);
    cursor: grab;
    padding: 16px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.question-card .card-header:active {
    cursor: grabbing;
}

.question-card .card-body {
    padding: 20px;
    background: #fff;
}

/* Drag Handle */
.question-handle {
    cursor: grab;
    color: #a0aec0;
    margin-right: 12px;
    font-size: 18px;
    transition: all 0.3s ease;
    padding: 8px;
    border-radius: 8px;
}

.question-handle:hover {
    color: #667eea;
    background: rgba(102, 126, 234, 0.1);
    transform: scale(1.1);
}

.question-handle:active {
    cursor: grabbing;
    transform: scale(0.95);
}

/* Question Type Badge */
.question-type-badge {
    font-size: 11px;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 20px;
    background: var(--primary-gradient);
    color: white;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Question Actions */
.question-actions {
    display: flex;
    gap: 8px;
}

.question-actions .btn {
    width: 36px;
    height: 36px;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    transition: all 0.3s ease;
    border: none;
}

.question-actions .btn-edit {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.question-actions .btn-edit:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.question-actions .btn-delete {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
    color: white;
}

.question-actions .btn-delete:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 15px rgba(238, 90, 36, 0.4);
}

/* Question Types Panel */
.question-types-panel {
    position: sticky;
    top: 80px;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: var(--card-shadow);
}

.question-types-panel .card-header {
    background: var(--primary-gradient);
    color: white;
    font-weight: 600;
    padding: 16px 20px;
    border: none;
}

.question-types-panel .card-body {
    padding: 16px;
    max-height: 500px;
    overflow-y: auto;
}

.question-type-btn {
    display: flex;
    align-items: center;
    width: 100%;
    padding: 14px 16px;
    margin-bottom: 8px;
    text-align: left;
    border: 2px solid #e8ecf4;
    background: #fff;
    border-radius: 12px;
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    font-weight: 500;
    color: #4a5568;
    cursor: pointer;
}

.question-type-btn:hover {
    background: linear-gradient(135deg, #f0f4ff 0%, #e8ecff 100%);
    border-color: #667eea;
    transform: translateX(8px) scale(1.02);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
    color: #667eea;
}

.question-type-btn:active {
    transform: translateX(4px) scale(0.98);
}

.question-type-btn i {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--primary-gradient);
    color: white;
    border-radius: 10px;
    margin-right: 12px;
    font-size: 14px;
}

/* Sortable Ghost */
.sortable-ghost {
    opacity: 0.4;
    background: linear-gradient(135deg, #e0e5ff 0%, #d0d8ff 100%);
    border-radius: 16px;
}

.sortable-chosen {
    box-shadow: 0 20px 60px rgba(102, 126, 234, 0.3);
}

.sortable-drag {
    opacity: 1 !important;
}

/* Empty State */
.empty-questions {
    text-align: center;
    padding: 60px 20px;
    color: #a0aec0;
}

.empty-questions i {
    font-size: 64px;
    margin-bottom: 20px;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

.empty-questions p {
    font-size: 16px;
    margin-bottom: 8px;
}

.empty-questions .arrow-hint {
    font-size: 24px;
    animation: bounce-right 1.5s ease-in-out infinite;
}

@keyframes bounce-right {
    0%, 100% { transform: translateX(0); }
    50% { transform: translateX(10px); }
}

/* Modal Enhancements */
.modal-content {
    border-radius: 20px;
    border: none;
    overflow: hidden;
}

.modal-header {
    background: var(--primary-gradient);
    color: white;
    border: none;
    padding: 20px 24px;
}

.modal-header .modal-title {
    font-weight: 600;
}

.modal-header .btn-close {
    filter: brightness(0) invert(1);
}

.modal-body {
    padding: 24px;
}

.modal-footer {
    border-top: 1px solid #e8ecf4;
    padding: 16px 24px;
}

/* Options List */
.options-list {
    background: #f8fafc;
    border-radius: 12px;
    padding: 16px;
    margin-top: 8px;
}

.option-item {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 10px;
    animation: slideIn 0.3s ease;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(-10px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.option-item input {
    border-radius: 10px;
    border: 2px solid #e2e8f0;
    padding: 10px 14px;
    transition: all 0.3s ease;
}

.option-item input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.option-item .btn-danger {
    border-radius: 10px;
    padding: 8px 12px;
}

/* Rating Preview */
.rating-preview {
    display: flex;
    gap: 4px;
}

.rating-preview .fa-star {
    font-size: 24px;
    color: #ffd700;
    transition: transform 0.2s ease;
}

.rating-preview .fa-star:hover {
    transform: scale(1.2);
}

/* Survey Settings Card */
.settings-card {
    border-radius: 20px;
    overflow: hidden;
    box-shadow: var(--card-shadow);
    margin-bottom: 24px;
}

.settings-card .card-header {
    background: linear-gradient(135deg, #f8f9ff 0%, #fff 100%);
    border-bottom: 1px solid #e8ecf4;
    padding: 20px 24px;
}

/* Builder Card */
.builder-card {
    border-radius: 20px;
    overflow: hidden;
    box-shadow: var(--card-shadow);
}

.builder-card .card-header {
    background: linear-gradient(135deg, #f8f9ff 0%, #fff 100%);
    border-bottom: 1px solid #e8ecf4;
    padding: 20px 24px;
}

/* Status Badge Animation */
.status-pulse {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.4); }
    70% { box-shadow: 0 0 0 10px rgba(102, 126, 234, 0); }
    100% { box-shadow: 0 0 0 0 rgba(102, 126, 234, 0); }
}

/* Form Controls */
.form-control, .form-check-input {
    border-radius: 10px;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

/* Buttons */
.btn-primary {
    background: var(--primary-gradient);
    border: none;
    border-radius: 10px;
    padding: 10px 20px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
}

/* Scroll to Top Button */
.scroll-top-btn {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 50px;
    height: 50px;
    background: var(--primary-gradient);
    color: white;
    border: none;
    border-radius: 50%;
    display: none;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    transition: all 0.3s ease;
    z-index: 1000;
}

.scroll-top-btn:hover {
    transform: scale(1.1);
}

.scroll-top-btn.show {
    display: flex;
}
</style>
@stop

@section('content')
<div class="container-fluid">
    <!-- Survey Settings Card -->
    <div class="card settings-card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-white"><i class="fa fa-cog mr-2"></i>{{ __('surveys.survey_settings') }}</h5>
            <div class="d-flex align-items-center gap-3">
                {!! $survey->getStatusBadge() !!}
                <a href="{{ route('surveys.responses.index', $survey->id) }}" class="btn btn-sm btn-info ml-2">
                    <i class="fa fa-list"></i> {{ __('surveys.responses') }} ({{ $survey->completedResponses()->count() }})
                </a>
                <a href="{{ route('surveys.analytics', $survey->id) }}" class="btn btn-sm btn-success ml-2">
                    <i class="fa fa-chart-bar"></i> {{ __('surveys.analytics') }}
                </a>
            </div>
        </div>
        <div class="card-body">
            {!! Form::model($survey, ['route' => ['surveys.update', $survey->id], 'method' => 'PUT']) !!}
            
            <div class="row">
                <div class="form-group col-md-6 mb-3">
                    {!! Form::label('title', __('surveys.fields.title') . '*') !!}
                    {!! Form::text('title', null, ['class' => 'form-control', 'required']) !!}
                </div>

                <div class="form-group col-md-3 mb-3">
                    {!! Form::label('status', __('surveys.fields.status')) !!}
                    {!! Form::select('status', __('surveys.status_options'), null, ['class' => 'form-control']) !!}
                </div>

                <div class="form-group col-md-3 mb-3">
                    {!! Form::label('max_responses', __('surveys.fields.max_responses')) !!}
                    {!! Form::number('max_responses', null, ['class' => 'form-control', 'min' => 0]) !!}
                </div>

                <div class="form-group col-md-12 mb-3">
                    {!! Form::label('description', __('surveys.fields.description')) !!}
                    {!! Form::textarea('description', null, ['class' => 'form-control', 'rows' => 2]) !!}
                </div>

                <div class="form-group col-md-3 mb-3">
                    {!! Form::label('start_date', __('surveys.fields.start_date')) !!}
                    {!! Form::datetimeLocal('start_date', $survey->start_date?->format('Y-m-d\TH:i'), ['class' => 'form-control']) !!}
                </div>

                <div class="form-group col-md-3 mb-3">
                    {!! Form::label('end_date', __('surveys.fields.end_date')) !!}
                    {!! Form::datetimeLocal('end_date', $survey->end_date?->format('Y-m-d\TH:i'), ['class' => 'form-control']) !!}
                </div>

                <div class="form-group col-md-2 mb-3">
                    <div class="form-check mt-4">
                        {!! Form::checkbox('allow_anonymous', 1, null, ['class' => 'form-check-input', 'id' => 'allow_anonymous']) !!}
                        {!! Form::label('allow_anonymous', __('surveys.fields.allow_anonymous'), ['class' => 'form-check-label']) !!}
                    </div>
                </div>

                <div class="form-group col-md-2 mb-3">
                    <div class="form-check mt-4">
                        {!! Form::checkbox('allow_multiple', 1, null, ['class' => 'form-check-input', 'id' => 'allow_multiple']) !!}
                        {!! Form::label('allow_multiple', __('surveys.fields.allow_multiple'), ['class' => 'form-check-label']) !!}
                    </div>
                </div>

                <div class="form-group col-md-2 mb-3">
                    <div class="form-check mt-4">
                        {!! Form::checkbox('show_progress', 1, null, ['class' => 'form-check-input', 'id' => 'show_progress']) !!}
                        {!! Form::label('show_progress', __('surveys.fields.show_progress'), ['class' => 'form-check-label']) !!}
                    </div>
                </div>

                <div class="form-group col-md-6 mb-3">
                    {!! Form::label('success_message', __('surveys.fields.success_message')) !!}
                    {!! Form::textarea('success_message', null, ['class' => 'form-control', 'rows' => 2]) !!}
                </div>

                <div class="form-group col-md-6 mb-3">
                    {!! Form::label('redirect_url', __('surveys.fields.redirect_url')) !!}
                    {!! Form::url('redirect_url', null, ['class' => 'form-control']) !!}
                </div>
            </div>

            <div class="form-group">
                {!! Form::submit(__('lang.save'), ['class' => 'btn btn-primary']) !!}
            </div>

            {!! Form::close() !!}
        </div>
    </div>

    <!-- Survey Builder -->
    <div class="row">
        <!-- Questions List -->
        <div class="col-md-9">
            <div class="card builder-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-white"><i class="fa fa-layer-group mr-2"></i>{{ __('surveys.survey_builder') }}</h5>
                    <span class="badge badge-primary status-pulse" id="question-count">{{ $survey->questions->count() }} {{ __('surveys.questions') }}</span>
                </div>
                <div class="card-body">
                    <div id="questions-container" class="custom-scroll">
                        @forelse($survey->questions as $question)
                            @include('admin.surveys.partials.question-card', ['question' => $question])
                        @empty
                            <div class="empty-questions" id="no-questions">
                                <i class="fa fa-clipboard-list"></i>
                                <p>{{ __('lang.no_data') }}</p>
                                <p class="arrow-hint">← {{ __('surveys.add_question') }}</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Question Types Panel -->
        <div class="col-md-3">
            <div class="card question-types-panel">
                <div class="card-header">
                    <h6 class="mb-0 text-white"><i class="fa fa-plus-circle mr-2"></i>{{ __('surveys.question_types') }}</h6>
                </div>
                <div class="card-body custom-scroll">
                    @foreach($questionTypes as $type => $label)
                        <button type="button" class="question-type-btn" data-type="{{ $type }}">
                            @switch($type)
                                @case('text') <i class="fa fa-font"></i> @break
                                @case('textarea') <i class="fa fa-align-left"></i> @break
                                @case('email') <i class="fa fa-envelope"></i> @break
                                @case('number') <i class="fa fa-hashtag"></i> @break
                                @case('radio') <i class="fa fa-dot-circle"></i> @break
                                @case('checkbox') <i class="fa fa-check-square"></i> @break
                                @case('select') <i class="fa fa-caret-square-down"></i> @break
                                @case('rating') <i class="fa fa-star"></i> @break
                                @case('yes_no') <i class="fa fa-toggle-on"></i> @break
                                @case('date') <i class="fa fa-calendar"></i> @break
                                @case('file') <i class="fa fa-upload"></i> @break
                            @endswitch
                            {{ __('surveys.types.' . $type) }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scroll to Top Button -->
<button class="scroll-top-btn" id="scrollTopBtn" onclick="scrollToTop()">
    <i class="fa fa-arrow-up"></i>
</button>

<!-- Question Edit Modal -->
<div class="modal fade" id="questionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa fa-plus-circle mr-2"></i>{{ __('surveys.add_question') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="question-form">
                    <input type="hidden" name="question_id" id="question_id">
                    <input type="hidden" name="type" id="question_type">

                    <div class="row">
                        <div class="form-group col-md-12 mb-3">
                            <label><i class="fa fa-question-circle mr-1"></i> {{ __('surveys.question.label') }} *</label>
                            <input type="text" name="label" id="question_label" class="form-control" required placeholder="Enter your question here...">
                        </div>

                        <div class="form-group col-md-12 mb-3">
                            <label><i class="fa fa-info-circle mr-1"></i> {{ __('surveys.question.description') }}</label>
                            <input type="text" name="description" id="question_description" class="form-control" placeholder="Optional helper text...">
                        </div>

                        <div class="form-group col-md-6 mb-3">
                            <label><i class="fa fa-i-cursor mr-1"></i> {{ __('surveys.question.placeholder') }}</label>
                            <input type="text" name="placeholder" id="question_placeholder" class="form-control" placeholder="Input placeholder...">
                        </div>

                        <div class="form-group col-md-6 mb-3">
                            <label><i class="fa fa-keyboard mr-1"></i> {{ __('surveys.question.default_value') }}</label>
                            <input type="text" name="default_value" id="question_default_value" class="form-control" placeholder="Default value...">
                        </div>

                        <div class="form-group col-md-12 mb-3">
                            <div class="form-check">
                                <input type="checkbox" name="is_required" id="question_is_required" class="form-check-input" value="1">
                                <label class="form-check-label"><i class="fa fa-asterisk text-danger mr-1"></i> {{ __('surveys.question.is_required') }}</label>
                            </div>
                        </div>

                        <!-- Options for radio/checkbox/select -->
                        <div class="form-group col-md-12 mb-3" id="options-section" style="display: none;">
                            <label><i class="fa fa-list-ul mr-1"></i> {{ __('surveys.question.options') }}</label>
                            <div class="options-list" id="options-list">
                                <div class="option-item">
                                    <input type="text" name="options[0][label]" class="form-control" placeholder="Option 1">
                                    <button type="button" class="btn btn-sm btn-danger remove-option" disabled><i class="fa fa-times"></i></button>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-secondary mt-2" id="add-option">
                                <i class="fa fa-plus"></i> {{ __('surveys.question.add_option') }}
                            </button>
                        </div>

                        <!-- Rating settings -->
                        <div class="form-group col-md-12 mb-3" id="rating-section" style="display: none;">
                            <label><i class="fa fa-star mr-1"></i> Rating Scale</label>
                            <div class="row mt-2">
                                <div class="col-md-4">
                                    <label class="small">Min</label>
                                    <input type="number" name="settings[min]" id="rating_min" class="form-control" value="1">
                                </div>
                                <div class="col-md-4">
                                    <label class="small">Max</label>
                                    <input type="number" name="settings[max]" id="rating_max" class="form-control" value="5">
                                </div>
                                <div class="col-md-4">
                                    <label class="small">Style</label>
                                    <select name="settings[style]" id="rating_style" class="form-control">
                                        <option value="stars">⭐ Stars</option>
                                        <option value="numbers">🔢 Numbers</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-dismiss="modal">{{ __('lang.cancel') }}</button>
                <button type="button" class="btn btn-primary" id="save-question"><i class="fa fa-save mr-1"></i> {{ __('lang.save') }}</button>
            </div>
        </div>
    </div>
</div>
@stop

@push('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
const surveyId = {{ $survey->id }};
const typesWithOptions = ['radio', 'checkbox', 'select'];

// Initialize Sortable with smooth animations
const questionsContainer = document.getElementById('questions-container');
new Sortable(questionsContainer, {
    animation: 300,
    easing: 'cubic-bezier(0.25, 1, 0.5, 1)',
    handle: '.question-handle',
    ghostClass: 'sortable-ghost',
    chosenClass: 'sortable-chosen',
    dragClass: 'sortable-drag',
    forceFallback: true,
    fallbackClass: 'sortable-fallback',
    fallbackOnBody: true,
    swapThreshold: 0.65,
    onStart: function(evt) {
        evt.item.classList.add('dragging');
        document.body.style.cursor = 'grabbing';
    },
    onEnd: function(evt) {
        evt.item.classList.remove('dragging');
        document.body.style.cursor = '';
        saveQuestionsOrder();
    }
});

// Scroll to top functionality
const scrollTopBtn = document.getElementById('scrollTopBtn');
questionsContainer.addEventListener('scroll', function() {
    if (questionsContainer.scrollTop > 200) {
        scrollTopBtn.classList.add('show');
    } else {
        scrollTopBtn.classList.remove('show');
    }
});

function scrollToTop() {
    questionsContainer.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

// Add question type button click with animation
document.querySelectorAll('.question-type-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const type = this.dataset.type;
        
        // Add click animation
        this.style.transform = 'scale(0.95)';
        setTimeout(() => {
            this.style.transform = '';
        }, 150);
        
        openQuestionModal(type);
    });
});

// Open question modal
function openQuestionModal(type, questionData = null) {
    document.getElementById('question_type').value = type;
    document.getElementById('question_id').value = questionData?.id || '';
    document.getElementById('question_label').value = questionData?.label || '';
    document.getElementById('question_description').value = questionData?.description || '';
    document.getElementById('question_placeholder').value = questionData?.placeholder || '';
    document.getElementById('question_default_value').value = questionData?.default_value || '';
    document.getElementById('question_is_required').checked = questionData?.is_required || false;

    // Show/hide options section
    const optionsSection = document.getElementById('options-section');
    const ratingSection = document.getElementById('rating-section');

    if (typesWithOptions.includes(type)) {
        optionsSection.style.display = 'block';
        ratingSection.style.display = 'none';
        
        // Populate options
        const optionsList = document.getElementById('options-list');
        optionsList.innerHTML = '';
        
        if (questionData?.options && questionData.options.length > 0) {
            questionData.options.forEach((opt, i) => addOptionField(opt.label, opt.value, i));
        } else {
            addOptionField('', '', 0);
            addOptionField('', '', 1);
        }
    } else if (type === 'rating') {
        optionsSection.style.display = 'none';
        ratingSection.style.display = 'block';
        
        if (questionData?.settings) {
            document.getElementById('rating_min').value = questionData.settings.min || 1;
            document.getElementById('rating_max').value = questionData.settings.max || 5;
            document.getElementById('rating_style').value = questionData.settings.style || 'stars';
        }
    } else {
        optionsSection.style.display = 'none';
        ratingSection.style.display = 'none';
    }

    // Show modal
    if (typeof bootstrap !== 'undefined') {
        const modal = new bootstrap.Modal(document.getElementById('questionModal'));
        modal.show();
    } else {
        $('#questionModal').modal('show');
    }
}

// Add option field with animation
function addOptionField(label = '', value = '', index = null) {
    const optionsList = document.getElementById('options-list');
    const newIndex = index !== null ? index : optionsList.querySelectorAll('.option-item').length;
    
    const div = document.createElement('div');
    div.className = 'option-item';
    div.innerHTML = `
        <input type="hidden" class="option-value" value="${value}">
        <input type="text" class="form-control option-label" placeholder="Option ${newIndex + 1}" value="${label}">
        <button type="button" class="btn btn-sm btn-danger remove-option"><i class="fa fa-times"></i></button>
    `;
    optionsList.appendChild(div);
    updateRemoveButtons();
    
    // Focus on new input
    div.querySelector('input').focus();
}

// Update remove buttons
function updateRemoveButtons() {
    const items = document.querySelectorAll('.option-item');
    items.forEach(item => {
        item.querySelector('.remove-option').disabled = items.length <= 2;
    });
}

// Add option button
document.getElementById('add-option').addEventListener('click', () => addOptionField());

// Remove option with animation
document.getElementById('options-list').addEventListener('click', function(e) {
    if (e.target.closest('.remove-option')) {
        const item = e.target.closest('.option-item');
        item.style.opacity = '0';
        item.style.transform = 'translateX(-20px)';
        setTimeout(() => {
            item.remove();
            updateRemoveButtons();
        }, 200);
    }
});

// Save question
document.getElementById('save-question').addEventListener('click', async function() {
    const form = document.getElementById('question-form');
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Build options array
    if (typesWithOptions.includes(data.type)) {
        const options = [];
        document.querySelectorAll('.option-item').forEach((item, i) => {
            const labelInput = item.querySelector('.option-label');
            const valueInput = item.querySelector('.option-value');
            const label = labelInput.value.trim();
            let value = valueInput.value;

            if (label) {
                if (!value) {
                    // Generate value from label for new options
                    value = label.toLowerCase().replace(/\s+/g, '_');
                }
                options.push({
                    label: label,
                    value: value
                });
            }
        });
        data.options = options;
    }

    // Build settings
    if (data.type === 'rating') {
        data.settings = {
            min: parseInt(document.getElementById('rating_min').value) || 1,
            max: parseInt(document.getElementById('rating_max').value) || 5,
            style: document.getElementById('rating_style').value || 'stars'
        };
    }

    data.is_required = document.getElementById('question_is_required').checked;

    const questionId = data.question_id;
    const url = questionId 
        ? `/{{ LaravelLocalization::getCurrentLocale() }}/admin/surveys/${surveyId}/questions/${questionId}`
        : `/{{ LaravelLocalization::getCurrentLocale() }}/admin/surveys/${surveyId}/questions`;
    const method = questionId ? 'PUT' : 'POST';

    // Show loading state
    const saveBtn = document.getElementById('save-question');
    const originalText = saveBtn.innerHTML;
    saveBtn.innerHTML = '<i class="fa fa-spinner fa-spin mr-1"></i> Saving...';
    saveBtn.disabled = true;

    try {
        const response = await fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (result.success) {
            location.reload();
        } else {
            alert(result.message || 'Error saving question');
            saveBtn.innerHTML = originalText;
            saveBtn.disabled = false;
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error saving question');
        saveBtn.innerHTML = originalText;
        saveBtn.disabled = false;
    }
});

// Save questions order with visual feedback
async function saveQuestionsOrder() {
    const questions = [];
    document.querySelectorAll('.question-card').forEach(card => {
        questions.push(parseInt(card.dataset.questionId));
    });

    try {
        await fetch(`/{{ LaravelLocalization::getCurrentLocale() }}/admin/surveys/${surveyId}/questions/reorder`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ questions: questions })
        });
        
        // Show success toast
        showToast('Order saved!', 'success');
    } catch (error) {
        console.error('Error reordering:', error);
        showToast('Error saving order', 'error');
    }
}

// Simple toast notification
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `position-fixed bottom-0 end-0 p-3`;
    toast.style.cssText = 'z-index: 9999; right: 20px; bottom: 20px;';
    toast.innerHTML = `
        <div class="alert alert-${type === 'success' ? 'success' : 'danger'} d-flex align-items-center" role="alert" style="border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
            <i class="fa fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} mr-2"></i>
            ${message}
        </div>
    `;
    document.body.appendChild(toast);
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 2000);
}

// Edit question
function editQuestion(questionId) {
    const card = document.querySelector(`[data-question-id="${questionId}"]`);
    const questionData = JSON.parse(card.dataset.question);
    openQuestionModal(questionData.type, questionData);
}

// Delete question with animation
async function deleteQuestion(questionId) {
    if (!confirm('{{ __("lang.confirm_delete") }}')) return;

    const card = document.querySelector(`[data-question-id="${questionId}"]`);
    card.style.transform = 'translateX(-100%)';
    card.style.opacity = '0';
    card.style.transition = 'all 0.3s ease';

    try {
        const response = await fetch(`/{{ LaravelLocalization::getCurrentLocale() }}/admin/surveys/${surveyId}/questions/${questionId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        });

        const result = await response.json();
        if (result.success) {
            setTimeout(() => {
                card.remove();
                updateQuestionCount();
                showToast('Question deleted!', 'success');
            }, 300);
        }
    } catch (error) {
        console.error('Error:', error);
        card.style.transform = '';
        card.style.opacity = '';
    }
}

function updateQuestionCount() {
    const count = document.querySelectorAll('.question-card').length;
    document.getElementById('question-count').textContent = count + ' {{ __("surveys.questions") }}';
}
</script>
@endpush