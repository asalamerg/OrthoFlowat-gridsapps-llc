@extends('layoutes.admin.mastar')
@section('title', 'Before & After Cases')

@section('bredcrumb')
<div class="page-title">
    <div class="row align-items-center">
        <div class="col-6"><h3>Before & After Cases</h3></div>
        <div class="col-6">
            <ol class="breadcrumb justify-content-end">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashbord') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Before & After</li>
            </ol>
        </div>
    </div>
</div>
@stop

@section('styles')
<style>
.case-card{border-radius:14px;overflow:hidden;border:none;box-shadow:0 2px 12px rgba(0,0,0,.07);transition:all .2s;}
.case-card:hover{box-shadow:0 6px 24px rgba(0,0,0,.13);transform:translateY(-2px);}
.ba-split{display:grid;grid-template-columns:1fr 1fr;position:relative;height:180px;cursor:pointer;}
.ba-img{width:100%;height:100%;object-fit:cover;}
.ba-label{position:absolute;top:8px;font-size:10px;font-weight:700;padding:2px 8px;border-radius:6px;letter-spacing:.5px;}
.ba-before-lbl{left:6px;background:rgba(0,0,0,.55);color:#fff;}
.ba-after-lbl{right:6px;background:#1a6fc4;color:#fff;}
.ba-divider{position:absolute;left:50%;top:0;bottom:0;width:2px;background:#fff;transform:translateX(-50%);display:flex;align-items:center;justify-content:center;}
.ba-handle{width:22px;height:22px;background:#fff;border-radius:50%;border:2px solid #1a6fc4;display:flex;align-items:center;justify-content:center;font-size:9px;color:#1a6fc4;cursor:ew-resize;}
.filter-tab{padding:6px 16px;border-radius:20px;font-size:.8rem;font-weight:600;border:.5px solid #dee2e6;background:#fff;cursor:pointer;text-decoration:none;color:#495057;transition:all .15s;}
.filter-tab.active,.filter-tab:hover{background:#1a6fc4;color:#fff;border-color:#1a6fc4;}
.consent-badge{display:inline-flex;align-items:center;gap:3px;padding:2px 8px;border-radius:20px;font-size:10px;font-weight:600;}

/* Lightbox */
#lightbox{display:none;position:fixed;inset:0;background:rgba(0,0,0,.92);z-index:9999;align-items:center;justify-content:center;flex-direction:column;gap:16px;}
#lightbox.open{display:flex;}
#lightbox img{max-width:90vw;max-height:80vh;border-radius:10px;object-fit:contain;}
#lightbox-close{position:absolute;top:16px;right:20px;color:#fff;font-size:1.8rem;cursor:pointer;background:rgba(255,255,255,.1);width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;border:none;}
#lightbox-nav{display:flex;gap:12px;}
#lightbox-nav button{background:rgba(255,255,255,.15);border:none;color:#fff;padding:8px 20px;border-radius:20px;cursor:pointer;font-size:.85rem;font-weight:600;}
#lightbox-nav button:hover{background:rgba(255,255,255,.3);}
#lightbox-info{color:rgba(255,255,255,.75);font-size:.85rem;text-align:center;}
</style>
@stop

@section('content')
@php
    $safeLang = function ($key) {
        $value = __($key);
        if (is_array($value)) {
            return $key;
        }

        return is_scalar($value) ? (string) $value : $key;
    };

    $safeText = function ($value, $fallback = '—') {
        if (is_string($value) || is_numeric($value)) {
            return (string) $value;
        }

        if (is_array($value)) {
            $first = reset($value);
            return (is_string($first) || is_numeric($first)) ? (string) $first : $fallback;
        }

        if ($value instanceof \Illuminate\Support\Collection) {
            $first = $value->first();
            return (is_string($first) || is_numeric($first)) ? (string) $first : $fallback;
        }

        return $fallback;
    };
@endphp
<div class="container-fluid">

    {{-- Toolbar --}}
    <div class="card mb-3" style="border-radius:12px;border:none;box-shadow:0 2px 12px rgba(0,0,0,.06)">
        <div class="card-body py-2">
            <div class="d-flex align-items-center flex-wrap" style="gap:.5rem">

                {{-- Service filter tabs --}}
                <a href="{{ route('before_afters.index', request()->except('service_id','page')) }}"
                   class="filter-tab {{ !request('service_id') ? 'active' : '' }}">
                    {{ $safeLang('All') }}
                </a>
                @foreach($services as $id => $name)
                <a href="{{ route('before_afters.index', array_merge(request()->except('page'), ['service_id' => $id])) }}"
                   class="filter-tab {{ request('service_id') == $id ? 'active' : '' }}">
                    {{ Str::limit($safeText($name, ''), 22) }}
                </a>
                @endforeach

                {{-- Consent filter --}}
                <div class="ml-auto d-flex" style="gap:.4rem">
                    <a href="{{ route('before_afters.index', array_merge(request()->except('consent','page'), ['consent' => 'approved'])) }}"
                       class="filter-tab {{ request('consent') === 'approved' ? 'active' : '' }}" style="font-size:.75rem">
                        ✓ {{ $safeLang('Consented') }}
                    </a>
                    <a href="{{ route('before_afters.index', request()->except('consent','page')) }}"
                       class="filter-tab {{ !request('consent') ? 'active' : '' }}" style="font-size:.75rem">
                        {{ $safeLang('All') }}
                    </a>
                </div>

                @can('create_before_afters')
                <a href="{{ route('before_afters.create') }}" class="btn btn-sm btn-primary ml-2">
                    <i class="fas fa-plus mr-1"></i>{{ $safeLang('Add Case') }}
                </a>
                @endcan
            </div>
        </div>
    </div>

    {{-- Stats row --}}
    <div class="row mb-3">
        <div class="col-lg-3 col-6 mb-2">
            <div class="card text-center py-3" style="border-radius:12px;border:none;box-shadow:0 2px 12px rgba(0,0,0,.06)">
                <div class="text-muted small mb-1">{{ $safeLang('Total Cases') }}</div>
                <div style="font-size:1.8rem;font-weight:700;color:#1a6fc4">{{ $cases->total() }}</div>
            </div>
        </div>
        <div class="col-lg-3 col-6 mb-2">
            <div class="card text-center py-3" style="border-radius:12px;border:none;box-shadow:0 2px 12px rgba(0,0,0,.06)">
                <div class="text-muted small mb-1">{{ $safeLang('Consented') }}</div>
                <div style="font-size:1.8rem;font-weight:700;color:#28a745">{{ \App\Models\BeforeAfter::where('consent_status',true)->count() }}</div>
            </div>
        </div>
        <div class="col-lg-3 col-6 mb-2">
            <div class="card text-center py-3" style="border-radius:12px;border:none;box-shadow:0 2px 12px rgba(0,0,0,.06)">
                <div class="text-muted small mb-1">{{ $safeLang('Public') }}</div>
                <div style="font-size:1.8rem;font-weight:700;color:#fd7e14">{{ \App\Models\BeforeAfter::where('visibility','public')->where('status',true)->count() }}</div>
            </div>
        </div>
        <div class="col-lg-3 col-6 mb-2">
            <div class="card text-center py-3" style="border-radius:12px;border:none;box-shadow:0 2px 12px rgba(0,0,0,.06)">
                <div class="text-muted small mb-1">{{ $safeLang('Services') }}</div>
                <div style="font-size:1.8rem;font-weight:700;color:#6f42c1">{{ $services->count() }}</div>
            </div>
        </div>
    </div>

    {{-- Cases grid --}}
    @if($cases->count() === 0)
    <div class="card" style="border-radius:12px;border:none;box-shadow:0 2px 12px rgba(0,0,0,.06)">
        <div class="card-body text-center py-5">
            <i class="fas fa-images fa-3x text-muted opacity-50 d-block mb-3"></i>
            <h5 class="text-muted">{{ $safeLang('No before & after cases yet') }}</h5>
            <p class="text-muted small">{{ $safeLang('Add your first case to showcase results to patients.') }}</p>
            @can('create_before_afters')
            <a href="{{ route('before_afters.create') }}" class="btn btn-primary mt-2">
                <i class="fas fa-plus mr-1"></i>{{ $safeLang('Add First Case') }}
            </a>
            @endcan
        </div>
    </div>
    @else
    <div class="row">
        @foreach($cases as $case)
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card case-card">

                {{-- Before/After split with drag-reveal preview --}}
                <div class="ba-split" onclick="openLightbox({{ $case->id }}, 'before')"
                     title="{{ $safeLang('Click to view fullscreen') }}">
                    @if($case->image_before)
                    <img src="{{ asset($case->image_before) }}" class="ba-img" alt="Before" loading="lazy">
                    @else
                    <div style="background:#e9ecef;display:flex;align-items:center;justify-content:center;height:180px;font-size:11px;color:#6c757d">BEFORE</div>
                    @endif

                    @if($case->image_after)
                    <img src="{{ asset($case->image_after) }}" class="ba-img" alt="After" loading="lazy">
                    @else
                    <div style="background:#DCEEFF;display:flex;align-items:center;justify-content:center;height:180px;font-size:11px;color:#1a6fc4">AFTER</div>
                    @endif

                    <span class="ba-label ba-before-lbl">BEFORE</span>
                    <span class="ba-label ba-after-lbl">AFTER</span>
                    <div class="ba-divider"><div class="ba-handle">⟺</div></div>

                    {{-- Status overlay --}}
                    @if(!$case->status)
                    <div style="position:absolute;inset:0;background:rgba(0,0,0,.35);display:flex;align-items:center;justify-content:center;">
                        <span style="background:rgba(220,53,69,.85);color:#fff;padding:4px 12px;border-radius:6px;font-size:11px;font-weight:700">{{ $safeLang('Hidden') }}</span>
                    </div>
                    @endif
                </div>

                {{-- Card body --}}
                <div class="card-body py-2 px-3">
                    <div class="d-flex align-items-start justify-content-between mb-1">
                        <div class="font-weight-700 text-truncate" style="max-width:180px">
                            {{ $safeText($case->title, $safeText($case->service?->title, $safeLang('Untitled Case'))) }}
                        </div>
                        <div class="d-flex align-items-center" style="gap:4px">
                            @if($case->consent_status)
                            <span class="consent-badge" style="background:#d4edda;color:#155724">✓ {{ $safeLang('Consent') }}</span>
                            @else
                            <span class="consent-badge" style="background:#fff3cd;color:#856404">! {{ $safeLang('No consent') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="d-flex align-items-center flex-wrap text-muted" style="gap:.4rem;font-size:.75rem;margin-bottom:.4rem">
                        @if($case->service)
                        <span><i class="fas fa-tooth mr-1"></i>{{ Str::limit($safeText($case->service->title, ''), 20) }}</span>
                        @endif
                        @if($case->doctor)
                        <span><i class="fas fa-user-md mr-1"></i>{{ Str::limit($case->doctor->name, 18) }}</span>
                        @endif
                        @if($case->duration)
                        <span><i class="fas fa-clock mr-1"></i>{{ $case->duration }}</span>
                        @endif
                    </div>

                    <div class="d-flex" style="gap:.4rem">
                        <button onclick="openLightbox({{ $case->id }}, 'both')"
                                class="btn btn-sm btn-outline-primary flex-grow-1" style="font-size:.75rem">
                            <i class="fas fa-expand mr-1"></i>{{ $safeLang('Fullscreen') }}
                        </button>
                        @can('update_before_afters')
                        <a href="{{ route('before_afters.edit', $case->id) }}"
                           class="btn btn-sm btn-outline-secondary" style="font-size:.75rem">
                            <i class="fas fa-edit"></i>
                        </a>
                        @endcan
                        @can('delete_before_afters')
                        <form method="POST" action="{{ route('before_afters.destroy', $case->id) }}"
                              class="d-inline" onsubmit="return confirm('{{ $safeLang('Delete this case?') }}')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" style="font-size:.75rem">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-3">
        {{ $cases->links() }}
    </div>
    @endif

</div>

{{-- Lightbox --}}
<div id="lightbox" onclick="if(event.target===this)closeLightbox()">
    <button id="lightbox-close" onclick="closeLightbox()">✕</button>
    <div id="lightbox-info"></div>
    <div id="lightbox-img-wrap" style="display:flex;gap:12px;align-items:center;max-width:90vw">
        <img id="lightbox-img" src="" alt="">
    </div>
    <div id="lightbox-nav">
        <button onclick="lightboxToggle()">⟺ {{ $safeLang('Toggle Before/After') }}</button>
    </div>
</div>
@stop

@section('scripts')
@php
    $lbCases = $cases->map(function ($c) {
        return [
            'id' => $c->id,
            'title' => $c->title ?? (($c->service ? $c->service->title : null) ?? 'Case'),
            'before' => $c->image_before ? asset($c->image_before) : null,
            'after' => $c->image_after ? asset($c->image_after) : null,
            'service' => $c->service ? $c->service->title : null,
            'doctor' => $c->doctor ? $c->doctor->name : null,
        ];
    })->values();
@endphp
<script>
var lbCases = @json($lbCases);

var lbCurrent = 0;
var lbMode    = 'before'; // 'before' | 'after' | 'both'

function openLightbox(id, mode) {
    var idx = lbCases.findIndex(function(c){ return c.id === id; });
    if (idx < 0) return;
    lbCurrent = idx;
    lbMode    = mode || 'before';
    renderLightbox();
    document.getElementById('lightbox').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    document.getElementById('lightbox').classList.remove('open');
    document.body.style.overflow = '';
}

function lightboxToggle() {
    lbMode = lbMode === 'before' ? 'after' : 'before';
    renderLightbox();
}

function renderLightbox() {
    var c     = lbCases[lbCurrent];
    var img   = document.getElementById('lightbox-img');
    var info  = document.getElementById('lightbox-info');
    var src   = lbMode === 'after' ? (c.after || c.before) : (c.before || c.after);
    img.src   = src || '';
    info.innerHTML = '<strong>' + c.title + '</strong>'
        + (c.service ? ' &nbsp;·&nbsp; ' + c.service : '')
        + (c.doctor  ? ' &nbsp;·&nbsp; ' + c.doctor  : '')
        + ' &nbsp;·&nbsp; <em>' + (lbMode === 'after' ? 'AFTER' : 'BEFORE') + '</em>';
}

// Keyboard navigation
document.addEventListener('keydown', function(e){
    if (!document.getElementById('lightbox').classList.contains('open')) return;
    if (e.key === 'Escape')      closeLightbox();
    if (e.key === 'ArrowLeft')  { lbMode = 'before'; renderLightbox(); }
    if (e.key === 'ArrowRight') { lbMode = 'after';  renderLightbox(); }
});
</script>
@stop
