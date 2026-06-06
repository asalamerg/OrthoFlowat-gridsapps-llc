<div class="question-card" data-question-id="{{ $question->id }}" data-question="{{ json_encode($question) }}">
    <div class="card-header">
        <div class="d-flex align-items-center">
            <span class="question-handle" title="Drag to reorder">
                <i class="fa fa-grip-vertical"></i>
            </span>
            <span class="question-type-badge mr-2">{{ $question->getTypeLabel() }}</span>
            <strong class="question-label">{{ $question->label }}</strong>
            @if($question->is_required)
                <span class="text-danger ml-1" style="font-size: 18px;">*</span>
            @endif
        </div>
        <div class="question-actions">
            <button type="button" class="btn btn-edit" onclick="editQuestion({{ $question->id }})" title="Edit">
                <i class="fa fa-edit"></i>
            </button>
            <button type="button" class="btn btn-delete" onclick="deleteQuestion({{ $question->id }})" title="Delete">
                <i class="fa fa-trash"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        @if($question->description)
            <p class="text-muted small mb-3" style="font-style: italic;">
                <i class="fa fa-info-circle mr-1"></i>{{ $question->description }}
            </p>
        @endif
        
        <div class="question-preview">
            @switch($question->type)
                @case('text')
                @case('email')
                @case('number')
                    <div class="input-preview">
                        <input type="text" class="form-control" placeholder="{{ $question->placeholder ?: 'Enter your answer' }}" disabled 
                            style="background: #f8fafc; border: 2px dashed #e2e8f0; border-radius: 10px;">
                    </div>
                    @break
                    
                @case('textarea')
                    <div class="input-preview">
                        <textarea class="form-control" rows="3" placeholder="{{ $question->placeholder }}" disabled
                            style="background: #f8fafc; border: 2px dashed #e2e8f0; border-radius: 10px;"></textarea>
                    </div>
                    @break
                    
                @case('radio')
                    <div class="options-preview">
                        @foreach($question->options as $option)
                            <div class="custom-control custom-radio mb-2">
                                <input class="custom-control-input" type="radio" disabled id="radio_{{ $option->id }}">
                                <label class="custom-control-label" for="radio_{{ $option->id }}" style="color: #4a5568;">
                                    <span class="option-circle"></span>
                                    {{ $option->label }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                    @break
                    
                @case('checkbox')
                    <div class="options-preview">
                        @foreach($question->options as $option)
                            <div class="custom-control custom-checkbox mb-2">
                                <input class="custom-control-input" type="checkbox" disabled id="check_{{ $option->id }}">
                                <label class="custom-control-label" for="check_{{ $option->id }}" style="color: #4a5568;">
                                    {{ $option->label }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                    @break
                    
                @case('select')
                    <div class="input-preview">
                        <select class="form-control" disabled style="background: #f8fafc; border: 2px dashed #e2e8f0; border-radius: 10px;">
                            <option>-- Select an option --</option>
                            @foreach($question->options as $option)
                                <option>{{ $option->label }}</option>
                            @endforeach
                        </select>
                    </div>
                    @break
                    
                @case('rating')
                    @php
                        $max = $question->settings['max'] ?? 5;
                        $style = $question->settings['style'] ?? 'stars';
                    @endphp
                    <div class="rating-preview d-flex align-items-center" style="gap: 8px;">
                        @if($style === 'stars')
                            @for($i = 1; $i <= $max; $i++)
                                <i class="fa fa-star" style="font-size: 28px; color: {{ $i <= 3 ? '#ffd700' : '#e2e8f0' }}; cursor: pointer; transition: all 0.2s;"></i>
                            @endfor
                        @else
                            @for($i = 1; $i <= $max; $i++)
                                <span class="btn btn-sm {{ $i == 3 ? 'btn-primary' : 'btn-outline-secondary' }}" 
                                    style="width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600;">
                                    {{ $i }}
                                </span>
                            @endfor
                        @endif
                    </div>
                    @break
                    
                @case('yes_no')
                    <div class="yes-no-preview d-flex" style="gap: 16px;">
                        <button type="button" class="btn btn-outline-success px-4" disabled style="border-radius: 25px; border-width: 2px;">
                            <i class="fa fa-check mr-1"></i> {{ __('lang.yes') }}
                        </button>
                        <button type="button" class="btn btn-outline-danger px-4" disabled style="border-radius: 25px; border-width: 2px;">
                            <i class="fa fa-times mr-1"></i> {{ __('lang.no') }}
                        </button>
                    </div>
                    @break
                    
                @case('date')
                    <div class="input-preview">
                        <input type="date" class="form-control" disabled 
                            style="background: #f8fafc; border: 2px dashed #e2e8f0; border-radius: 10px; max-width: 250px;">
                    </div>
                    @break
                    
                @case('file')
                    <div class="file-upload-preview p-4 text-center" style="background: #f8fafc; border: 2px dashed #667eea; border-radius: 12px;">
                        <i class="fa fa-cloud-upload-alt mb-2" style="font-size: 32px; color: #667eea;"></i>
                        <p class="mb-0  small text-muted">Drag & drop file here or click to browse</p>
                    </div>
                    @break
            @endswitch
        </div>
    </div>
</div>

<style>
.question-label {
    font-size: 15px;
    color: #2d3748;
}

.options-preview .custom-control {
    padding-left: 28px;
}

.options-preview .custom-control-label::before,
.options-preview .custom-control-label::after {
    width: 20px;
    height: 20px;
    top: 0;
}

.custom-radio .custom-control-label::before {
    border: 2px solid #667eea;
}

.custom-checkbox .custom-control-label::before {
    border: 2px solid #667eea;
    border-radius: 4px;
}
</style>
