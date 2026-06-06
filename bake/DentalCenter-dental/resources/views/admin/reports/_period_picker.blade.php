{{-- resources/views/admin/reports/_period_picker.blade.php --}}
<div class="card mb-3" style="border-radius:12px;border:none;box-shadow:0 2px 12px rgba(0,0,0,.06)">
    <div class="card-body py-2">
        <div class="d-flex align-items-center flex-wrap" style="gap:.4rem">
            <span class="text-muted small mr-2 font-weight-500">{{ __('Period:') }}</span>
            @foreach([
                '7d'         => __('7 days'),
                '30d'        => __('30 days'),
                '90d'        => __('90 days'),
                'month'      => __('This month'),
                'lastmonth'  => __('Last month'),
                'quarter'    => __('Quarter'),
                'year'       => __('Year'),
            ] as $key => $label)
            <a href="{{ route($current_route, array_merge(request()->except('from','to'), ['period' => $key])) }}"
               class="period-btn {{ ($period ?? request('period','30d')) === $key ? 'active' : '' }}">
                {{ $label }}
            </a>
            @endforeach

            <form method="GET" action="{{ route($current_route) }}"
                  class="d-flex align-items-center ml-auto" style="gap:.4rem">
                <input type="hidden" name="period" value="custom">
                <input type="date" name="from" value="{{ $from ?? request('from') }}"
                       class="form-control form-control-sm" style="width:130px">
                <span class="text-muted">—</span>
                <input type="date" name="to" value="{{ $to ?? request('to') }}"
                       class="form-control form-control-sm" style="width:130px">
                <button class="btn btn-sm btn-primary px-3">{{ __('Go') }}</button>
            </form>

            <a href="{{ route('reports.index', request()->only('period','from','to')) }}"
               class="btn btn-sm btn-outline-secondary ml-1">
                <i class="fas fa-arrow-left mr-1"></i>{{ __('All Reports') }}
            </a>
        </div>
    </div>
</div>
