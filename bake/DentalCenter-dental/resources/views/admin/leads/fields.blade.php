{{-- resources/views/admin/leads/fields.blade.php --}}
{{-- Used by both create.blade.php and edit.blade.php --}}

<div class="row">

    <div class="col-md-6">
        <div class="form-group">
            <label class="form-label">{{ __('Full Name') }} <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $lead->name ?? '') }}" required>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label class="form-label">{{ __('Phone') }} <span class="text-danger">*</span></label>
            <input type="text" name="phone" class="form-control"
                   value="{{ old('phone', $lead->phone ?? '') }}" required>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label class="form-label">{{ __('Email') }}</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email', $lead->email ?? '') }}">
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label class="form-label">{{ __('Source') }} <span class="text-danger">*</span></label>
            <select name="source" class="form-control" required>
                <option value="">{{ __('Select source...') }}</option>
                @foreach(\App\Models\Lead::SOURCES as $src)
                <option value="{{ $src }}"
                    {{ old('source', $lead->source ?? '') === $src ? 'selected' : '' }}>
                    {{ ucwords(str_replace('_', ' ', $src)) }}
                </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label class="form-label">{{ __('Status') }}</label>
            <select name="status" class="form-control">
                @foreach(\App\Models\Lead::STATUSES as $st)
                <option value="{{ $st }}"
                    {{ old('status', $lead->status ?? 'new') === $st ? 'selected' : '' }}>
                    {{ ucfirst($st) }}
                </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label class="form-label">{{ __('Service Interest') }}</label>
            <input type="text" name="service_interest" class="form-control"
                   placeholder="{{ __('e.g. Dental Implants, Whitening...') }}"
                   value="{{ old('service_interest', $lead->service_interest ?? '') }}">
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label class="form-label">{{ __('Assign to') }}</label>
            <select name="assigned_to" class="form-control">
                <option value="">{{ __('Unassigned') }}</option>
                @foreach($admins as $admin)
                <option value="{{ $admin->id }}"
                    {{ old('assigned_to', $lead->assigned_to ?? '') == $admin->id ? 'selected' : '' }}>
                    {{ $admin->name }}
                </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-md-12">
        <div class="form-group">
            <label class="form-label">{{ __('Notes') }}</label>
            <textarea name="notes" class="form-control" rows="3"
                      placeholder="{{ __('Any additional notes about this lead...') }}">{{ old('notes', $lead->notes ?? '') }}</textarea>
        </div>
    </div>

    <div class="col-12">
        <hr>
        <div class="d-flex justify-content-between">
            <a href="{{ route('leads.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left mr-1"></i> {{ __('Back') }}
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-1"></i> {{ __('Save Lead') }}
            </button>
        </div>
    </div>

</div>
