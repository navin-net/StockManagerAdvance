@extends('admin.layouts.master')
@section('title', $pageTitle)

@php
    $t = fn($key, $default) => \Illuminate\Support\Facades\Lang::has("messages.$key") ? __("messages.$key") : $default;
    $oldProductId = old('product_id');
    $selectedProduct = $products->firstWhere('id', $oldProductId);
    $oldType = old('type', 'increase');
@endphp

@push('styles')
<style>
    .adj {
        --muted: var(--text-muted);
        --line: var(--border-color);
        --accent: var(--brand);
        --accent-soft: var(--brand-soft);
        --accent-text: var(--brand-text);
        --paper: var(--card-bg);
        --wash: var(--bg-color);
    }

    .adj-head { display:flex; flex-wrap:wrap; align-items:flex-end; justify-content:space-between; gap:1rem; margin-bottom:1.25rem }
    .adj-eyebrow { color:var(--muted); font-size:.72rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase }
    .adj-head h1 { font-size:1.55rem; font-weight:800; letter-spacing:-.03em; margin:.25rem 0 .4rem }
    .adj-head .breadcrumb { margin:0; font-size:.82rem }
    .adj-chip { display:inline-flex; align-items:center; gap:.5rem; padding:.4rem .8rem; border:1px solid var(--line); border-radius:999px; background:var(--paper); color:var(--muted); font-size:.82rem }
    .adj-metrics { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:.7rem; margin-bottom:1.1rem }
    .adj-metric { padding:.85rem 1rem; background:var(--paper); border:1px solid var(--line); border-radius:12px }
    .adj-metric span { display:flex; align-items:center; gap:.45rem; color:var(--muted); font-size:.72rem; font-weight:650 }
    .adj-metric strong { display:block; margin-top:.4rem; font-size:1.35rem; letter-spacing:-.04em; font-variant-numeric:tabular-nums }

    .adj-panel { overflow:visible; background:var(--paper); border:1px solid var(--line); border-radius:14px }
    .adj-panel-head { display:flex; align-items:center; gap:.75rem; padding:1rem 1.15rem; border-bottom:1px solid var(--line) }
    .adj-panel-head > div { min-width:0; flex:1 }
    .adj-panel-head h2 { margin:0; font-size:.96rem; font-weight:750 }
    .adj-panel-head p { margin:.15rem 0 0; color:var(--muted); font-size:.77rem }
    .adj-panel-icon { width:36px; height:36px; flex:none; display:grid; place-items:center; border-radius:10px; background:var(--accent-soft); color:var(--accent-text); font-size:1rem }
    .adj-panel-body { padding:1.15rem }

    .adj-form .adj-field { margin-bottom:1.15rem }
    .adj-field > label { display:block; margin-bottom:.45rem; font-size:.82rem; font-weight:700 }
    .adj-required { color:#e86969; margin-left:2px }
    .adj-form .form-control { min-height:44px; border-radius:10px }
    .adj-form textarea.form-control { min-height:96px; resize:vertical }
    .adj-hint { margin-top:.4rem; color:var(--muted); font-size:.76rem }
    .adj-error { margin-top:.35rem; color:#e76f73; font-size:.76rem }
    .adj-error:empty { display:none }

    .adj-search { position:relative }
    .adj-search-icon { position:absolute; left:0; top:0; width:2.5rem; height:44px; display:grid; place-items:center; padding:0; border:0; background:transparent; color:var(--muted); z-index:2 }
    .adj-search-icon:hover { color:var(--accent-text) }
    .adj-search .form-control { padding-left:2.75rem }
    .adj-results { max-height:320px; overflow-y:auto; margin-top:.4rem; border:1px solid var(--line); border-radius:12px; background:var(--paper); box-shadow:0 12px 32px rgba(16,24,40,.14) }
    .adj-result { display:flex; align-items:center; gap:.7rem; padding:.6rem .75rem; cursor:pointer; border-bottom:1px solid var(--line) }
    .adj-result:last-child { border-bottom:0 }
    .adj-result:hover { background:var(--wash) }
    .adj-result.is-selected { background:var(--accent-soft) }
    .adj-result img { width:38px; height:38px; flex:none; object-fit:cover; border-radius:8px; border:1px solid var(--line); background:var(--wash) }
    .adj-result .txt { min-width:0; flex:1 }
    .adj-result .txt strong { display:block; font-size:.82rem; overflow:hidden; text-overflow:ellipsis; white-space:nowrap }
    .adj-result .txt small { color:var(--muted); font-size:.72rem }
    .adj-result > i { color:var(--accent-text) }
    .adj-stock { flex:none; padding:.2rem .5rem; border-radius:999px; background:var(--wash); color:var(--muted); font-size:.7rem; font-variant-numeric:tabular-nums }

    .adj-selected-card { display:flex; align-items:center; gap:.75rem; margin-top:.55rem; padding:.65rem .75rem; border:1px solid var(--line); border-radius:11px; background:var(--wash) }
    .adj-selected-card img { width:44px; height:44px; flex:none; object-fit:cover; border-radius:9px; border:1px solid var(--line); background:var(--paper) }
    .adj-selected-card .txt { min-width:0; flex:1 }
    .adj-selected-card .txt strong { display:block; font-size:.84rem; overflow:hidden; text-overflow:ellipsis; white-space:nowrap }
    .adj-selected-card .txt small { color:var(--muted); font-size:.74rem }
    .adj-remove { width:30px; height:30px; flex:none; display:grid; place-items:center; border:1px solid var(--line); border-radius:8px; background:var(--paper); color:var(--muted) }
    .adj-remove:hover { color:#e5484d; border-color:rgba(229,72,77,.35); background:rgba(229,72,77,.07) }
    .adj-empty { margin-top:.55rem; padding:1.1rem; border:1px dashed var(--line); border-radius:11px; background:var(--wash); color:var(--muted); font-size:.8rem; text-align:center }
    .adj-empty i { display:block; margin-bottom:.35rem; font-size:1.25rem; color:var(--accent-text) }

    .adj-types { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:.7rem }
    .adj-type { position:relative; display:flex; align-items:center; gap:.75rem; padding:.85rem; border:1px solid var(--line); border-radius:12px; background:var(--wash); cursor:pointer; transition:border-color .15s,background .15s,transform .15s }
    .adj-type:hover { border-color:var(--accent); transform:translateY(-1px) }
    .adj-type input { position:absolute; opacity:0; pointer-events:none }
    .adj-type:focus-within { outline:2px solid var(--accent); outline-offset:2px }
    .adj-type.is-active { border-color:var(--accent); background:var(--accent-soft); box-shadow:0 0 0 2px var(--accent-soft) }
    .adj-type-icon { width:38px; height:38px; flex:none; display:grid; place-items:center; border-radius:10px; background:var(--paper); color:var(--muted); font-size:1.05rem }
    .adj-type.is-active .adj-type-icon { background:var(--accent); color:#fff }
    .adj-type.is-down.is-active { border-color:#e5484d; background:rgba(229,72,77,.08); box-shadow:0 0 0 2px rgba(229,72,77,.1) }
    .adj-type.is-down.is-active .adj-type-icon { background:#e5484d }
    .adj-type strong { display:block; font-size:.84rem }
    .adj-type small { display:block; margin-top:.15rem; color:var(--muted); font-size:.72rem }

    .adj-qty { display:flex; align-items:center; gap:.5rem }
    .adj-step { width:44px; height:44px; flex:none; display:grid; place-items:center; border:1px solid var(--line); border-radius:10px; background:var(--wash); color:var(--text-color); font-size:1.1rem }
    .adj-step:hover { border-color:var(--accent); color:var(--accent-text); background:var(--accent-soft) }
    .adj-qty .form-control { text-align:center; font-size:1rem; font-weight:750; font-variant-numeric:tabular-nums }
    .adj-after { height:44px; display:flex; align-items:center; justify-content:space-between; padding:0 .9rem; border:1px solid var(--line); border-radius:10px; background:var(--wash) }
    .adj-after span { color:var(--muted); font-size:.75rem }
    .adj-after strong { font-size:1.15rem; letter-spacing:-.03em; font-variant-numeric:tabular-nums }

    .adj-reasons { display:flex; flex-wrap:wrap; gap:.4rem; margin-top:.55rem }
    .adj-reason { padding:.35rem .65rem; border:1px solid var(--line); border-radius:999px; background:var(--wash); color:var(--muted); font-size:.72rem; font-weight:650 }
    .adj-reason:hover { border-color:var(--accent); color:var(--accent-text); background:var(--accent-soft) }

    .adj-form-actions { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:.75rem; padding-top:1rem; border-top:1px solid var(--line) }
    .adj-form-actions > span { color:var(--muted); font-size:.76rem }
    .adj-form-actions > div { display:flex; gap:.55rem; margin-left:auto }
    .adj-form-actions .btn { min-height:42px; border-radius:10px; font-size:.83rem; font-weight:700 }

    .adj-summary { position:sticky; top:90px }
    .adj-summary-product { display:flex; align-items:center; gap:.7rem; padding-bottom:1rem; border-bottom:1px solid var(--line) }
    .adj-summary-product img { width:52px; height:52px; flex:none; object-fit:cover; border-radius:10px; border:1px solid var(--line); background:var(--wash) }
    .adj-summary-product strong { display:block; font-size:.86rem }
    .adj-summary-product small { color:var(--muted); font-size:.74rem }
    .adj-meta { margin:1rem 0 0 }
    .adj-meta > div { display:flex; align-items:baseline; justify-content:space-between; gap:1rem; padding:.5rem 0 }
    .adj-meta dt { color:var(--muted); font-size:.75rem }
    .adj-meta dd { margin:0; font-size:.85rem; font-weight:700; font-variant-numeric:tabular-nums }
    .adj-delta-up { color:#238e67 } .adj-delta-down { color:#e5484d }
    .adj-flow { display:flex; align-items:center; justify-content:space-between; gap:.5rem; margin-top:1rem; padding:.85rem; border-radius:11px; background:var(--wash) }
    .adj-flow > div { text-align:center; flex:1 }
    .adj-flow span { display:block; color:var(--muted); font-size:.68rem; margin-bottom:.25rem }
    .adj-flow strong { font-size:1.2rem; letter-spacing:-.04em; font-variant-numeric:tabular-nums }
    .adj-flow > i { color:var(--accent-text); flex:none }
    .adj-warning { margin-top:.85rem; padding:.7rem .8rem; border:1px solid rgba(229,72,77,.25); border-radius:10px; background:rgba(229,72,77,.07); color:#e5484d; font-size:.76rem; line-height:1.5 }
    .adj-warning[hidden] { display:none }
    .adj-note-box { margin-top:1rem; padding:.8rem; border:1px solid var(--line); border-radius:10px; color:var(--muted); font-size:.74rem; line-height:1.6; background:var(--wash) }
    .adj-note-box i { color:var(--accent-text); margin-right:.4rem }

    .adj-table-wrap { overflow-x:auto }
    .adj .table { --bs-table-bg:transparent; --bs-table-color:inherit; --bs-table-hover-bg:var(--wash); --bs-table-hover-color:inherit; --bs-table-border-color:var(--line); margin:0 }
    .adj .table thead th { color:var(--muted); font-size:.7rem; font-weight:800; text-transform:uppercase; letter-spacing:.05em; white-space:nowrap; background:var(--wash); border-bottom:1px solid var(--line); padding:.7rem .75rem }
    .adj .table tbody td { padding:.7rem .75rem; border-bottom:1px solid var(--line); vertical-align:middle; font-size:.82rem }
    .adj .table tbody tr:last-child td { border-bottom:0 }
    .adj-table-name strong { display:block; font-size:.82rem }
    .adj-table-name small { color:var(--muted); font-size:.72rem }
    .adj-badge { display:inline-flex; align-items:center; gap:.35rem; padding:.25rem .55rem; border-radius:999px; font-size:.74rem; font-weight:750; font-variant-numeric:tabular-nums }
    .adj-badge.is-up { background:rgba(31,170,116,.12); color:#238e67 }
    .adj-badge.is-down { background:rgba(229,72,77,.1); color:#e5484d }
    .adj-pagination { display:flex; justify-content:flex-end; margin-top:1rem }
    .adj-pagination .page-link { background:transparent; color:inherit; border-color:var(--line); font-size:.78rem }
    .adj-pagination .page-item.active .page-link { background:var(--accent); border-color:var(--accent); color:#fff }

    @media (max-width:1199.98px) { .adj-summary { position:static } }
    @media (max-width:767.98px) {
        .adj-head h1 { font-size:1.3rem }
        .adj-metrics { grid-template-columns:1fr }
        .adj-panel-head { padding:.9rem 1rem }
        .adj-panel-body { padding:1rem }
        .adj-types { grid-template-columns:1fr }
        .adj-form-actions > div { width:100% }
        .adj-form-actions .btn { flex:1 }
    }
    @media (prefers-reduced-motion:reduce) { .adj-type { transition:none } }
</style>
@endpush

@section('content')
<div class="container-fluid p-0 adj">
    <header class="adj-head no-print">
        <div>
            <div class="adj-eyebrow">Products / Inventory</div>
            <h1>{{ $pageTitle }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    @foreach ($breadcrumbs as $breadcrumb)
                        @if (!$breadcrumb['active'])
                            <li class="breadcrumb-item"><a href="{{ $breadcrumb['url'] }}" class="text-decoration-none">{{ $breadcrumb['label'] }}</a></li>
                        @else
                            <li class="breadcrumb-item active text-muted" aria-current="page">{{ $breadcrumb['label'] }}</li>
                        @endif
                    @endforeach
                </ol>
            </nav>
        </div>
        <span class="adj-chip"><i class="bi bi-shield-check"></i>{!! $t('inventory_safe', 'Stock changes are logged') !!}</span>
    </header>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i>{{ $t('please_correct_errors', 'Please correct the errors below.') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="adj-metrics no-print">
        <div class="adj-metric"><span><i class="bi bi-boxes"></i>{{ $t('products', 'Products') }}</span><strong>{{ $stockStats['products'] }}</strong></div>
        <div class="adj-metric"><span><i class="bi bi-stack"></i>{{ $t('total_stock', 'Total stock') }}</span><strong>{{ number_format($stockStats['stock']) }}</strong></div>
        <div class="adj-metric"><span><i class="bi bi-exclamation-circle"></i>{{ $t('low_stock', 'Low stock') }} (&le;10)</span><strong>{{ $stockStats['low'] }}</strong></div>
    </div>

    <div class="row g-3">
        <div class="col-xl-8">
            <section class="adj-panel no-print">
                <div class="adj-panel-head">
                    <span class="adj-panel-icon"><i class="bi bi-sliders2"></i></span>
                    <div><h2>{{ $t('add_adjustment', 'Add Adjustment') }}</h2><p>Choose a product, set the change, and record why it happened.</p></div>
                </div>
                <div class="adj-panel-body">
                    <form method="POST" action="{{ route('products.adjustment.store') }}" class="adj-form" id="adjustmentForm">
                        @csrf
                        <input type="hidden" name="product_id" id="productId" value="{{ $oldProductId }}">

                        <div class="adj-field">
                            <label for="productSearch">{{ $t('product', 'Product') }} <span class="adj-required">*</span></label>
                            <div class="adj-search">
                                <button type="button" class="adj-search-icon" id="productSearchIcon" aria-label="Show products"><i class="bi bi-search"></i></button>
                                <input type="text" class="form-control" id="productSearch" autocomplete="off"
                                       placeholder="{{ $t('click_browse_products', 'Click to browse products, or type to filter...') }}"
                                       value="{{ $selectedProduct ? $selectedProduct->name . ' (' . $selectedProduct->code . ')' : old('product_search', '') }}">
                                <div id="productDropdown" class="adj-results" style="display:none"></div>
                            </div>
                            <div class="adj-error" id="productError">@error('product_id'){{ $message }}@enderror</div>
                            <div id="selectedProduct"></div>
                        </div>

                        <div class="adj-field">
                            <label>{{ $t('adjustment_type', 'Adjustment type') }} <span class="adj-required">*</span></label>
                            <div class="adj-types">
                                <label class="adj-type {{ $oldType === 'increase' ? 'is-active' : '' }}" data-type="increase">
                                    <input type="radio" name="type" value="increase" @checked($oldType === 'increase')>
                                    <span class="adj-type-icon"><i class="bi bi-arrow-up-circle"></i></span>
                                    <span class="flex-grow-1"><strong>{{ $t('increase_stock', 'Increase stock') }}</strong><small>Add units to this product</small></span>
                                </label>
                                <label class="adj-type is-down {{ $oldType === 'decrease' ? 'is-active' : '' }}" data-type="decrease">
                                    <input type="radio" name="type" value="decrease" @checked($oldType === 'decrease')>
                                    <span class="adj-type-icon"><i class="bi bi-arrow-down-circle"></i></span>
                                    <span class="flex-grow-1"><strong>{{ $t('decrease_stock', 'Decrease stock') }}</strong><small>Remove units from this product</small></span>
                                </label>
                            </div>
                            <div class="adj-error">@error('type'){{ $message }}@enderror</div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="adj-field">
                                    <label for="quantity">{{ $t('quantity', 'Quantity') }} <span class="adj-required">*</span></label>
                                    <div class="adj-qty">
                                        <button type="button" class="adj-step" data-step="-1" aria-label="Decrease quantity"><i class="bi bi-dash"></i></button>
                                        <input type="number" class="form-control" id="quantity" name="quantity" min="1" max="1000000" step="1"
                                               value="{{ old('quantity', 1) }}" required>
                                        <button type="button" class="adj-step" data-step="1" aria-label="Increase quantity"><i class="bi bi-plus"></i></button>
                                    </div>
                                    <div class="adj-hint">{{ $t('quantity_hint', 'Whole units only, up to 1,000,000.') }}</div>
                                    <div class="adj-error">@error('quantity'){{ $message }}@enderror</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="adj-field">
                                    <label>{{ $t('quantity_after', 'After') }}</label>
                                    <div class="adj-after"><span>New stock level</span><strong id="afterInline">&mdash;</strong></div>
                                </div>
                            </div>
                        </div>

                        <div class="adj-field">
                            <label for="reason">{{ $t('reason', 'Reason') }} <span class="adj-required">*</span></label>
                            <textarea class="form-control" id="reason" name="reason" maxlength="1000" required>{{ old('reason') }}</textarea>
                            <div class="adj-reasons">
                                <button type="button" class="adj-reason" data-reason="{{ $t('stock_count', 'Stock count correction') }}">{{ $t('stock_count', 'Stock count correction') }}</button>
                                <button type="button" class="adj-reason" data-reason="{{ $t('damaged', 'Damaged goods') }}">{{ $t('damaged', 'Damaged goods') }}</button>
                                <button type="button" class="adj-reason" data-reason="{{ $t('returned', 'Customer return') }}">{{ $t('returned', 'Customer return') }}</button>
                                <button type="button" class="adj-reason" data-reason="{{ $t('opening_stock', 'Opening stock') }}">{{ $t('opening_stock', 'Opening stock') }}</button>
                            </div>
                            <div class="adj-error">@error('reason'){{ $message }}@enderror</div>
                        </div>

                        <div class="adj-form-actions">
                            <span><i class="bi bi-asterisk"></i>{{ $t('required_fields', 'Required fields') }}</span>
                            <div>
                                <a href="{{ route('products.index') }}" class="btn btn-outline-custom">{{ $t('cancel', 'Cancel') }}</a>
                                <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-1"></i>{{ $t('save', 'Save') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </section>
        </div>

        <div class="col-xl-4">
            <section class="adj-panel adj-summary no-print">
                <div class="adj-panel-head">
                    <span class="adj-panel-icon"><i class="bi bi-clipboard-check"></i></span>
                    <div><h2>{{ $t('adjustment_summary', 'Adjustment summary') }}</h2><p>Review before saving</p></div>
                </div>
                <div class="adj-panel-body" aria-live="polite">
                    <div class="adj-summary-product" id="summaryProduct"></div>
                    <dl class="adj-meta">
                        <div><dt>{{ $t('quantity_before', 'Before') }}</dt><dd id="summaryBefore">&mdash;</dd></div>
                        <div><dt>{{ $t('quantity_change', 'Change') }}</dt><dd id="summaryChange">&mdash;</dd></div>
                        <div><dt>{{ $t('quantity_after', 'After') }}</dt><dd id="summaryAfter">&mdash;</dd></div>
                    </dl>
                    <div class="adj-flow">
                        <div><span>{{ $t('quantity_before', 'Before') }}</span><strong id="flowBefore">&mdash;</strong></div>
                        <i class="bi bi-arrow-right"></i>
                        <div><span>{{ $t('quantity_after', 'After') }}</span><strong id="flowAfter">&mdash;</strong></div>
                    </div>
                    <div class="adj-warning" id="stockWarning" hidden></div>
                    <div class="adj-note-box"><i class="bi bi-info-circle"></i>{{ $t('adjustment_note', 'The server re-checks stock when you save, so simultaneous changes stay accurate.') }}</div>
                </div>
            </section>
        </div>
    </div>

    <section class="adj-panel mt-3">
        <div class="adj-panel-head no-print">
            <span class="adj-panel-icon"><i class="bi bi-clock-history"></i></span>
            <div class="flex-grow-1"><h2>{{ $t('adjustment_history', 'Adjustment history') }}</h2><p>Most recent stock changes first</p></div>
        </div>
        <div class="adj-panel-body">
            <div class="adj-table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            @foreach(['date', 'product', 'quantity_before', 'quantity_change', 'quantity_after', 'reason'] as $label)
                                <th>{{ $t($label, ucfirst(str_replace('_', ' ', $label))) }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($adjustments as $adjustment)
                            <tr>
                                <td class="text-nowrap">{{ \Illuminate\Support\Carbon::parse($adjustment->created_at)->format('Y-m-d H:i') }}</td>
                                <td class="adj-table-name"><strong>{{ $adjustment->product_name }}</strong><small>{{ $adjustment->product_code }}</small></td>
                                <td class="text-nowrap">{{ $adjustment->quantity_before }}</td>
                                <td><span class="adj-badge {{ $adjustment->quantity_change > 0 ? 'is-up' : 'is-down' }}"><i class="bi bi-arrow-{{ $adjustment->quantity_change > 0 ? 'up' : 'down' }}"></i>{{ $adjustment->quantity_change > 0 ? '+' : '' }}{{ $adjustment->quantity_change }}</span></td>
                                <td class="text-nowrap">{{ $adjustment->quantity_after }}</td>
                                <td>{{ $adjustment->reason }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">{{ $t('no_data_available', 'No data available') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="adj-pagination">{{ $adjustments->links() }}</div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    const products = @json($products);
    const csrfToken = '{{ csrf_token() }}';

    const productInput = document.getElementById('productSearch');
    const productDropdown = document.getElementById('productDropdown');
    const productIdInput = document.getElementById('productId');
    const selectedProductBox = document.getElementById('selectedProduct');
    const summaryProduct = document.getElementById('summaryProduct');
    const quantityInput = document.getElementById('quantity');
    const warningBox = document.getElementById('stockWarning');

    let selectedProduct = products.find(p => p.id === Number(productIdInput.value)) || null;
    let currentType = document.querySelector('input[name="type"]:checked')?.value || 'increase';

    const esc = v => String(v ?? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[c]));

    function renderProductResults(term = '') {
        term = term.trim().toLowerCase();
        const results = products.filter(p => {
            if (!term) return true;
            return String(p.code || '').toLowerCase().includes(term) ||
                   String(p.name || '').toLowerCase().includes(term);
        });

        if (!results.length) {
            productDropdown.innerHTML = `<div class="p-3 text-center text-muted small">No products found</div>`;
            productDropdown.style.display = 'block';
            return;
        }

        productDropdown.innerHTML = results.map(p => `
            <div class="adj-result${selectedProduct && selectedProduct.id === p.id ? ' is-selected' : ''}" data-id="${p.id}" role="button">
                <img src="${esc(p.image_url)}" alt="" loading="lazy">
                <div class="txt"><strong>${esc(p.name)}</strong><small>${esc(p.code)}</small></div>
                <span class="adj-stock">${esc(p.stock_quantity)} in stock</span>
                <i class="bi ${selectedProduct && selectedProduct.id === p.id ? 'bi-check-circle-fill' : 'bi-plus-circle'}"></i>
            </div>`).join('');
        productDropdown.style.display = 'block';

        productDropdown.querySelectorAll('[data-id]').forEach(item => {
            item.addEventListener('click', () => selectProduct(Number(item.dataset.id)));
        });
    }

    function selectProduct(id) {
        selectedProduct = products.find(p => p.id === id) || null;
        productIdInput.value = selectedProduct ? selectedProduct.id : '';
        productInput.value = selectedProduct ? `${selectedProduct.name} (${selectedProduct.code})` : '';
        productDropdown.style.display = 'none';
        document.getElementById('productError').textContent = '';
        renderSelectedProduct();
        updateSummary();
    }

    function renderSelectedProduct() {
        if (!selectedProduct) {
            selectedProductBox.innerHTML = `<div class="adj-empty"><i class="bi bi-box-seam"></i>Choose a product to start an adjustment</div>`;
            summaryProduct.innerHTML = `<i class="bi bi-box-seam fs-3 text-muted"></i><div><strong>No product selected</strong><small>Pick one from the search box</small></div>`;
            return;
        }

        selectedProductBox.innerHTML = `
            <div class="adj-selected-card">
                <img src="${esc(selectedProduct.image_url)}" alt="" loading="lazy">
                <div class="txt"><strong>${esc(selectedProduct.name)}</strong><small>${esc(selectedProduct.code)} &middot; ${esc(selectedProduct.stock_quantity)} in stock</small></div>
                <button type="button" class="adj-remove" id="clearProduct" aria-label="Clear product"><i class="bi bi-x"></i></button>
            </div>`;
        summaryProduct.innerHTML = `
            <img src="${esc(selectedProduct.image_url)}" alt="" loading="lazy">
            <div><strong>${esc(selectedProduct.name)}</strong><small>${esc(selectedProduct.code)}</small></div>`;
    }

    function updateSummary() {
        const qty = Math.max(0, parseInt(quantityInput.value, 10) || 0);
        const before = selectedProduct ? Number(selectedProduct.stock_quantity) : null;
        const delta = currentType === 'increase' ? qty : -qty;
        const after = before === null ? null : before + delta;

        const beforeText = before === null ? '—' : String(before);
        const changeText = before === null ? '—' : (delta > 0 ? '+' : '') + delta;
        const afterText = after === null ? '—' : String(after);

        document.getElementById('summaryBefore').textContent = beforeText;
        const changeEl = document.getElementById('summaryChange');
        changeEl.textContent = changeText;
        changeEl.className = before === null ? '' : (delta > 0 ? 'adj-delta-up' : 'adj-delta-down');
        document.getElementById('summaryAfter').textContent = afterText;
        document.getElementById('afterInline').textContent = afterText;
        document.getElementById('flowBefore').textContent = beforeText;
        document.getElementById('flowAfter').textContent = afterText;

        quantityInput.max = currentType === 'decrease' && before !== null ? Math.max(before, 1) : 1000000;

        let message = '';
        if (after !== null && after < 0) message = 'Decrease cannot make stock negative.';
        else if (after !== null && after > 2147483647) message = 'Increase exceeds the maximum stock value.';
        warningBox.textContent = message;
        warningBox.hidden = !message;
    }

    productInput.addEventListener('focus', () => renderProductResults(productInput.value));
    productInput.addEventListener('click', () => renderProductResults(productInput.value));
    productInput.addEventListener('input', e => renderProductResults(e.target.value));
    document.getElementById('productSearchIcon').addEventListener('click', () => {
        productInput.focus();
        renderProductResults(productInput.value);
    });

    selectedProductBox.addEventListener('click', e => {
        if (e.target.closest('#clearProduct')) selectProduct(null);
    });

    document.querySelectorAll('.adj-type').forEach(card => {
        card.addEventListener('click', () => {
            currentType = card.dataset.type;
            document.querySelectorAll('.adj-type').forEach(c => c.classList.toggle('is-active', c === card));
            updateSummary();
        });
    });

    document.querySelectorAll('.adj-step').forEach(btn => {
        btn.addEventListener('click', () => {
            const step = Number(btn.dataset.step);
            const next = (parseInt(quantityInput.value, 10) || 0) + step;
            quantityInput.value = Math.min(1000000, Math.max(1, next));
            updateSummary();
        });
    });

    quantityInput.addEventListener('input', updateSummary);

    document.querySelectorAll('.adj-reason').forEach(chip => {
        chip.addEventListener('click', () => {
            const reason = document.getElementById('reason');
            reason.value = chip.dataset.reason;
            reason.focus();
        });
    });

    document.addEventListener('click', e => {
        if (!e.target.closest('#productSearch') &&
            !e.target.closest('#productSearchIcon') &&
            !e.target.closest('#productDropdown')) {
            productDropdown.style.display = 'none';
        }
    });

    renderSelectedProduct();
    updateSummary();
</script>
@endpush
