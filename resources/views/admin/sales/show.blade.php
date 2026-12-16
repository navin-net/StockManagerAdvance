@extends('admin.layouts.master')

@section('title', __('messages.view_sale'))

@php
    $paidTotal = (float) $sale->payments->where('status', 'completed')->sum('amount');
    $balance = max(0, (float) $sale->total_amount - $paidTotal);
    $subtotal = (float) ($sale->subtotal ?? $items->sum('subtotal'));
    $discount = (float) ($sale->discount ?? 0);
    $biller = $sale->biller;
    $customer = $sale->customer;
    $statusClass = match ($sale->status) { 'completed' => 'success', 'cancelled' => 'danger', default => 'warning' };
    $paymentClass = $balance <= 0 ? 'success' : ($paidTotal > 0 ? 'partial' : 'warning');
    $paymentMethodLabel = function ($method) {
        $key = 'messages.' . ($method ?? '');
        return $method && \Illuminate\Support\Facades\Lang::has($key) ? __($key) : ucfirst($method ?: '—');
    };
@endphp

@push('styles')
<style>
    .sale-detail{--sd-line:var(--border-color);--sd-muted:var(--text-muted);color:var(--text-color)}
    .sd-head{display:flex;justify-content:space-between;align-items:flex-end;gap:1rem;margin-bottom:1.1rem}.sd-head h1{font-size:1.5rem;font-weight:800;letter-spacing:-.035em;margin:0 0 .3rem}.sd-head .breadcrumb{font-size:.78rem;margin:0}.sd-head .breadcrumb a{color:var(--sd-muted);text-decoration:none}
    .sd-actions{display:flex;flex-wrap:wrap;gap:.5rem}.sd-actions .btn{display:inline-flex;align-items:center;gap:.4rem;font-size:.8rem;font-weight:650}
    .sd-paper,.sd-panel,.sd-metric{background:var(--card-bg);border:1px solid var(--sd-line);border-radius:14px;box-shadow:0 3px 14px rgba(20,35,60,.035)}.sd-paper{overflow:hidden}.sd-top{display:flex;justify-content:space-between;gap:1.5rem;padding:1.5rem;border-bottom:1px solid var(--sd-line);background:linear-gradient(135deg,var(--card-bg),var(--bg-color))}.sd-brand{display:flex;align-items:center;gap:.75rem}.sd-brand-icon{width:46px;height:46px;display:grid;place-items:center;border-radius:13px;background:var(--brand);color:#fff;font-size:1.2rem}.sd-brand-name{font-size:1.15rem;font-weight:800}.sd-brand-meta{margin-top:.22rem;color:var(--sd-muted);font-size:.78rem}.sd-reference{text-align:right}.sd-reference small{display:block;color:var(--sd-muted);font-size:.7rem;text-transform:uppercase;letter-spacing:.07em}.sd-reference strong{display:block;margin:.2rem 0 .45rem;color:var(--brand-text);font-size:1.1rem;overflow-wrap:anywhere}.sd-badges{display:flex;justify-content:flex-end;gap:.35rem;flex-wrap:wrap}.sd-badge{display:inline-flex;padding:.24rem .6rem;border-radius:999px;font-size:.68rem;font-weight:700;background:var(--hover-bg);color:var(--sd-muted)}.sd-badge.success{background:rgba(34,197,94,.13);color:#16864b}.sd-badge.warning{background:rgba(245,158,11,.14);color:#a66900}.sd-badge.danger{background:rgba(229,72,77,.13);color:#c9353b}.sd-badge.partial{background:rgba(14,165,233,.13);color:#087caf}
    .sd-parties{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1.2rem;padding:1.35rem 1.5rem;border-bottom:1px solid var(--sd-line)}.sd-party-label{margin-bottom:.45rem;color:var(--sd-muted);font-size:.69rem;font-weight:750;text-transform:uppercase;letter-spacing:.07em}.sd-party-name{font-size:.95rem;font-weight:750;margin-bottom:.3rem}.sd-party-line{color:var(--sd-muted);font-size:.78rem;line-height:1.55;overflow-wrap:anywhere}.sd-party-line i{width:16px;margin-right:.2rem}
    .sd-section-head{display:flex;justify-content:space-between;align-items:center;gap:.7rem;padding:1rem 1.25rem;border-bottom:1px solid var(--sd-line)}.sd-section-head h2{font-size:.94rem;font-weight:750;margin:0}.sd-count{padding:.22rem .55rem;border-radius:999px;background:var(--bg-color);color:var(--sd-muted);font-size:.7rem;font-weight:650}
    .sd-table{width:100%;border-collapse:collapse}.sd-table th{padding:.7rem .85rem;background:var(--bg-color);color:var(--sd-muted);font-size:.69rem;font-weight:700;text-align:left;text-transform:uppercase;letter-spacing:.04em;white-space:nowrap}.sd-table td{padding:.78rem .85rem;border-bottom:1px solid var(--sd-line);font-size:.8rem;vertical-align:middle}.sd-table tbody tr:last-child td{border-bottom:0}.sd-product{font-weight:700}.sd-code{margin-top:.12rem;color:var(--sd-muted);font-size:.7rem}.sd-num{text-align:right;white-space:nowrap;font-variant-numeric:tabular-nums}.sd-line-total{font-weight:750}.sd-bottom{display:grid;grid-template-columns:minmax(0,1fr) minmax(270px,.7fr);gap:1rem;padding:1.25rem;border-top:1px solid var(--sd-line)}.sd-note{align-self:start;padding:.85rem 1rem;border-radius:10px;background:var(--bg-color);color:var(--sd-muted);font-size:.78rem;line-height:1.5}.sd-totals{display:grid;gap:.62rem}.sd-total-row{display:flex;justify-content:space-between;gap:1rem;color:var(--sd-muted);font-size:.82rem}.sd-total-row strong{color:var(--text-color);font-weight:700;font-variant-numeric:tabular-nums}.sd-grand{margin-top:.15rem;padding-top:.75rem;border-top:1px solid var(--sd-line);font-size:.9rem;color:var(--text-color);font-weight:750}.sd-grand strong{color:var(--brand-text);font-size:1.25rem}
    .sd-metrics{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.8rem;margin:1rem 0}.sd-metric{padding:.9rem 1rem}.sd-metric span{display:block;color:var(--sd-muted);font-size:.74rem;font-weight:650}.sd-metric strong{display:block;margin-top:.25rem;font-size:1.2rem;font-weight:800;font-variant-numeric:tabular-nums}.sd-history{margin-top:1rem;overflow:hidden}.sd-method{display:inline-flex;align-items:center;gap:.4rem;font-weight:650}.sd-method i{color:var(--brand-text)}.sd-empty{padding:1.6rem;text-align:center;color:var(--sd-muted);font-size:.8rem}
    .sd-print-footer{display:none}
    @media(max-width:800px){.sd-parties{grid-template-columns:repeat(2,minmax(0,1fr))}.sd-bottom{grid-template-columns:1fr}.sd-note{order:2}}
    @media(max-width:560px){.sd-head{align-items:flex-start;flex-direction:column}.sd-actions{width:100%}.sd-actions .btn{flex:1;justify-content:center}.sd-top{padding:1rem;flex-direction:column}.sd-reference{text-align:left}.sd-badges{justify-content:flex-start}.sd-parties{grid-template-columns:1fr;padding:1rem;gap:1rem}.sd-table th,.sd-table td{padding:.65rem .5rem}.sd-hide-sm{display:none}.sd-metrics{gap:.5rem}.sd-metric{padding:.75rem}.sd-metric strong{font-size:1rem}}
    @page{size:A4;margin:13mm}
    @media print{
        html,body{background:#fff!important;color:#172b4d!important;font-size:10pt!important}
        body *{visibility:hidden!important}
        .sale-detail,.sd-paper,.sd-paper *{visibility:visible!important}
        .sale-detail{position:absolute!important;inset:0!important;width:100%!important;padding:0!important;margin:0!important}
        .sd-head,.sd-actions,.sd-metrics,.sd-history,.sidebar,.header,.footer,.back-to-top{display:none!important}
        .sd-paper{position:relative!important;width:100%!important;overflow:visible!important;border:0!important;border-radius:0!important;box-shadow:none!important;background:#fff!important;color:#172b4d!important;font-size:9pt!important}
        .sd-top{background:#fff!important;padding:0 0 12mm!important;border-color:#d9dee7!important}
        .sd-brand-icon{background:#243b68!important;color:#fff!important;print-color-adjust:exact;-webkit-print-color-adjust:exact}
        .sd-brand-name{font-size:16pt!important}.sd-reference strong{color:#243b68!important}
        .sd-parties{grid-template-columns:1fr 1fr 1fr!important;gap:8mm!important;padding:9mm 0!important;border-color:#d9dee7!important}
        .sd-section-head{padding:7mm 0 3mm!important;border-color:#d9dee7!important}
        .sd-table th{background:#f1f4f8!important;color:#475467!important;print-color-adjust:exact;-webkit-print-color-adjust:exact}
        .sd-table th,.sd-table td{padding:3mm 2.5mm!important;border-color:#d9dee7!important;font-size:8.5pt!important}
        .sd-table thead{display:table-header-group}.sd-table tr{break-inside:avoid;page-break-inside:avoid}
        .sd-bottom{grid-template-columns:1fr .8fr!important;padding:7mm 0!important;border-color:#d9dee7!important;break-inside:avoid;page-break-inside:avoid}
        .sd-note{background:#f6f8fb!important;color:#475467!important;print-color-adjust:exact;-webkit-print-color-adjust:exact}
        .sd-total-row,.sd-total-row strong,.sd-grand,.sd-grand strong{color:#172b4d!important}
        .sd-grand{border-color:#aeb8c7!important}.sd-grand strong{font-size:12pt!important}
        .sd-badge{border:1px solid #aeb8c7!important;background:#fff!important;color:#172b4d!important}
        .sd-print-footer{display:flex!important;justify-content:space-between;gap:1rem;margin-top:8mm;padding-top:4mm;border-top:1px solid #d9dee7;color:#667085!important;font-size:8pt!important}
    }
</style>
@endpush

@section('content')
<div class="container-fluid sale-detail">
    <header class="sd-head">
        <div>
            <h1>{{ __('messages.sale_details') }}</h1>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('messages.dashboard') }}</a></li><li class="breadcrumb-item"><a href="{{ route('sales.index') }}">{{ __('messages.sales_list') }}</a></li><li class="breadcrumb-item active" aria-current="page">{{ $sale->reference }}</li></ol></nav>
        </div>
        <div class="sd-actions">
            <a class="btn btn-outline-custom" href="{{ route('sales.index') }}"><i class="bi bi-arrow-left"></i>{{ __('messages.back_to_sales') }}</a>
            <a class="btn btn-outline-custom" href="{{ route('sales.edit', $sale->id) }}"><i class="bi bi-pencil"></i>{{ __('messages.edit_sale') }}</a>
            @if ($balance > 0 && $sale->status !== 'cancelled')<a class="btn btn-primary" href="{{ route('sales.payments', $sale->id) }}"><i class="bi bi-credit-card"></i>{{ __('messages.add_payments') }}</a>@endif
            <button class="btn btn-outline-custom" type="button" onclick="window.print()"><i class="bi bi-printer"></i>{{ __('messages.print_invoice') }}</button>
        </div>
    </header>

    <div class="sd-metrics">
        <article class="sd-metric"><span>{{ __('messages.total_amount') }}</span><strong>${{ number_format($sale->total_amount, 2) }}</strong></article>
        <article class="sd-metric"><span>{{ __('messages.paid') }}</span><strong>${{ number_format($paidTotal, 2) }}</strong></article>
        <article class="sd-metric"><span>{{ __('messages.balance_due') }}</span><strong>${{ number_format($balance, 2) }}</strong></article>
    </div>

    <article class="sd-paper">
        <header class="sd-top">
            <div>
                <div class="sd-brand"><span class="sd-brand-icon"><i class="bi bi-receipt"></i></span><div><div class="sd-brand-name">{{ $biller->name ?? ($shopInfo->name_shop ?? config('app.name')) }}</div><div class="sd-brand-meta">{{ $biller->address ?? $biller->city ?? '' }}</div></div></div>
            </div>
            <div class="sd-reference">
                <small>{{ __('messages.invoice_reference') }}</small><strong>{{ $sale->reference }}</strong>
                <div class="sd-badges"><span class="sd-badge {{ $statusClass }}">{{ __('messages.' . $sale->status) }}</span><span class="sd-badge {{ $paymentClass }}">{{ __('messages.' . ($balance <= 0 ? 'paid' : ($paidTotal > 0 ? 'partial' : 'unpaid'))) }}</span></div>
            </div>
        </header>

        <section class="sd-parties">
            <div><div class="sd-party-label">{{ __('messages.biller') }}</div><div class="sd-party-name">{{ $biller->name ?? ($shopInfo->name_shop ?? '—') }}</div>
                @if($biller?->address)<div class="sd-party-line"><i class="bi bi-geo-alt"></i>{{ $biller->address }}{{ $biller->city ? ', '.$biller->city : '' }}</div>@endif
                @if($biller?->email)<div class="sd-party-line"><i class="bi bi-envelope"></i>{{ $biller->email }}</div>@endif
                @if($biller?->phone)<div class="sd-party-line"><i class="bi bi-telephone"></i>{{ $biller->phone }}</div>@endif
            </div>
            <div><div class="sd-party-label">{{ __('messages.customer') }}</div><div class="sd-party-name">{{ $customer->name ?? __('messages.walk_in_customer') }}</div>
                @if($customer?->address)<div class="sd-party-line"><i class="bi bi-geo-alt"></i>{{ $customer->address }}{{ $customer->city ? ', '.$customer->city : '' }}</div>@endif
                @if($customer?->email)<div class="sd-party-line"><i class="bi bi-envelope"></i>{{ $customer->email }}</div>@endif
                @if($customer?->phone)<div class="sd-party-line"><i class="bi bi-telephone"></i>{{ $customer->phone }}</div>@endif
            </div>
            <div><div class="sd-party-label">{{ __('messages.sale_information') }}</div><div class="sd-party-name">{{ $sale->sale_type === 'pos' ? __('messages.pos_sale') : __('messages.standard_sale') }}</div><div class="sd-party-line"><i class="bi bi-calendar3"></i>{{ $sale->date?->format('d M Y, H:i') }}</div>@if($sale->user)<div class="sd-party-line"><i class="bi bi-person"></i>{{ $sale->user->name }}</div>@endif</div>
        </section>

        <section>
            <div class="sd-section-head"><h2>{{ __('messages.items') }}</h2><span class="sd-count">{{ number_format($items->sum('quantity')) }} {{ __('messages.units') }}</span></div>
            <div class="table-responsive"><table class="sd-table"><thead><tr><th>{{ __('messages.product') }}</th><th class="text-end">{{ __('messages.quantity') }}</th><th class="text-end">{{ __('messages.sale_price') }}</th><th class="text-end">{{ __('messages.line_total') }}</th></tr></thead>
                <tbody>@forelse($items as $item)<tr><td><div class="sd-product">{{ $item->product_name ?? $item->product->name ?? '—' }}</div>@if($item->product?->code)<div class="sd-code">{{ $item->product->code }}</div>@endif</td><td class="sd-num">{{ number_format($item->quantity) }}</td><td class="sd-num">${{ number_format($item->sale_price, 2) }}</td><td class="sd-num sd-line-total">${{ number_format($item->subtotal, 2) }}</td></tr>@empty<tr><td colspan="4" class="sd-empty">{{ __('messages.no_items') }}</td></tr>@endforelse</tbody>
            </table></div>
            <div class="sd-bottom"><div class="sd-note"><strong>{{ __('messages.sale_note') }}</strong><br>{{ $sale->note ?: __('messages.no_sale_note') }}</div><div class="sd-totals"><div class="sd-total-row"><span>{{ __('messages.subtotal') }}</span><strong>${{ number_format($subtotal, 2) }}</strong></div>@if($discount > 0)<div class="sd-total-row"><span>{{ __('messages.discount') }}</span><strong>−${{ number_format($discount, 2) }}</strong></div>@endif<div class="sd-total-row sd-grand"><span>{{ __('messages.total_amount') }}</span><strong>${{ number_format($sale->total_amount, 2) }}</strong></div><div class="sd-total-row"><span>{{ __('messages.paid') }}</span><strong>${{ number_format($paidTotal, 2) }}</strong></div><div class="sd-total-row"><span>{{ __('messages.balance_due') }}</span><strong>${{ number_format($balance, 2) }}</strong></div></div></div>
        </section>
        <footer class="sd-print-footer"><span>{{ __('messages.thank_you_for_business') }}</span><span>{{ __('messages.invoice_reference') }}: {{ $sale->reference }} · {{ $sale->date?->format('d M Y') }}</span></footer>
    </article>

    <section class="sd-panel sd-history">
        <div class="sd-section-head"><h2>{{ __('messages.payment_history') }}</h2><span class="sd-count">{{ $sale->payments->count() }}</span></div>
        <div class="table-responsive"><table class="sd-table"><thead><tr><th>{{ __('messages.date') }}</th><th>{{ __('messages.payment_method') }}</th><th class="sd-hide-sm">{{ __('messages.reference') }}</th><th>{{ __('messages.status') }}</th><th class="text-end">{{ __('messages.amount') }}</th></tr></thead><tbody>
            @forelse($sale->payments->sortByDesc('paid_at') as $payment)<tr><td>{{ $payment->paid_at?->format('d M Y, H:i') ?? '—' }}</td><td><span class="sd-method"><i class="bi bi-{{ $payment->method === 'cash' ? 'cash-coin' : ($payment->method === 'qr' ? 'qr-code' : 'credit-card') }}"></i>{{ $paymentMethodLabel($payment->method) }}</span></td><td class="sd-hide-sm">{{ $payment->reference ?: '—' }}</td><td><span class="sd-badge {{ $payment->status === 'completed' ? 'success' : 'warning' }}">{{ __('messages.' . $payment->status) }}</span></td><td class="sd-num sd-line-total">${{ number_format($payment->amount, 2) }}</td></tr>@empty<tr><td colspan="5" class="sd-empty">{{ __('messages.no_payments_recorded') }}</td></tr>@endforelse
        </tbody></table></div>
    </section>
</div>
@endsection
