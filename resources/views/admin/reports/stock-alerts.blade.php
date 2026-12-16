@extends('admin.layouts.master')
@section('title', __('messages.stock_alerts'))

@push('styles')
<style>
    .sa-head{display:flex;justify-content:space-between;align-items:flex-end;gap:1rem;margin-bottom:1.25rem}.sa-head h1{font-size:1.5rem;font-weight:800;letter-spacing:-.03em;margin:0 0 .3rem}.sa-head p{margin:0;color:var(--text-muted);font-size:.87rem}
    .sa-cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.9rem;margin-bottom:1rem}.sa-card,.sa-panel{background:var(--card-bg);border:1px solid var(--border-color);border-radius:14px;box-shadow:0 3px 14px rgba(20,35,60,.035)}.sa-card{padding:1rem 1.1rem;display:flex;align-items:center;gap:.8rem}.sa-icon{width:42px;height:42px;display:grid;place-items:center;border-radius:12px;font-size:1.15rem;background:var(--brand-soft);color:var(--brand-text)}.sa-icon.red{background:rgba(229,72,77,.13);color:#d33c42}.sa-icon.amber{background:rgba(245,158,11,.15);color:#a66900}.sa-card small{display:block;color:var(--text-muted);font-size:.76rem;font-weight:600}.sa-card strong{display:block;font-size:1.35rem;line-height:1.2;font-weight:800;font-variant-numeric:tabular-nums}
    .sa-panel{overflow:hidden}.sa-toolbar{display:flex;justify-content:space-between;align-items:center;gap:1rem;padding:1rem 1.1rem;border-bottom:1px solid var(--border-color)}.sa-toolbar h2{font-size:.98rem;font-weight:750;margin:0}.sa-tabs{display:flex;gap:.35rem;flex-wrap:wrap}.sa-tab{border:1px solid var(--border-color);border-radius:999px;padding:.35rem .7rem;background:transparent;color:var(--text-muted);font-size:.75rem;font-weight:650}.sa-tab.active{background:var(--brand-soft);color:var(--brand-text);border-color:transparent}
    .sa-table{width:100%;border-collapse:collapse}.sa-table th{padding:.75rem 1rem;text-align:left;border-bottom:1px solid var(--border-color);color:var(--text-muted);font-size:.72rem;font-weight:650;white-space:nowrap}.sa-table td{padding:.78rem 1rem;border-bottom:1px solid var(--border-color);font-size:.82rem;vertical-align:middle}.sa-table tbody tr:last-child td{border-bottom:0}.sa-product{font-weight:700}.sa-code{font-size:.72rem;color:var(--text-muted);margin-top:.14rem}.sa-qty{font-weight:750;font-variant-numeric:tabular-nums}.sa-badge{display:inline-flex;align-items:center;gap:.35rem;padding:.25rem .6rem;border-radius:999px;font-size:.7rem;font-weight:700;white-space:nowrap}.sa-badge.out{background:rgba(229,72,77,.12);color:#cf343a}.sa-badge.low{background:rgba(245,158,11,.14);color:#9d6500}.sa-link{display:inline-flex;align-items:center;gap:.4rem;text-decoration:none;font-weight:650;font-size:.78rem;color:var(--brand-text)}.sa-empty{text-align:center;padding:3rem 1rem;color:var(--text-muted)}
    @media(max-width:680px){.sa-head{align-items:flex-start}.sa-cards{gap:.55rem}.sa-card{padding:.75rem;align-items:flex-start;flex-direction:column;gap:.45rem}.sa-card strong{font-size:1.15rem}.sa-toolbar{align-items:flex-start;flex-direction:column}.sa-table th,.sa-table td{padding:.65rem .55rem}.sa-hide-sm{display:none}}
</style>
@endpush

@section('content')
<div class="container-fluid">
    <header class="sa-head">
        <div><h1>{{ __('messages.stock_alerts') }}</h1><p>{{ __('messages.stock_alerts_description') }}</p></div>
        <a href="{{ route('products.index') }}" class="btn btn-outline-custom"><i class="bi bi-box-seam me-1"></i>{{ __('messages.view_products') }}</a>
    </header>

    <section class="sa-cards" aria-label="{{ __('messages.stock_alert_summary') }}">
        <article class="sa-card"><span class="sa-icon"><i class="bi bi-exclamation-diamond"></i></span><div><small>{{ __('messages.total_stock_alerts') }}</small><strong>{{ number_format($products->count()) }}</strong></div></article>
        <article class="sa-card"><span class="sa-icon red"><i class="bi bi-box-seam"></i></span><div><small>{{ __('messages.out_of_stock') }}</small><strong>{{ number_format($outOfStockCount) }}</strong></div></article>
        <article class="sa-card"><span class="sa-icon amber"><i class="bi bi-exclamation-triangle"></i></span><div><small>{{ __('messages.low_stock') }}</small><strong>{{ number_format($lowStockCount) }}</strong></div></article>
    </section>

    <section class="sa-panel">
        <div class="sa-toolbar">
            <h2>{{ __('messages.products_needing_attention') }}</h2>
            <div class="sa-tabs" role="group" aria-label="{{ __('messages.filter_stock_alerts') }}">
                <button class="sa-tab active" type="button" data-stock-filter="all">{{ __('messages.all') }} ({{ $products->count() }})</button>
                <button class="sa-tab" type="button" data-stock-filter="out">{{ __('messages.out_of_stock') }} ({{ $outOfStockCount }})</button>
                <button class="sa-tab" type="button" data-stock-filter="low">{{ __('messages.low_stock') }} ({{ $lowStockCount }})</button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="sa-table">
                <thead><tr><th>{{ __('messages.product') }}</th><th class="sa-hide-sm">{{ __('messages.category') }}</th><th>{{ __('messages.stock_quantity') }}</th><th>{{ __('messages.alert_level') }}</th><th class="text-end">{{ __('messages.action') }}</th></tr></thead>
                <tbody>
                @forelse ($products as $product)
                    @php($isOut = $product->stock_quantity <= 0)
                    <tr data-stock-state="{{ $isOut ? 'out' : 'low' }}">
                        <td><div class="sa-product">{{ $product->name }}</div><div class="sa-code">{{ $product->code }}</div></td>
                        <td class="sa-hide-sm">{{ $product->category->name ?? '—' }}</td>
                        <td class="sa-qty">{{ number_format($product->stock_quantity) }} {{ __('messages.units') }}</td>
                        <td><span class="sa-badge {{ $isOut ? 'out' : 'low' }}"><i class="bi bi-{{ $isOut ? 'x-circle' : 'exclamation-circle' }}"></i>{{ $isOut ? __('messages.out_of_stock') : __('messages.low_stock') }}</span></td>
                        <td class="text-end"><a class="sa-link" href="{{ route('products.show', $product->id) }}"><i class="bi bi-arrow-up-right-square"></i>{{ __('messages.view') }}</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="sa-empty"><i class="bi bi-check-circle fs-3 d-block mb-2"></i>{{ __('messages.no_stock_alerts') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-stock-filter]').forEach(button => button.addEventListener('click', () => {
        const filter = button.dataset.stockFilter;
        document.querySelectorAll('[data-stock-filter]').forEach(tab => tab.classList.toggle('active', tab === button));
        document.querySelectorAll('[data-stock-state]').forEach(row => { row.hidden = filter !== 'all' && row.dataset.stockState !== filter; });
    }));
</script>
@endpush
