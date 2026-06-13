@extends('layoutes.admin.mastar')
@section('title', __('Appointments Calendar'))

@section('bredcrumb')
<div class="page-title">
    <div class="row align-items-center">
        <div class="col-6"><h3>{{ __('Appointments Calendar') }}</h3></div>
        <div class="col-6">
            <ol class="breadcrumb justify-content-end">
                <li class="breadcrumb-item"><a href="{{ route('appointments.index') }}">{{ __('Appointments') }}</a></li>
                <li class="breadcrumb-item active">{{ __('Calendar') }}</li>
            </ol>
        </div>
    </div>
</div>
@stop

@section('vendor-style')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css">
@stop

@section('styles')
<style>
/* ── Calendar wrapper ──────────────────────────────────────────── */
#calendarWrap {
    background: #fff;
    border-radius: 14px;
    border: .5px solid #e2e8f0;
    padding: 16px;
    min-height: 600px;
}
/* ── FullCalendar overrides ─────────────────────────────────────── */
.fc .fc-toolbar-title          { font-size: 1.1rem; font-weight: 700; color: #1e293b; }
.fc .fc-button-primary         { background: #1a6fc4 !important; border-color: #1a6fc4 !important; border-radius: 7px !important; font-size: .8rem !important; padding: .3rem .75rem !important; }
.fc .fc-button-primary:hover   { background: #134f8f !important; border-color: #134f8f !important; }
.fc .fc-button-primary:disabled{ opacity: .4 !important; }
.fc-day-today                  { background: #eff6ff !important; }
.fc .fc-daygrid-event          { border-radius: 5px !important; font-size: .74rem !important; padding: 1px 4px !important; font-weight: 600 !important; border: none !important; cursor: pointer; }
.fc .fc-list-event:hover td    { background: #f8fafc !important; }
.fc .fc-list-event-title a     { font-size: .84rem !important; }
.fc-theme-standard td, .fc-theme-standard th { border-color: #f0f4f8 !important; }
/* ── Status legend ──────────────────────────────────────────────── */
.legend-item { display: inline-flex; align-items: center; gap: 6px; font-size: .78rem; font-weight: 500; color: #475569; margin-right: 14px; }
.legend-dot  { width: 10px; height: 10px; border-radius: 3px; flex-shrink: 0; }
/* ── Event popup ────────────────────────────────────────────────── */
#eventPopup {
    display: none;
    position: fixed;
    z-index: 9999;
    background: #fff;
    border: .5px solid #e2e8f0;
    border-radius: 14px;
    box-shadow: 0 8px 32px rgba(0,0,0,.14);
    width: 300px;
    padding: 0;
    overflow: hidden;
}
.popup-header { padding: 12px 14px; display: flex; align-items: center; justify-content: space-between; }
.popup-title  { font-size: .9rem; font-weight: 700; color: #1e293b; }
.popup-close  { cursor: pointer; color: #94a3b8; font-size: 1rem; line-height: 1; }
.popup-body   { padding: 0 14px 12px; }
.popup-row    { display: flex; align-items: flex-start; gap: 8px; margin-bottom: 7px; font-size: .82rem; }
.popup-icon   { color: #94a3b8; margin-top: 1px; font-size: .8rem; width: 14px; }
.popup-text   { color: #1e293b; }
.popup-actions{ padding: 10px 14px; background: #f8fafc; display: flex; gap: 6px; border-top: .5px solid #e2e8f0; flex-wrap: wrap; }
.popup-btn    { flex: 1; text-align: center; padding: 5px 10px; border-radius: 7px; font-size: .76rem; font-weight: 600; cursor: pointer; border: .5px solid transparent; transition: all .15s; text-decoration: none; }
.btn-confirm  { background: #dbeafe; color: #1e40af; border-color: #93c5fd; }
.btn-complete { background: #dcfce7; color: #166534; border-color: #86efac; }
.btn-noshow   { background: #f1f5f9; color: #475569; border-color: #cbd5e1; }
.btn-cancel   { background: #fee2e2; color: #991b1b; border-color: #fca5a5; }
.btn-edit     { background: #f5f3ff; color: #5b21b6; border-color: #c4b5fd; }
/* ── Toolbar ────────────────────────────────────────────────────── */
.cal-toolbar { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; flex-wrap: wrap; }
.cal-toolbar select { font-size: .82rem; padding: 5px 10px; border-radius: 8px; border: .5px solid #e2e8f0; color: #374151; background: #fff; }
.print-btn { margin-left: auto; }
</style>
@stop

@section('content')
<div class="container-fluid">

    {{-- Toolbar --}}
    <div class="cal-toolbar">

        {{-- Doctor filter --}}
        <div class="d-flex align-items-center gap-2" style="gap:.5rem;">
            <label class="small font-weight-bold text-muted mb-0">{{ __('Doctor') }}</label>
            <select id="doctorFilter" onchange="reloadCalendar()">
                <option value="">{{ __('All doctors') }}</option>
                @foreach($doctors as $doctor)
                <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- View switcher --}}
        <div class="d-flex align-items-center gap-2" style="gap:.5rem;">
            <label class="small font-weight-bold text-muted mb-0">{{ __('View') }}</label>
            <select id="viewSelect" onchange="calendar.changeView(this.value)">
                <option value="dayGridMonth">{{ __('Month') }}</option>
                <option value="timeGridWeek">{{ __('Week') }}</option>
                <option value="timeGridDay">{{ __('Day') }}</option>
                <option value="listWeek">{{ __('List') }}</option>
            </select>
        </div>

        {{-- New appointment --}}
        @can('create_appointments')
        <a href="{{ route('appointments.create') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus mr-1"></i>{{ __('New Appointment') }}
        </a>
        @endcan

        {{-- Print --}}
        <button class="btn btn-sm btn-outline-secondary print-btn" onclick="window.print()">
            <i class="fas fa-print mr-1"></i>{{ __('Print') }}
        </button>
    </div>

    {{-- Status legend --}}
    <div class="mb-2">
        @foreach([
            ['pending',     '#f59e0b', __('Pending')],
            ['confirmed',   '#3b82f6', __('Confirmed')],
            ['completed',   '#22c55e', __('Completed')],
            ['cancelled',   '#ef4444', __('Cancelled')],
            ['no_show',     '#94a3b8', __('No Show')],
            ['rescheduled', '#8b5cf6', __('Rescheduled')],
        ] as [$status, $color, $label])
        <span class="legend-item">
            <span class="legend-dot" style="background:{{ $color }};"></span>
            {{ $label }}
        </span>
        @endforeach
    </div>

    {{-- Calendar --}}
    <div id="calendarWrap">
        <div id="calendar"></div>
    </div>

</div>

{{-- Event popup --}}
<div id="eventPopup">
    <div class="popup-header" id="popupHeader">
        <span class="popup-title" id="popupTitle">—</span>
        <span class="popup-close" onclick="closePopup()">✕</span>
    </div>
    <div class="popup-body">
        <div class="popup-row"><i class="fas fa-user popup-icon"></i><span class="popup-text" id="popupPatient">—</span></div>
        <div class="popup-row"><i class="fas fa-user-md popup-icon"></i><span class="popup-text" id="popupDoctor">—</span></div>
        <div class="popup-row"><i class="fas fa-clock popup-icon"></i><span class="popup-text" id="popupTime">—</span></div>
        <div class="popup-row"><i class="fas fa-phone popup-icon"></i><span class="popup-text" id="popupPhone">—</span></div>
        <div class="popup-row" id="popupStatusRow"><i class="fas fa-circle popup-icon" id="popupStatusIcon"></i><span class="popup-text" id="popupStatus">—</span></div>
    </div>
    <div class="popup-actions" id="popupActions"></div>
</div>
@stop

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script>
var calendar;
var currentEventId = null;
var csrfToken = '{{ csrf_token() }}';
var lang = '{{ app()->getLocale() }}';

var statusColors = {
    pending:     '#f59e0b',
    confirmed:   '#3b82f6',
    completed:   '#22c55e',
    cancelled:   '#ef4444',
    no_show:     '#94a3b8',
    rescheduled: '#8b5cf6',
};

document.addEventListener('DOMContentLoaded', function () {
    var calEl = document.getElementById('calendar');

    calendar = new FullCalendar.Calendar(calEl, {
        initialView: 'dayGridMonth',
        direction:   lang === 'ar' ? 'rtl' : 'ltr',
        locale:      lang,
        height:      'auto',
        headerToolbar: {
            left:   'prev,next today',
            center: 'title',
            right:  '',
        },
        buttonText: {
            today: '{{ __("Today") }}',
            month: '{{ __("Month") }}',
            week:  '{{ __("Week") }}',
            day:   '{{ __("Day") }}',
            list:  '{{ __("List") }}',
        },
        events: function (info, successCallback, failureCallback) {
            var doctorId = document.getElementById('doctorFilter').value;
            fetch('{{ route('appointments.calendar') }}?start=' + info.startStr + '&end=' + info.endStr + (doctorId ? '&doctor_id=' + doctorId : ''), {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function (r) { return r.json(); })
            .then(function (data) { successCallback(data); })
            .catch(function (e) { failureCallback(e); });
        },
        eventDidMount: function (info) {
            // Color by status
            var status = info.event.extendedProps.status;
            var color  = statusColors[status] || '#94a3b8';
            info.el.style.backgroundColor = color;
            info.el.style.borderColor     = color;
        },
        eventClick: function (info) {
            info.jsEvent.preventDefault();
            showPopup(info.event, info.jsEvent);
        },
        dayCellDidMount: function (info) {
            // Highlight today
            if (info.isToday) {
                info.el.style.background = '#eff6ff';
            }
        },
        eventDrop: function (info) {
            // Drag to reschedule — update date via AJAX
            var newDate = info.event.startStr.split('T')[0];
            updateStatus(info.event.id, null, newDate);
        },
        editable:    true,
        droppable:   false,
        dayMaxEvents: 3,
    });

    calendar.render();
});

function reloadCalendar() {
    calendar.refetchEvents();
}

// ── Event popup ───────────────────────────────────────────────────────────

function showPopup(event, jsEvent) {
    currentEventId = event.id;
    var props = event.extendedProps;
    var status = props.status;

    document.getElementById('popupTitle').textContent    = event.title;
    document.getElementById('popupPatient').textContent  = props.patient || '—';
    document.getElementById('popupDoctor').textContent   = props.doctor  || '—';
    document.getElementById('popupPhone').textContent    = props.phone   || '—';
    document.getElementById('popupStatus').textContent   = ucfirst(status.replace('_', ' '));
    document.getElementById('popupTime').textContent     =
        (event.start ? formatTime(event.start) : '') +
        (event.end   ? ' — ' + formatTime(event.end) : '');

    // Header accent color
    var color = statusColors[status] || '#94a3b8';
    document.getElementById('popupHeader').style.borderBottom = '3px solid ' + color;

    // Action buttons
    var actions = document.getElementById('popupActions');
    actions.innerHTML = '';

    var editBtn = '<a href="{{ route('appointments.edit', '__ID__') }}" class="popup-btn btn-edit">'.replace('__ID__', currentEventId) + '{{ __('View / Edit') }}</a>';
    actions.innerHTML += editBtn;

    if (status === 'pending') {
        actions.innerHTML += '<button class="popup-btn btn-confirm" onclick="quickAction(\'confirm\')">{{ __('Confirm') }}</button>';
    }
    if (status === 'pending' || status === 'confirmed') {
        actions.innerHTML += '<button class="popup-btn btn-complete" onclick="quickAction(\'complete\')">{{ __('Complete') }}</button>';
        actions.innerHTML += '<button class="popup-btn btn-noshow" onclick="quickAction(\'no-show\')">{{ __('No Show') }}</button>';
        actions.innerHTML += '<button class="popup-btn btn-cancel" onclick="quickAction(\'cancel\')">{{ __('Cancel') }}</button>';
    }

    // Position popup near click
    var popup = document.getElementById('eventPopup');
    popup.style.display = 'block';
    var x = jsEvent.clientX + 10;
    var y = jsEvent.clientY + 10;
    if (x + 310 > window.innerWidth)  x = jsEvent.clientX - 320;
    if (y + 350 > window.innerHeight) y = jsEvent.clientY - 360;
    popup.style.left = x + 'px';
    popup.style.top  = y + 'px';
}

function closePopup() {
    document.getElementById('eventPopup').style.display = 'none';
    currentEventId = null;
}

document.addEventListener('click', function (e) {
    var popup = document.getElementById('eventPopup');
    if (popup.style.display === 'block' && !popup.contains(e.target)) {
        closePopup();
    }
});

// ── Quick actions ──────────────────────────────────────────────────────────

function quickAction(action) {
    if (!currentEventId) return;

    fetch('{{ route('appointments.confirm', '__ID__') }}'.replace('/confirm', '/' + action).replace('__ID__', currentEventId), {
        method: 'POST',
        headers: {
            'Content-Type':     'application/json',
            'X-CSRF-TOKEN':     csrfToken,
            'Accept':           'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify({})
    })
    .then(function (r) {
        if (r.ok || r.status === 302) {
            closePopup();
            calendar.refetchEvents();
        } else {
            alert('{{ __('Action failed. Please try again.') }}');
        }
    })
    .catch(function () { alert('{{ __('Network error.') }}'); });
}

function updateStatus(id, status, newDate) {
    var payload = {};
    if (status)  payload.status   = status;
    if (newDate) payload.new_date = newDate;

    fetch('{{ route('appointments.update-status', '__ID__') }}'.replace('__ID__', id), {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept':       'application/json',
        },
        body: JSON.stringify(payload)
    }).catch(function () {
        calendar.refetchEvents(); // Rollback visually
    });
}

// ── Utilities ─────────────────────────────────────────────────────────────

function formatTime(date) {
    return date.toLocaleTimeString(lang, { hour: '2-digit', minute: '2-digit', hour12: true });
}

function ucfirst(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}
</script>
@stop
