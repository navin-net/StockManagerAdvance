@extends('admin.layouts.master')
@section('title', __('messages.add_purchase'))

@section('content')
<style>
    .purchase-page{--p-line:var(--border-color);--p-muted:var(--text-muted)}
    .purchase-head{display:flex;justify-content:space-between;align-items:flex-end;gap:1rem;margin-bottom:1.35rem}
    .purchase-head h1{font-size:1.55rem;font-weight:800;letter-spacing:-.03em;margin:.25rem 0 .4rem}
    .purchase-eyebrow{color:var(--p-muted);font-size:.72rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase}
    .purchase-ip{color:var(--p-muted);font-size:.8rem;text-align:right}.purchase-ip b{display:block;color:var(--text-color);font-size:.9rem}
    .purchase-grid{display:grid;grid-template-columns:minmax(0,1fr) 350px;gap:1rem;align-items:start}
    .purchase-card{overflow:visible;background:var(--card-bg);border:1px solid var(--p-line);border-radius:14px}
    .purchase-card-head{display:flex;align-items:center;justify-content:space-between;gap:1rem;padding:1rem 1.15rem;border-bottom:1px solid var(--p-line)}
    .purchase-card-head h2{margin:0;font-size:.98rem;font-weight:750}
    .purchase-card-body{padding:1.15rem}
    .purchase-fields{display:grid;grid-template-columns:1fr;gap:.9rem}
    .purchase-field label,.search-wrap label{font-size:.8rem;font-weight:650;margin-bottom:.4rem}
    .purchase-field .form-control,.purchase-field .form-select{min-height:42px;border-radius:9px}
    .purchase-field textarea.form-control{min-height:90px}
    .purchase-payment{display:flex;align-items:center;gap:.6rem;min-height:42px;padding:.6rem .7rem;border-radius:9px;background:rgba(245,158,11,.1);color:var(--p-muted);font-size:.8rem}
    .purchase-payment i{color:#f59e0b}
    .search-wrap{position:relative;padding:1rem 1.15rem}
    .purchase-search{width:100%;height:46px;padding:0 1rem 0 2.6rem;border:1px solid var(--p-line);border-radius:11px;background:var(--bg-color);color:var(--text-color)}
    .search-icon{position:absolute;left:2rem;top:calc(50% + 11px);color:var(--p-muted);pointer-events:none}
    .purchase-search:focus{outline:0;border-color:var(--brand);box-shadow:0 0 0 .2rem rgba(var(--brand-rgb),.16)}
    .purchase-page .suggestions{display:none;position:absolute;left:1.15rem;right:1.15rem;top:calc(100% - .35rem);z-index:1050;max-height:300px;overflow:auto;padding:.35rem;border:1px solid var(--p-line);border-radius:11px;background:var(--card-bg);box-shadow:0 12px 30px rgba(0,0,0,.2)}
    .purchase-page .suggestion-item{padding:.65rem .7rem!important;border:0!important;border-radius:8px;color:var(--text-color)!important}
    .purchase-page .suggestion-item:hover{background:var(--brand-soft)}
    .purchase-table{width:100%;border-collapse:collapse;margin:0}
    .purchase-table th{padding:.7rem .85rem;border-bottom:1px solid var(--p-line);color:var(--p-muted);font-size:.73rem;font-weight:650;white-space:nowrap}
    .purchase-table td{padding:.75rem .85rem;border-bottom:1px solid var(--p-line);vertical-align:middle}
    .purchase-table tbody tr:last-child td{border-bottom:0}.purchase-table .form-control{min-width:85px;border-radius:8px}
    .purchase-item-name{font-weight:650}.purchase-empty{padding:2.5rem 1rem;color:var(--p-muted);text-align:center}
    .purchase-empty i{display:block;font-size:1.8rem;opacity:.65;margin-bottom:.45rem}.purchase-empty b{display:block;color:var(--text-color);margin-bottom:.25rem}
    .purchase-side{position:sticky;top:calc(var(--header-height) + 1rem)}
    .purchase-total{padding:1rem;border-radius:11px;background:var(--brand-soft)}
    .purchase-total span{display:block;color:var(--brand-text);font-size:.78rem;font-weight:650}
    .purchase-total strong{display:block;margin-top:.1rem;color:var(--text-color);font-size:1.8rem;letter-spacing:-.03em;font-variant-numeric:tabular-nums}
    .purchase-actionbar{position:sticky;bottom:.75rem;z-index:20;display:flex;align-items:center;justify-content:space-between;gap:1rem;margin-top:1rem;padding:.9rem 1rem;border:1px solid var(--p-line);border-radius:14px;background:var(--card-bg);box-shadow:0 10px 30px rgba(0,0,0,.16)}
    .purchase-hint{color:var(--p-muted);font-size:.82rem}.purchase-action-total{margin-left:auto;text-align:right}.purchase-action-total span{display:block;color:var(--p-muted);font-size:.72rem}.purchase-action-total strong{font-size:1.1rem;font-variant-numeric:tabular-nums}
    @media(max-width:991.98px){.purchase-grid{grid-template-columns:1fr}.purchase-side{position:static}}
    @media(max-width:575.98px){.purchase-head{align-items:flex-start;flex-direction:column}.purchase-ip{display:none}.purchase-actionbar{position:static;flex-wrap:wrap}.purchase-hint{flex-basis:100%}.purchase-action-total{margin-left:0;text-align:left;flex:1}}
</style>
<div class="container-fluid py-4 purchase-page">
    <header class="purchase-head"><div><div class="purchase-eyebrow">Inventory · Receiving</div><h1>{{ $pageTitle }}</h1><nav aria-label="breadcrumb"><ol class="breadcrumb mb-0">
        @foreach ($breadcrumbs as $breadcrumb)
            @if (!$breadcrumb['active'])<li class="breadcrumb-item"><a href="{{ $breadcrumb['url'] }}" class="text-decoration-none">{{ $breadcrumb['label'] }}</a></li>
            @else<li class="breadcrumb-item active text-muted" aria-current="page">{{ $breadcrumb['label'] }}</li>@endif
        @endforeach
    </ol></nav></div></header>

    <form id="purchaseForm" action="{{ route('purchases.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="purchase-grid">
            <section class="purchase-card">
                <div class="purchase-card-head"><h2>{{ __('messages.product') }} &amp; {{ __('messages.quantity') }}</h2><span class="text-muted small"><b id="purchaseItemCount">0</b> items</span></div>
                <div class="search-wrap"><label for="purchaseProductSearch">Find products</label><i class="bi bi-search search-icon"></i><input id="purchaseProductSearch" type="text" class="purchase-search product-search" placeholder="{{ __('messages.search_product') }}" autocomplete="off"><div class="suggestions"></div></div>
                <div class="table-responsive"><table class="purchase-table"><thead><tr><th>{{ __('messages.product') }}</th><th>{{ __('messages.quantity') }}</th><th>{{ __('messages.cost_price') }}</th><th>{{ __('messages.action') }}</th></tr></thead><tbody id="itemsBody"></tbody></table></div>
                <div id="emptyPurchaseCart" class="purchase-empty"><i class="bi bi-basket3"></i><b>No products added yet</b><span>Search above to add products to this purchase.</span></div>
            </section>
            <aside class="purchase-side">
                <section class="purchase-card mb-3"><div class="purchase-card-head"><h2>Purchase details</h2><i class="bi bi-receipt text-primary"></i></div><div class="purchase-card-body"><div class="purchase-fields">
                    <div class="purchase-field"><label for="supplier_id">{{ __('messages.supplier') }} <span class="text-danger">*</span></label><select id="supplier_id" name="supplier_id" class="form-select" required><option value="">{{ __('messages.select_supplier') }}</option>@foreach($suppliers as $supplier)<option value="{{ $supplier->id }}">{{ $supplier->name }}</option>@endforeach</select></div>
                    <div class="purchase-field"><label for="purchaseStatus">{{ __('messages.status') }}</label><select id="purchaseStatus" name="status" class="form-select"><option value="pending">{{ __('messages.pending') }}</option><option value="completed">{{ __('messages.completed') }}</option><option value="cancelled">{{ __('messages.cancelled') }}</option></select></div>
                    <div class="purchase-field"><label for="date">{{ __('messages.date') }}</label><input type="datetime-local" name="date" id="date" class="form-control"></div>
                    <div class="purchase-field"><label>{{ __('messages.payment_status') }}</label><div class="purchase-payment"><i class="bi bi-info-circle"></i><span>Unpaid. Payments are recorded separately.</span></div></div>
                    <div class="purchase-field"><label for="purchaseNote">{{ __('messages.note') }}</label><textarea id="purchaseNote" name="note" class="form-control" rows="3" placeholder="Optional purchase note"></textarea></div>
                    <div class="purchase-field"><label for="purchaseAttachment">{{ __('messages.attachment') }}</label><input id="purchaseAttachment" type="file" name="attachments" class="form-control"></div>
                </div></div></section>
                <section class="purchase-card"><div class="purchase-card-head"><h2>Purchase total</h2><i class="bi bi-calculator text-primary"></i></div><div class="purchase-card-body"><div class="purchase-total"><span>{{ __('messages.total_amount') }}</span><strong id="purchaseTotalDisplay">0.00</strong></div><input type="hidden" id="total_amount" name="total_amount" value="0.00"></div></section>
            </aside>
        </div>
        <div class="purchase-actionbar"><span class="purchase-hint"><i class="bi bi-info-circle me-1"></i>Review the supplier, items, and quantities before submitting this purchase.</span><div class="purchase-action-total"><span>{{ __('messages.total_amount') }}</span><strong id="actionTotal">0.00</strong></div><a href="{{ route('purchases.index') }}" class="btn btn-outline-custom">{{ __('messages.cancel') }}</a><button type="submit" class="btn btn-primary px-4"><i class="bi bi-check2 me-1"></i>{{ __('messages.submit') }}</button></div>
    </form>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    let itemIndex = 0;
    const products = @json($products);
    const $search = $('.product-search'), $suggestions = $('.suggestions');
    $('#date').val(new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 16));
    const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[char]));
    function renderSuggestions(matches) {
        if (!matches.length) return $suggestions.html(`<div class="p-2 text-muted">{{ __('messages.no_products_found') }}</div>`).show();
        $suggestions.html(matches.map(p => {
            const exists = $('#itemsBody input[name^="items["][name$="[product_id]"]').filter(function(){return $(this).val()==p.id}).length>0;
            return `<div class="suggestion-item d-flex justify-content-between align-items-center" data-id="${escapeHtml(p.id)}" data-name="${escapeHtml(p.name)}" data-price="${escapeHtml(p.cost_price ?? p.selling_price)}" style="cursor:pointer"><div><div class="fw-bold">${escapeHtml(p.name)}</div><small class="text-muted">Code: ${escapeHtml(p.code)} &nbsp;·&nbsp; Stock: ${escapeHtml(p.stock_quantity)}</small></div>${exists?'<span class="badge bg-light text-primary">Added</span>':''}</div>`;
        }).join('')).show();
    }
    $search.on('input keyup focus', function(){const keyword=$(this).val().toLowerCase().trim();renderSuggestions(products.filter(p=>String(p.name||'').toLowerCase().includes(keyword)||String(p.code||'').toLowerCase().includes(keyword)));});
    $(document).on('click','.suggestion-item',function(){addProduct($(this).data('id'),$(this).data('name'),$(this).data('price'));$search.val('');$suggestions.hide();});
    $(document).on('click',function(e){if(!$(e.target).closest('.search-wrap').length)$suggestions.hide();});
    function addProduct(id,name,price,qty=1){
        const existing=$('#itemsBody input[name^="items["][name$="[product_id]"]').filter(function(){return $(this).val()==id}).closest('.item-row');
        if(existing.length){const input=existing.find('.quantity');input.val((parseInt(input.val(),10)||0)+qty);updateTotal();renderSuggestions(products);return;}
        $('#itemsBody').append(`<tr class="item-row"><td><span class="purchase-item-name">${escapeHtml(name)}</span><input type="hidden" name="items[${itemIndex}][product_id]" value="${escapeHtml(id)}"></td><td><input type="number" min="1" name="items[${itemIndex}][quantity]" class="form-control quantity" value="${qty}" aria-label="{{ __('messages.quantity') }}"></td><td><input type="number" min="0" step="0.01" name="items[${itemIndex}][cost_price]" class="form-control cost_price" value="${escapeHtml(price)}" aria-label="{{ __('messages.cost_price') }}"></td><td><button type="button" class="btn btn-sm btn-outline-danger remove-item" aria-label="{{ __('messages.remove') }}"><i class="bi bi-trash3"></i></button></td></tr>`);
        itemIndex++;updateTotal();renderSuggestions(products);
    }
    $(document).on('click','.remove-item',function(){$(this).closest('.item-row').remove();updateTotal();renderSuggestions(products);});
    $(document).on('input','.quantity,.cost_price',updateTotal);
    function updateTotal(){let total=0;const $rows=$('#itemsBody tr');$rows.each(function(){total+=(parseFloat($(this).find('.quantity').val())||0)*(parseFloat($(this).find('.cost_price').val())||0);});const value=total.toFixed(2);$('#total_amount').val(value);$('#purchaseTotalDisplay,#actionTotal').text(value);$('#purchaseItemCount').text($rows.length);$('#emptyPurchaseCart').toggle($rows.length===0);}
    updateTotal();
});
</script>
@endpush
