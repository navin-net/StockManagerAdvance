@extends('admin.layouts.master')
@section('title', __('messages.dashboard'))

@php
    use Illuminate\Support\Facades\Lang;
    use Illuminate\Support\Facades\Route;

    $t = fn ($key, $fallback) => Lang::has('messages.' . $key) ? __('messages.' . $key) : $fallback;
    $user = auth()->user();
    $name = $user->first_name ?? $user->name;
    $hour = now()->hour;
    $greeting = $hour < 12 ? $t('good_morning', 'Good morning') : ($hour < 18 ? $t('good_afternoon', 'Good afternoon') : $t('good_evening', 'Good evening'));
    $maxTrend = max(1, (float) $salesTrend->max('total'));
    $quickLinks = [
        ['sales.create', 'sales/create', 'bi-receipt', __('messages.add_sale')],
        ['pos.index', 'admin/pos', 'bi-upc-scan', __('messages.open_pos')],
        ['products.create', 'admin/products/create', 'bi-box-seam', __('messages.add_product')],
        ['purchases.create', 'admin/purchases/create', 'bi-bag-plus', __('messages.add_purchase')],
    ];
@endphp

@push('styles')
<style>
    .dash { --dash-line:var(--border-color); --dash-muted:var(--text-muted); }
    .dash-head { display:flex;justify-content:space-between;align-items:flex-end;gap:1rem;margin-bottom:1.3rem; }
    .dash-head h1 {font-size:1.6rem;font-weight:800;letter-spacing:-.035em;margin:0 0 .3rem;}
    .dash-head p {margin:0;color:var(--dash-muted);font-size:.9rem;}
    .dash-date {display:inline-flex;align-items:center;gap:.5rem;padding:.55rem .8rem;border:1px solid var(--dash-line);border-radius:10px;color:var(--dash-muted);font-size:.82rem;background:var(--card-bg);}
    .dash-actions {display:flex;flex-wrap:wrap;gap:.6rem;margin-bottom:1.2rem;}
    .dash-action {display:inline-flex;align-items:center;gap:.5rem;padding:.62rem .85rem;border:1px solid var(--dash-line);border-radius:10px;background:var(--card-bg);color:var(--text-color);font-size:.82rem;font-weight:650;text-decoration:none;transition:.15s ease;}
    .dash-action:hover {border-color:var(--brand);background:var(--brand-soft);color:var(--brand-text);transform:translateY(-1px);}
    .dash-action:first-child {background:var(--brand);border-color:var(--brand);color:#fff;}
    .dash-action:first-child:hover {filter:brightness(.95);}
    .dash-grid {display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:1rem;margin-bottom:1rem;}
    .dash-card,.dash-panel {background:var(--card-bg);border:1px solid var(--dash-line);border-radius:14px;box-shadow:0 3px 14px rgba(20,35,60,.035);}
    .dash-card {padding:1rem 1.05rem;min-height:132px;display:flex;flex-direction:column;justify-content:space-between;}
    .dash-card-top {display:flex;justify-content:space-between;align-items:center;gap:.7rem;}
    .dash-label {font-size:.78rem;color:var(--dash-muted);font-weight:650;}
    .dash-icon {width:38px;height:38px;display:grid;place-items:center;border-radius:11px;background:var(--brand-soft);color:var(--brand-text);font-size:1.1rem;}
    .dash-icon.green {background:rgba(34,197,94,.13);color:#169653;}
    .dash-icon.amber {background:rgba(245,158,11,.15);color:#b97405;}
    .dash-icon.blue {background:rgba(14,165,233,.13);color:#087caf;}
    .dash-value {font-size:1.55rem;line-height:1.15;font-weight:800;letter-spacing:-.025em;font-variant-numeric:tabular-nums;margin:.55rem 0 .2rem;}
    .dash-foot {font-size:.74rem;color:var(--dash-muted);}
    .dash-main {display:grid;grid-template-columns:minmax(0,1.45fr) minmax(300px,.8fr);gap:1rem;margin-bottom:1rem;}
    .dash-panel {padding:1.15rem;min-width:0;}
    .dash-panel-head {display:flex;justify-content:space-between;align-items:center;gap:.7rem;margin-bottom:1rem;}
    .dash-panel-head h2 {font-size:.98rem;font-weight:750;margin:0;}
    .dash-panel-head a {font-size:.78rem;font-weight:650;text-decoration:none;color:var(--brand-text);white-space:nowrap;}
    .dash-chart {height:205px;display:flex;align-items:stretch;gap:.65rem;padding-top:.5rem;}
    .dash-day {flex:1;min-width:0;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;gap:.55rem;}
    .dash-bar-track {width:min(100%,34px);height:155px;display:flex;align-items:flex-end;background:var(--bg-color);border-radius:8px;overflow:hidden;}
    .dash-bar {width:100%;min-height:3px;border-radius:8px;background:linear-gradient(180deg,var(--brand),rgba(var(--brand-rgb),.5));}
    .dash-day-label {font-size:.7rem;color:var(--dash-muted);}
    .dash-day-total {font-size:.66rem;color:var(--text-color);font-weight:650;white-space:nowrap;}
    .dash-table {width:100%;border-collapse:collapse;}
    .dash-table th {padding:.55rem .4rem;border-bottom:1px solid var(--dash-line);color:var(--dash-muted);font-size:.7rem;font-weight:650;text-align:left;white-space:nowrap;}
    .dash-table td {padding:.68rem .4rem;border-bottom:1px solid var(--dash-line);font-size:.78rem;vertical-align:middle;}
    .dash-table tbody tr:last-child td {border-bottom:0;}
    .dash-ref {font-weight:700;color:var(--text-color);text-decoration:none;white-space:nowrap;}
    .dash-secondary {display:block;color:var(--dash-muted);font-size:.7rem;margin-top:.12rem;}
    .dash-money {font-weight:700;font-variant-numeric:tabular-nums;white-space:nowrap;}
    .dash-status {display:inline-flex;padding:.22rem .55rem;border-radius:999px;background:var(--hover-bg);color:var(--dash-muted);font-size:.68rem;font-weight:650;white-space:nowrap;}
    .dash-status.paid {background:rgba(34,197,94,.13);color:#16864b;}
    .dash-status.partial {background:rgba(245,158,11,.15);color:#a66900;}
    .dash-stock {display:grid;gap:0;}
    .dash-stock-row {display:flex;align-items:center;justify-content:space-between;gap:.7rem;padding:.72rem 0;border-bottom:1px solid var(--dash-line);}
    .dash-stock-row:last-child {border-bottom:0;}
    .dash-stock-name {font-size:.82rem;font-weight:650;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
    .dash-stock-code {font-size:.7rem;color:var(--dash-muted);margin-top:.12rem;}
    .dash-stock-qty {flex:none;padding:.28rem .55rem;border-radius:8px;background:rgba(245,158,11,.14);color:#a66900;font-size:.72rem;font-weight:750;white-space:nowrap;}
    .dash-stock-qty.out {background:rgba(229,72,77,.12);color:#d33c42;}
    .dash-empty {padding:1.8rem .7rem;text-align:center;color:var(--dash-muted);font-size:.82rem;}
    @media(max-width:1100px){.dash-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.dash-main{grid-template-columns:1fr}}
    @media(max-width:600px){.dash-head{align-items:flex-start}.dash-date{display:none}.dash-grid{gap:.65rem}.dash-card{padding:.85rem;min-height:120px}.dash-value{font-size:1.3rem}.dash-actions{display:grid;grid-template-columns:repeat(2,minmax(0,1fr))}.dash-action{justify-content:center;padding:.6rem .35rem;font-size:.75rem}.dash-panel{padding:.9rem}.dash-table th,.dash-table td{padding:.55rem .25rem}.dash-hide-sm{display:none}}
</style>
@endpush

@section('content')
<div class="container-fluid dash">
    <header class="dash-head">
        <div>
            <h1>{{ $greeting }}, {{ $name }}</h1>
            <p>{{ __('messages.dashboard_welcome') }}</p>
        </div>
        <div class="dash-date"><i class="bi bi-calendar3"></i>{{ now()->translatedFormat('l, d M Y') }}</div>
    </header>

    <nav class="dash-actions" aria-label="{{ __('messages.quick_actions') }}">
        @foreach ($quickLinks as [$routeName, $path, $icon, $label])
            <a class="dash-action" href="{{ Route::has($routeName) ? route($routeName) : url($path) }}"><i class="bi {{ $icon }}"></i>{{ $label }}</a>
        @endforeach
    </nav>

    <section class="dash-grid" aria-label="{{ __('messages.business_overview') }}">
        <article class="dash-card"><div class="dash-card-top"><span class="dash-label">{{ __('messages.total_products') }}</span><span class="dash-icon"><i class="bi bi-box-seam"></i></span></div><div><div class="dash-value">{{ number_format($productCount) }}</div><div class="dash-foot">{{ __('messages.in_product_catalog') }}</div></div></article>
        <article class="dash-card"><div class="dash-card-top"><span class="dash-label">{{ __('messages.todays_sales') }}</span><span class="dash-icon blue"><i class="bi bi-receipt"></i></span></div><div><div class="dash-value">${{ number_format($todaySalesTotal, 2) }}</div><div class="dash-foot">{{ number_format($todaySalesCount) }} {{ __('messages.sales_today_count') }}</div></div></article>
        <article class="dash-card"><div class="dash-card-top"><span class="dash-label">{{ __('messages.payments_received_today') }}</span><span class="dash-icon green"><i class="bi bi-cash-coin"></i></span></div><div><div class="dash-value">${{ number_format($todayPaid, 2) }}</div><div class="dash-foot">{{ __('messages.completed_payments') }}</div></div></article>
        <article class="dash-card"><div class="dash-card-top"><span class="dash-label">{{ __('messages.low_stock_items') }}</span><span class="dash-icon amber"><i class="bi bi-exclamation-triangle"></i></span></div><div><div class="dash-value">{{ number_format($lowStockCount) }}</div><div class="dash-foot">{{ __('messages.stock_alert_threshold') }}</div></div></article>
    </section>

    <section class="dash-main">
        <article class="dash-panel">
            <div class="dash-panel-head"><h2>{{ __('messages.sales_last_7_days') }}</h2><a href="{{ route('sales.index') }}">{{ __('messages.view_sales') }} <i class="bi bi-arrow-up-right"></i></a></div>
            <div class="dash-chart" role="img" aria-label="{{ __('messages.sales_last_7_days') }}">
                @foreach ($salesTrend as $day)
                    <div class="dash-day" title="{{ $day['label'] }}: ${{ number_format($day['total'], 2) }}">
                        <span class="dash-day-total">${{ number_format($day['total'], 0) }}</span>
                        <div class="dash-bar-track"><div class="dash-bar" style="height:{{ $day['total'] > 0 ? max(4, round($day['total'] / $maxTrend * 100)) : 0 }}%"></div></div>
                        <span class="dash-day-label">{{ $day['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </article>

        <article class="dash-panel">
            <div class="dash-panel-head"><h2>{{ __('messages.stock_alerts') }}</h2><a href="{{ route('products.index') }}">{{ __('messages.view_products') }} <i class="bi bi-arrow-up-right"></i></a></div>
            <div class="dash-stock">
                @forelse ($lowStockProducts as $product)
                    <div class="dash-stock-row">
                        <div class="min-w-0"><div class="dash-stock-name">{{ $product->name }}</div><div class="dash-stock-code">{{ $product->code }}</div></div>
                        <span class="dash-stock-qty {{ $product->stock_quantity <= 0 ? 'out' : '' }}">{{ number_format($product->stock_quantity) }} {{ __('messages.units') }}</span>
                    </div>
                @empty
                    <div class="dash-empty"><i class="bi bi-check-circle me-1"></i>{{ __('messages.no_low_stock_products') }}</div>
                @endforelse
            </div>
        </article>
    </section>

    <section class="dash-panel">
        <div class="dash-panel-head"><h2>{{ __('messages.recent_sales') }}</h2><a href="{{ route('sales.index') }}">{{ __('messages.view_sales') }} <i class="bi bi-arrow-up-right"></i></a></div>
        <div class="table-responsive">
            <table class="dash-table">
                <thead><tr><th>{{ __('messages.reference') }}</th><th>{{ __('messages.customer') }}</th><th class="dash-hide-sm">{{ __('messages.date') }}</th><th class="text-end">{{ __('messages.grand_total') }}</th><th class="text-end dash-hide-sm">{{ __('messages.paid') }}</th><th>{{ __('messages.payment_status') }}</th></tr></thead>
                <tbody>
                @forelse ($recentSales as $sale)
                    @php($paid = (float) ($sale->paid_amount ?? 0))
                    <tr>
                        <td><a class="dash-ref" href="{{ route('sales.show', $sale->id) }}">{{ $sale->reference }}</a></td>
                        <td>{{ $sale->customer->name ?? __('messages.walk_in_customer') }}</td>
                        <td class="dash-hide-sm">{{ $sale->date?->format('d M, H:i') }}</td>
                        <td class="text-end dash-money">${{ number_format($sale->total_amount, 2) }}</td>
                        <td class="text-end dash-money dash-hide-sm">${{ number_format($paid, 2) }}</td>
                        <td><span class="dash-status {{ $paid >= $sale->total_amount ? 'paid' : ($paid > 0 ? 'partial' : '') }}">{{ $paid >= $sale->total_amount ? __('messages.paid') : ($paid > 0 ? __('messages.partial') : __('messages.unpaid')) }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="dash-empty">{{ __('messages.no_recent_sales') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
