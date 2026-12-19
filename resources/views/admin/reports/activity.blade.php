@extends('admin.layouts.master')
@section('title', __('messages.activity_report'))

@php
    $types = ['sale','user','product','purchase','payment','customer','biller','supplier','company','category','subcategory','brand','unit','warehouse','quality','register'];
    $actions = ['created','updated','deleted','payment','opened','closed','login','logout'];
    $actionLabel = fn ($action) => __('messages.' . ($action === 'payment' ? 'payment_recorded' : 'activity_' . $action));
@endphp

@push('styles')
<style>
    .ar-head{display:flex;justify-content:space-between;align-items:flex-end;gap:1rem;margin-bottom:1.1rem}.ar-head h1{font-size:1.5rem;font-weight:800;letter-spacing:-.035em;margin:0 0 .25rem}.ar-head p{margin:0;color:var(--text-muted);font-size:.85rem}
    .ar-cards{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:.8rem;margin-bottom:1rem}.ar-card,.ar-panel{background:var(--card-bg);border:1px solid var(--border-color);border-radius:13px;box-shadow:0 3px 14px rgba(20,35,60,.035)}.ar-card{padding:.9rem 1rem}.ar-card small{display:block;color:var(--text-muted);font-size:.74rem;font-weight:650}.ar-card strong{display:block;margin-top:.35rem;font-size:1.45rem;font-weight:800;font-variant-numeric:tabular-nums}
    .ar-filter{display:grid;grid-template-columns:1.4fr repeat(4,minmax(130px,1fr)) auto;gap:.55rem;padding:.85rem;background:var(--card-bg);border:1px solid var(--border-color);border-radius:13px;margin-bottom:1rem}.ar-filter .form-control,.ar-filter .form-select{min-height:38px;background:var(--bg-color);color:var(--text-color);border-color:var(--border-color);font-size:.78rem}.ar-filter .btn{font-size:.8rem;font-weight:700}.ar-panel{overflow:hidden}.ar-panel-head{display:flex;justify-content:space-between;align-items:center;padding:.9rem 1rem;border-bottom:1px solid var(--border-color)}.ar-panel-head h2{font-size:.95rem;font-weight:750;margin:0}.ar-table{width:100%;border-collapse:collapse}.ar-table th{padding:.7rem .85rem;text-align:left;border-bottom:1px solid var(--border-color);color:var(--text-muted);font-size:.69rem;text-transform:uppercase;letter-spacing:.04em;white-space:nowrap}.ar-table td{padding:.72rem .85rem;border-bottom:1px solid var(--border-color);font-size:.8rem;vertical-align:middle}.ar-table tbody tr:last-child td{border-bottom:0}.ar-time{white-space:nowrap;color:var(--text-muted);font-size:.75rem}.ar-actor{font-weight:700}.ar-action{display:inline-flex;padding:.24rem .58rem;border-radius:999px;background:var(--brand-soft);color:var(--brand-text);font-size:.7rem;font-weight:700;white-space:nowrap}.ar-action.deleted{background:rgba(229,72,77,.12);color:#c9353b}.ar-action.payment{background:rgba(34,197,94,.13);color:#16864b}.ar-record{font-weight:650}.ar-link{color:var(--brand-text);font-size:.75rem;font-weight:700;text-decoration:none;white-space:nowrap}.ar-empty{padding:3rem 1rem!important;text-align:center;color:var(--text-muted)}.ar-pagination{padding:.8rem 1rem;border-top:1px solid var(--border-color);background:var(--card-bg)}
    .ar-pagination nav{display:flex;align-items:center;justify-content:space-between;gap:1rem}.ar-pagination nav>div{display:flex;align-items:center}.ar-pagination .small.text-muted{display:inline-flex;align-items:center;gap:.28rem;padding:.48rem .75rem;border:1px solid var(--border-color);border-radius:9px;background:var(--bg-color);color:var(--text-muted)!important;font-size:.76rem;white-space:nowrap}.ar-pagination .small .fw-semibold{color:var(--text-color);font-weight:750}.ar-pagination .pagination{margin:0;gap:.25rem}.ar-pagination .page-link{border-radius:8px!important;border-color:var(--border-color);background:var(--bg-color);color:var(--text-color);font-size:.78rem;box-shadow:none}.ar-pagination .page-item.active .page-link{background:var(--brand);border-color:var(--brand);color:#fff}.ar-pagination .page-item.disabled .page-link{background:var(--card-bg);color:var(--text-muted)}
    @media(max-width:1050px){.ar-filter{grid-template-columns:repeat(3,minmax(0,1fr))}.ar-filter .ar-search{grid-column:span 2}}@media(max-width:650px){.ar-head{align-items:flex-start}.ar-cards{grid-template-columns:repeat(2,minmax(0,1fr));gap:.55rem}.ar-card{padding:.75rem}.ar-filter{grid-template-columns:1fr 1fr}.ar-filter .ar-search{grid-column:span 2}.ar-filter .btn{grid-column:span 2}.ar-table th,.ar-table td{padding:.62rem .5rem}.ar-hide-sm{display:none}}
</style>
@endpush

@section('content')
<div class="container-fluid">
    <header class="ar-head"><div><h1>{{ __('messages.activity_report') }}</h1><p>{{ __('messages.activity_report_description') }}</p></div></header>

    <section class="ar-cards" aria-label="{{ __('messages.activity_summary') }}">
        <article class="ar-card"><small>{{ __('messages.total_activity') }}</small><strong>{{ number_format($summary['total']) }}</strong></article>
        <article class="ar-card"><small>{{ __('messages.activity_created_label') }}</small><strong>{{ number_format($summary['created']) }}</strong></article>
        <article class="ar-card"><small>{{ __('messages.activity_updated_label') }}</small><strong>{{ number_format($summary['updated']) }}</strong></article>
        <article class="ar-card"><small>{{ __('messages.activity_deleted_label') }}</small><strong>{{ number_format($summary['deleted']) }}</strong></article>
    </section>

    <form method="GET" action="{{ route('reports.activity') }}" class="ar-filter">
        <input class="form-control ar-search" type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="{{ __('messages.search_actor_or_record') }}">
        <select class="form-select" name="type"><option value="">{{ __('messages.all_records') }}</option>@foreach($types as $type)<option value="{{ $type }}" @selected(($filters['type'] ?? '') === $type)>{{ __('messages.activity_' . $type) }}</option>@endforeach</select>
        <select class="form-select" name="action"><option value="">{{ __('messages.all_actions') }}</option>@foreach($actions as $action)<option value="{{ $action }}" @selected(($filters['action'] ?? '') === $action)>{{ $actionLabel($action) }}</option>@endforeach</select>
        <input class="form-control" type="date" name="from" value="{{ $filters['from'] ?? '' }}" aria-label="{{ __('messages.from_date') }}">
        <input class="form-control" type="date" name="to" value="{{ $filters['to'] ?? '' }}" aria-label="{{ __('messages.to_date') }}">
        <button class="btn btn-primary" type="submit"><i class="bi bi-funnel me-1"></i>{{ __('messages.apply_filters') }}</button>
    </form>

    <section class="ar-panel">
        <div class="ar-panel-head"><h2>{{ __('messages.activity_history') }}</h2><span class="text-muted small">{{ $activities->total() }} {{ __('messages.records') }}</span></div>
        <div class="table-responsive">
            <table class="ar-table">
                <thead><tr><th>{{ __('messages.date') }}</th><th>{{ __('messages.performed_by') }}</th><th>{{ __('messages.action') }}</th><th>{{ __('messages.record') }}</th><th class="text-end">{{ __('messages.view') }}</th></tr></thead>
                <tbody>
                @forelse($activities as $activity)
                    @php($typeLabel = __('messages.activity_' . $activity->subject_type))
                    <tr>
                        <td class="ar-time">{{ $activity->created_at->format('d M Y, H:i:s') }}</td>
                        <td class="ar-actor">{{ $activity->actor_name }}</td>
                        <td><span class="ar-action {{ $activity->action }}">{{ $actionLabel($activity->action) }}</span></td>
                        <td><span class="ar-record">{{ $typeLabel }}:</span> {{ $activity->subject_name }}</td>
                        <td class="text-end">@if($activity->url)<a class="ar-link" href="{{ $activity->url }}">{{ __('messages.open_record') }} <i class="bi bi-arrow-up-right"></i></a>@else<span class="text-muted">—</span>@endif</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="ar-empty"><i class="bi bi-clock-history fs-3 d-block mb-2"></i>{{ __('messages.no_activity_found') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($activities->hasPages())<div class="ar-pagination">{{ $activities->links('pagination::bootstrap-5') }}</div>@endif
    </section>
</div>
@endsection
