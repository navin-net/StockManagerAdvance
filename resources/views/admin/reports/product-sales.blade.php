@extends('admin.layouts.master')

@section('title', __('messages.product_sales_report'))

@php
    $periodLabel = match ($period) {
        'monthly' => $selectedDate->format('F Y'),
        'yearly' => $selectedDate->format('Y'),
        default => $selectedDate->format('d M Y'),
    };
    $revenueTotal = max((float) $summary['revenue'], 0.01);
@endphp

@push('styles')
<style>
    .psr{--psr-line:var(--border-color);--psr-muted:var(--text-muted);color:var(--text-color)}
    .psr-head{display:flex;justify-content:space-between;align-items:flex-end;gap:1rem;margin-bottom:1.2rem}
    .psr-title{display:flex;align-items:center;gap:.8rem}.psr-mark{width:46px;height:46px;display:grid;place-items:center;border-radius:13px;background:var(--brand-soft);color:var(--brand-text);font-size:1.25rem}
    .psr h1{font-size:1.5rem;font-weight:800;letter-spacing:-.035em;margin:0 0 .25rem}.psr-head p{margin:0;color:var(--psr-muted);font-size:.85rem}.psr .breadcrumb{font-size:.76rem;margin:.55rem 0 0}.psr .breadcrumb a{color:var(--psr-muted);text-decoration:none}.psr .breadcrumb a:hover{color:var(--brand-text)}
    .psr-filter{display:flex;flex-wrap:wrap;align-items:center;gap:.55rem;padding:.7rem;background:var(--card-bg);border:1px solid var(--psr-line);border-radius:12px}
    .psr-period{display:flex;gap:.2rem;padding:.2rem;background:var(--bg-color);border:1px solid var(--psr-line);border-radius:9px}.psr-period input{position:absolute;opacity:0;pointer-events:none}.psr-period label{margin:0;padding:.42rem .72rem;border-radius:7px;color:var(--psr-muted);font-size:.75rem;font-weight:700;cursor:pointer}.psr-period input:checked+label{background:var(--card-bg);color:var(--brand-text);box-shadow:0 1px 3px rgba(20,35,60,.12)}.psr-period input:focus-visible+label{outline:2px solid var(--brand);outline-offset:2px}
    .psr-filter .form-control{width:auto;min-width:145px;min-height:38px;border-color:var(--psr-line);background:var(--bg-color);color:var(--text-color);font-size:.8rem}.psr-filter .form-control:focus{border-color:var(--brand);box-shadow:0 0 0 .18rem rgba(var(--brand-rgb),.15)}.psr-apply{min-height:38px;padding:.45rem .9rem;border:0;border-radius:9px;background:var(--brand);color:#fff;font-size:.8rem;font-weight:700}
    .psr-period-note{display:flex;justify-content:space-between;align-items:center;gap:.8rem;margin:.8rem 0 1rem;color:var(--psr-muted);font-size:.82rem}.psr-period-note strong{color:var(--text-color)}
    .psr-kpis{display:grid;grid-template-columns:1.25fr repeat(3,1fr);gap:.85rem;margin-bottom:1rem}.psr-kpi{position:relative;overflow:hidden;padding:1rem 1.1rem;background:var(--card-bg);border:1px solid var(--psr-line);border-radius:13px;min-height:112px}.psr-kpi-main{background:linear-gradient(135deg,var(--brand),var(--brand-text));border-color:transparent;color:#fff}.psr-kpi-main .psr-kpi-label,.psr-kpi-main .psr-kpi-foot{color:rgba(255,255,255,.78)}.psr-kpi-label{display:block;color:var(--psr-muted);font-size:.75rem;font-weight:650}.psr-kpi-value{display:block;margin:.55rem 0 .2rem;font-size:1.55rem;line-height:1.15;font-weight:800;letter-spacing:-.025em;font-variant-numeric:tabular-nums}.psr-kpi-main .psr-kpi-value{font-size:1.8rem}.psr-kpi-foot{color:var(--psr-muted);font-size:.72rem}
    .psr-panel{background:var(--card-bg);border:1px solid var(--psr-line);border-radius:14px;overflow:hidden;box-shadow:0 3px 14px rgba(20,35,60,.035)}.psr-panel-head{display:flex;justify-content:space-between;align-items:center;gap:.8rem;padding:1rem 1.1rem;border-bottom:1px solid var(--psr-line)}.psr-panel-head h2{font-size:.98rem;font-weight:750;margin:0}.psr-search{position:relative;width:min(100%,260px)}.psr-search i{position:absolute;left:.72rem;top:50%;transform:translateY(-50%);color:var(--psr-muted)}.psr-search input{width:100%;height:36px;padding:.4rem .7rem .4rem 2rem;border:1px solid var(--psr-line);border-radius:8px;background:var(--bg-color);color:var(--text-color);font-size:.78rem}.psr-search input:focus{outline:0;border-color:var(--brand);box-shadow:0 0 0 .15rem rgba(var(--brand-rgb),.12)}
    .psr-table{width:100%;border-collapse:collapse}.psr-table th{padding:.7rem .85rem;background:var(--bg-color);border-bottom:1px solid var(--psr-line);color:var(--psr-muted);font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.045em;white-space:nowrap}.psr-table td{padding:.72rem .85rem;border-bottom:1px solid var(--psr-line);font-size:.82rem;vertical-align:middle}.psr-table tbody tr:hover{background:var(--hover-bg)}.psr-table tbody tr:last-child td{border-bottom:0}.psr-num{text-align:right;font-variant-numeric:tabular-nums;white-space:nowrap}.psr-rank{width:28px;height:28px;display:inline-grid;place-items:center;border-radius:8px;background:var(--bg-color);color:var(--psr-muted);font-size:.72rem;font-weight:750}.psr-rank.top{background:rgba(245,158,11,.15);color:#a66900}.psr-product{font-weight:700}.psr-code{margin-top:.15rem;color:var(--psr-muted);font-size:.7rem}.psr-revenue{min-width:155px}.psr-revenue strong{display:block;text-align:right;font-variant-numeric:tabular-nums}.psr-track{height:5px;margin-top:.4rem;overflow:hidden;border-radius:99px;background:var(--bg-color)}.psr-track span{display:block;height:100%;border-radius:inherit;background:var(--brand)}.psr-total{background:var(--bg-color);font-weight:800}.psr-empty{padding:3rem 1rem!important;text-align:center;color:var(--psr-muted)}.psr-empty i{display:block;font-size:1.7rem;margin-bottom:.4rem;opacity:.6}.psr-last{color:var(--psr-muted);font-size:.75rem;white-space:nowrap}
    @media(max-width:950px){.psr-kpis{grid-template-columns:repeat(2,minmax(0,1fr))}.psr-kpi-main{grid-column:span 2}}
    @media(max-width:650px){.psr-head{align-items:flex-start;flex-direction:column}.psr-filter{width:100%}.psr-period{width:100%;justify-content:space-between}.psr-period label{flex:1;text-align:center;padding:.42rem .3rem}.psr-filter .form-control{flex:1;min-width:0}.psr-apply{flex:none}.psr-kpis{gap:.6rem}.psr-kpi{padding:.85rem;min-height:102px}.psr-kpi-value{font-size:1.25rem}.psr-kpi-main .psr-kpi-value{font-size:1.5rem}.psr-panel-head{align-items:flex-start;flex-direction:column}.psr-search{width:100%}.psr-table th,.psr-table td{padding:.6rem .5rem}.psr-hide-sm{display:none}}
</style>
@endpush

@section('content')
<div class="container-fluid psr">
    <header class="psr-head">
        <div>
            <div class="psr-title"><span class="psr-mark"><i class="bi bi-bar-chart-line"></i></span><div><h1>{{ __('messages.product_sales_report') }}</h1><p>{{ __('messages.product_sales_subtitle') }}</p></div></div>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('messages.dashboard') }}</a></li><li class="breadcrumb-item"><a href="{{ route('reports') }}">{{ __('messages.reports') }}</a></li><li class="breadcrumb-item active" aria-current="page">{{ __('messages.product_sales_report') }}</li></ol></nav>
        </div>
    </header>

    <form method="GET" action="{{ route('reports.product-sales') }}" class="psr-filter mb-3">
        <div class="psr-period" role="group" aria-label="{{ __('messages.report_period') }}">
            <input type="radio" id="period-daily" name="period" value="daily" @checked($period === 'daily') onchange="this.form.submit()"><label for="period-daily">{{ __('messages.daily') }}</label>
            <input type="radio" id="period-monthly" name="period" value="monthly" @checked($period === 'monthly') onchange="this.form.submit()"><label for="period-monthly">{{ __('messages.monthly') }}</label>
            <input type="radio" id="period-yearly" name="period" value="yearly" @checked($period === 'yearly') onchange="this.form.submit()"><label for="period-yearly">{{ __('messages.yearly') }}</label>
        </div>
        @if ($period === 'daily')
            <input type="date" name="date" class="form-control" value="{{ $selectedDate->format('Y-m-d') }}" aria-label="{{ __('messages.date') }}">
        @elseif ($period === 'monthly')
            <input type="month" name="month" class="form-control" value="{{ $selectedDate->format('Y-m') }}" aria-label="{{ __('messages.month') }}">
        @else
            <input type="number" name="year" min="2000" max="2100" class="form-control" value="{{ $selectedDate->format('Y') }}" aria-label="{{ __('messages.year') }}">
        @endif
        <button type="submit" class="psr-apply"><i class="bi bi-funnel me-1"></i>{{ __('messages.view_report') }}</button>
    </form>

    <div class="psr-period-note"><span>{{ __('messages.showing_product_sales_for') }} <strong>{{ $periodLabel }}</strong></span><span>{{ number_format($products->count()) }} {{ __('messages.products_sold') }}</span></div>

    <section class="psr-kpis" aria-label="{{ __('messages.report_summary') }}">
        <article class="psr-kpi psr-kpi-main"><span class="psr-kpi-label">{{ __('messages.sales_revenue') }}</span><strong class="psr-kpi-value">${{ number_format($summary['revenue'], 2) }}</strong><span class="psr-kpi-foot">{{ __('messages.for_selected_period') }}</span></article>
        <article class="psr-kpi"><span class="psr-kpi-label">{{ __('messages.products_sold') }}</span><strong class="psr-kpi-value">{{ number_format($summary['products']) }}</strong><span class="psr-kpi-foot">{{ __('messages.unique_products') }}</span></article>
        <article class="psr-kpi"><span class="psr-kpi-label">{{ __('messages.units_sold') }}</span><strong class="psr-kpi-value">{{ number_format($summary['units']) }}</strong><span class="psr-kpi-foot">{{ __('messages.units_in_completed_sales') }}</span></article>
        <article class="psr-kpi"><span class="psr-kpi-label">{{ __('messages.orders') }}</span><strong class="psr-kpi-value">{{ number_format($summary['orders']) }}</strong><span class="psr-kpi-foot">{{ __('messages.completed_orders') }}</span></article>
    </section>

    <section class="psr-panel">
        <div class="psr-panel-head"><h2>{{ __('messages.sales_by_product') }}</h2><label class="psr-search"><i class="bi bi-search"></i><input type="search" id="productSearch" placeholder="{{ __('messages.search_products') }}" aria-label="{{ __('messages.search_products') }}"></label></div>
        <div class="table-responsive">
            <table class="psr-table">
                <thead><tr><th>{{ __('messages.rank') }}</th><th>{{ __('messages.product') }}</th><th class="text-end">{{ __('messages.units_sold') }}</th><th class="text-end psr-hide-sm">{{ __('messages.orders') }}</th><th class="text-end">{{ __('messages.revenue') }}</th></tr></thead>
                <tbody id="productSalesRows">
                @forelse ($products as $product)
                    @php($share = min(100, ((float) $product->revenue / $revenueTotal) * 100))
                    <tr data-product-search="{{ mb_strtolower($product->name.' '.$product->code) }}">
                        <td><span class="psr-rank {{ $loop->iteration <= 3 ? 'top' : '' }}">{{ $loop->iteration }}</span></td>
                        <td><div class="psr-product">{{ $product->name }}</div>@if($product->code)<div class="psr-code">{{ $product->code }}</div>@endif</td>
                        <td class="psr-num">{{ number_format($product->units_sold) }}</td>
                        <td class="psr-num psr-hide-sm">{{ number_format($product->order_count) }}</td>
                        <td class="psr-revenue"><strong>${{ number_format($product->revenue, 2) }}</strong><div class="psr-track"><span style="width:{{ $share }}%"></span></div></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="psr-empty"><i class="bi bi-bar-chart"></i>{{ __('messages.no_product_sales_for_period') }} <strong>{{ $periodLabel }}</strong></td></tr>
                @endforelse
                </tbody>
                @if ($products->isNotEmpty())
                    <tfoot><tr class="psr-total"><td colspan="2">{{ __('messages.total') }}</td><td class="psr-num">{{ number_format($summary['units']) }}</td><td class="psr-num psr-hide-sm">{{ number_format($summary['orders']) }}</td><td class="psr-num">${{ number_format($summary['revenue'], 2) }}</td></tr></tfoot>
                @endif
            </table>
            <div class="psr-empty d-none" id="productSearchEmpty">{{ __('messages.no_matching_records') }}</div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    const productSearch = document.getElementById('productSearch');
    if (productSearch) productSearch.addEventListener('input', () => {
        const query = productSearch.value.trim().toLocaleLowerCase();
        const rows = [...document.querySelectorAll('#productSalesRows [data-product-search]')];
        let visible = 0;
        rows.forEach(row => { row.hidden = !row.dataset.productSearch.includes(query); if (!row.hidden) visible++; });
        document.getElementById('productSearchEmpty').classList.toggle('d-none', visible > 0 || !query);
    });
</script>
@endpush
