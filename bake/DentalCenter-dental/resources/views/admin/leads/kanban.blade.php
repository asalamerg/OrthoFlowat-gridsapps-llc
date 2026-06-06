@extends('layoutes.admin.mastar')
@section('title', __('Leads — Kanban Board'))

@section('bredcrumb')
<div class="page-title">
    <div class="row align-items-center">
        <div class="col-6"><h3>{{ __('Leads Pipeline') }}</h3></div>
        <div class="col-6">
            <ol class="breadcrumb justify-content-end">
                <li class="breadcrumb-item"><a href="{{ route('leads.index') }}">{{ __('Leads') }}</a></li>
                <li class="breadcrumb-item active">{{ __('Kanban') }}</li>
            </ol>
        </div>
    </div>
</div>
@stop

@section('styles')
<style>
.kanban-wrapper {
    display: flex;
    gap: 12px;
    overflow-x: auto;
    padding-bottom: 16px;
    align-items: flex-start;
}
.kanban-col {
    flex: 0 0 240px;
    background: #f8fafc;
    border: .5px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
    min-height: 200px;
}
.kanban-col-head {
    padding: 10px 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: .5px solid #e2e8f0;
    position: sticky;
    top: 0;
    background: #f8fafc;
    z-index: 1;
}
.col-title {
    font-size: .82rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.col-badge {
    font-size: .7rem;
    padding: 2px 7px;
    border-radius: 10px;
    font-weight: 600;
}
.kanban-cards {
    padding: 8px;
    min-height: 120px;
    transition: background .15s;
}
.kanban-cards.drag-over {
    background: rgba(26,111,196,.06);
    border-radius: 8px;
}
.lead-card {
    background: #fff;
    border: .5px solid #e2e8f0;
    border-radius: 9px;
    padding: 10px 12px;
    margin-bottom: 8px;
    cursor: grab;
    transition: transform .15s, box-shadow .15s;
    position: relative;
}
.lead-card:active { cursor: grabbing; }
.lead-card.dragging {
    opacity: .5;
    transform: rotate(1deg);
    box-shadow: 0 8px 24px rgba(0,0,0,.12);
}
.lead-card:hover {
    border-color: var(--primary, #1a6fc4);
    box-shadow: 0 2px 12px rgba(0,0,0,.08);
}
.lead-name { font-size: .84rem; font-weight: 600; color: #1e293b; margin-bottom: 3px; }
.lead-phone { font-size: .75rem; color: #64748b; }
.lead-source {
    display: inline-block;
    font-size: .67rem;
    padding: 1px 6px;
    border-radius: 8px;
    background: #f1f5f9;
    color: #64748b;
    margin-top: 5px;
    font-weight: 500;
}
.lead-actions {
    position: absolute;
    top: 8px;
    right: 8px;
    display: flex;
    gap: 3px;
    opacity: 0;
    transition: opacity .15s;
}
.lead-card:hover .lead-actions { opacity: 1; }
.lead-actions a, .lead-actions button {
    width: 22px; height: 22px;
    border-radius: 5px;
    border: .5px solid #e2e8f0;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: .65rem;
    color: #64748b;
    cursor: pointer;
    padding: 0;
    transition: all .15s;
}
.lead-actions a:hover, .lead-actions button:hover {
    background: #1a6fc4;
    border-color: #1a6fc4;
    color: #fff;
}
/* Column colour accents */
.col-new        { border-top: 3px solid #94a3b8; }
.col-contacted  { border-top: 3px solid #3b82f6; }
.col-interested { border-top: 3px solid #f59e0b; }
.col-booked     { border-top: 3px solid #8b5cf6; }
.col-converted  { border-top: 3px solid #22c55e; }
.col-lost       { border-top: 3px solid #ef4444; }
</style>
@stop

@section('content')
<div class="container-fluid">

    <div class="d-flex align-items-center justify-content-between mb-2">
        <div class="d-flex align-items-center gap-2" style="gap:.5rem;">
            <a href="{{ route('leads.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-list mr-1"></i> {{ __('Table View') }}
            </a>
            <a href="{{ route('leads.create') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus mr-1"></i> {{ __('Add Lead') }}
            </a>
        </div>
        <div class="small text-muted">
            {{ __('Drag cards between columns to update status') }}
        </div>
    </div>

    <div class="kanban-wrapper" id="kanbanWrapper">
        @php
            $colColors = [
                'new'        => ['bg'=>'#f1f5f9','text'=>'#475569'],
                'contacted'  => ['bg'=>'#dbeafe','text'=>'#1e40af'],
                'interested' => ['bg'=>'#fef3c7','text'=>'#92400e'],
                'booked'     => ['bg'=>'#ede9fe','text'=>'#5b21b6'],
                'converted'  => ['bg'=>'#dcfce7','text'=>'#166534'],
                'lost'       => ['bg'=>'#fee2e2','text'=>'#991b1b'],
            ];
        @endphp

        @foreach($columns as $status => $leads)
        @php $cc = $colColors[$status] ?? ['bg'=>'#f1f5f9','text'=>'#475569']; @endphp
        <div class="kanban-col col-{{ $status }}" data-status="{{ $status }}">
            <div class="kanban-col-head">
                <span class="col-title" style="color: {{ $cc['text'] }}">
                    {{ ucfirst($status) }}
                </span>
                <span class="col-badge" style="background: {{ $cc['bg'] }}; color: {{ $cc['text'] }}">
                    {{ $leads->count() }}
                </span>
            </div>
            <div class="kanban-cards" data-status="{{ $status }}">
                @foreach($leads as $lead)
                <div class="lead-card" draggable="true" data-id="{{ $lead->id }}" data-status="{{ $lead->status }}">
                    <div class="lead-actions">
                        <a href="{{ route('leads.show', $lead->id) }}" title="{{ __('View') }}">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('leads.edit', $lead->id) }}" title="{{ __('Edit') }}">
                            <i class="fas fa-edit"></i>
                        </a>
                        @if($lead->status !== 'converted')
                        <form method="POST" action="{{ route('leads.convert', $lead->id) }}"
                              onsubmit="return confirm('{{ __('Convert to patient?') }}')">
                            @csrf
                            <button type="submit" title="{{ __('Convert') }}" style="width:22px;height:22px;">
                                <i class="fas fa-user-plus"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                    <div class="lead-name">{{ $lead->name }}</div>
                    <div class="lead-phone">
                        <i class="fas fa-phone fa-xs mr-1"></i>{{ $lead->phone }}
                    </div>
                    <div>
                        <span class="lead-source">
                            {{ ucwords(str_replace('_', ' ', $lead->source)) }}
                        </span>
                        @if($lead->service_interest)
                        <span class="lead-source ml-1" style="background:#ede9fe;color:#5b21b6;">
                            {{ $lead->service_interest }}
                        </span>
                        @endif
                    </div>
                    @if($lead->assignedTo)
                    <div class="mt-1" style="font-size:.7rem;color:#94a3b8;">
                        <i class="fas fa-user fa-xs mr-1"></i>{{ $lead->assignedTo->name }}
                    </div>
                    @endif
                    <div style="font-size:.68rem;color:#cbd5e1;margin-top:5px;">
                        {{ $lead->created_at->diffForHumans() }}
                    </div>
                </div>
                @endforeach

                @if($leads->isEmpty())
                <div style="text-align:center;padding:20px 8px;font-size:.75rem;color:#cbd5e1;">
                    {{ __('No leads') }}
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>

</div>
@stop

@section('scripts')
<script>
(function () {
    var dragged = null;

    document.querySelectorAll('.lead-card').forEach(function (card) {
        card.addEventListener('dragstart', function (e) {
            dragged = card;
            card.classList.add('dragging');
            e.dataTransfer.effectAllowed = 'move';
        });
        card.addEventListener('dragend', function () {
            card.classList.remove('dragging');
        });
    });

    document.querySelectorAll('.kanban-cards').forEach(function (zone) {
        zone.addEventListener('dragover', function (e) {
            e.preventDefault();
            zone.classList.add('drag-over');
        });
        zone.addEventListener('dragleave', function () {
            zone.classList.remove('drag-over');
        });
        zone.addEventListener('drop', function (e) {
            e.preventDefault();
            zone.classList.remove('drag-over');

            if (!dragged) return;

            var newStatus = zone.dataset.status;
            var oldStatus = dragged.dataset.status;

            if (newStatus === oldStatus) return;

            // Optimistic UI update
            zone.insertBefore(dragged, zone.firstChild);
            dragged.dataset.status = newStatus;

            // Update column counts
            updateCounts();

            // AJAX status update
            fetch('{{ url('/en/admin/leads') }}/' + dragged.dataset.id + '/status', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ status: newStatus })
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (!data.success) {
                    // Rollback on error
                    alert('{{ __('Failed to update status. Please try again.') }}');
                    location.reload();
                }
            })
            .catch(function () {
                location.reload();
            });
        });
    });

    function updateCounts() {
        document.querySelectorAll('.kanban-col').forEach(function (col) {
            var status = col.dataset.status;
            var count = col.querySelectorAll('.lead-card').length;
            col.querySelector('.col-badge').textContent = count;
        });
    }
})();
</script>
@stop
