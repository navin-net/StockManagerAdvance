@extends('admin.layouts.master')
@section('title', __('messages.barcode-generator'))
@section('content')
<style>
    /* Label studio — built on the same tokens/panels as the rest of the app.
       All visual chrome is screen-only; print keeps the original label boxes. */
    .bc { --muted: var(--text-muted); --line: var(--border-color); --accent: var(--brand); --accent-soft: var(--brand-soft); --accent-text: var(--brand-text); --paper: var(--card-bg); --wash: var(--bg-color) }

    .bc-head { display:flex; flex-wrap:wrap; align-items:flex-end; justify-content:space-between; gap:1rem; margin-bottom:1.25rem }
    .bc-eyebrow { color:var(--muted); font-size:.72rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase }
    .bc-head h1 { font-size:1.55rem; font-weight:800; letter-spacing:-.03em; margin:.25rem 0 .4rem }
    .bc-head .breadcrumb { margin:0; font-size:.82rem }
    .bc-chip { display:inline-flex; align-items:center; gap:.5rem; padding:.4rem .8rem; border:1px solid var(--line); border-radius:999px; background:var(--paper); color:var(--muted); font-size:.82rem }
    .bc-chip b { color:var(--accent-text); font-weight:650 }

    .bc-panel { overflow:visible; background:var(--paper); border:1px solid var(--line); border-radius:14px }
    .bc-panel:hover { transform:none; box-shadow:0 1px 2px rgba(16,24,40,.05) }
    .bc-panel-head { display:flex; align-items:center; gap:.75rem; padding:1rem 1.15rem; border-bottom:1px solid var(--line) }
    .bc-panel-head > div { min-width:0 }
    .bc-panel-head h2 { margin:0; font-size:.96rem; font-weight:750 }
    .bc-panel-head p { margin:.15rem 0 0; color:var(--muted); font-size:.77rem }
    .bc-panel-icon { width:36px; height:36px; flex:none; display:grid; place-items:center; border-radius:10px; background:var(--accent-soft); color:var(--accent-text); font-size:1rem }
    .bc-panel-body { padding:1.15rem }

    .bc-search { position:relative }
    .bc-search-icon { position:absolute; left:0; top:0; width:2.5rem; height:44px; display:grid; place-items:center; padding:0; border:0; background:transparent; color:var(--muted); z-index:2 }
    .bc-search-icon:hover { color:var(--accent-text) }
    .bc-search .form-control { height:44px; padding-left:2.75rem; border-radius:10px }
    .bc-results { max-height:320px; overflow-y:auto; margin-top:.35rem; background:var(--paper); border:1px solid var(--line); border-radius:12px; box-shadow:0 12px 32px rgba(16,24,40,.14) }
    .bc-result { display:flex; align-items:center; gap:.7rem; padding:.6rem .8rem; cursor:pointer; border-bottom:1px solid var(--line) }
    .bc-result:last-child { border-bottom:0 }
    .bc-result:hover { background:var(--wash) }
    .bc-result.is-selected { background:var(--accent-soft) }
    .bc-result img { width:38px; height:38px; flex:none; object-fit:cover; border-radius:8px; border:1px solid var(--line); background:var(--wash) }
    .bc-result .txt { min-width:0; flex:1 }
    .bc-result .txt strong { display:block; font-size:.82rem; overflow:hidden; text-overflow:ellipsis; white-space:nowrap }
    .bc-result .txt small { color:var(--muted); font-size:.74rem }
    .bc-result > i { color:var(--accent-text) }

    .bc-styles { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:.6rem }
    .bc-style { padding:.6rem; border:1px solid var(--line); border-radius:12px; background:var(--wash); text-align:center; cursor:pointer; transition:border-color .15s,background .15s,transform .15s }
    .bc-style:hover { border-color:var(--accent); transform:translateY(-1px) }
    .bc-style.is-active { border-color:var(--accent); background:var(--accent-soft); box-shadow:0 0 0 2px var(--accent-soft) }
    .bc-style:focus-visible { outline:2px solid var(--accent); outline-offset:2px }
    .bc-style-name { display:block; margin-top:.45rem; font-size:.75rem; font-weight:700 }
    .bc-mock { height:52px; padding:4px; border-radius:7px; background:#fff; border:1px solid #d7d7d7; display:flex; flex-direction:column; justify-content:center; gap:3px; overflow:hidden }
    .bc-mock i { display:block; height:4px; border-radius:2px; background:#333 }
    .bc-mock i.short { width:45% } .bc-mock i.long { width:85% } .bc-mock i.bar { height:16px; width:100%; background:repeating-linear-gradient(90deg,#222 0 1px,transparent 1px 3px) }
    .bc-mock.s1 { flex-direction:row; align-items:center; gap:5px }
    .bc-mock.s1 > div:first-child { flex:1; display:grid; gap:3px }
    .bc-mock.s1 > div:last-child { width:38%; height:100%; display:grid; align-content:center; gap:3px }

    .bc-count { display:inline-grid; place-items:center; min-width:28px; height:28px; padding:0 .55rem; border-radius:999px; background:var(--accent-soft); color:var(--accent-text); font-size:.82rem; font-weight:750; font-variant-numeric:tabular-nums }
    .bc-actionbar { position:sticky; bottom:.75rem; z-index:20; box-shadow:0 10px 30px rgba(0,0,0,.14) }
    .bc-actionbar .bc-panel-body { padding:.9rem 1rem }
    .bc-actionbar .btn { min-height:42px; border-radius:10px; font-size:.84rem; font-weight:700 }

    .bc-selected { display:grid; grid-template-columns:repeat(auto-fill,minmax(210px,1fr)); gap:.7rem }
    .bc-product { display:flex; align-items:center; gap:.7rem; padding:.65rem; border:1px solid var(--line); border-radius:12px; background:var(--wash) }
    .bc-product img { width:44px; height:44px; flex:none; object-fit:cover; border-radius:9px; border:1px solid var(--line); background:var(--paper) }
    .bc-product .txt { min-width:0; flex:1 }
    .bc-product .txt strong { display:block; font-size:.82rem; overflow:hidden; text-overflow:ellipsis; white-space:nowrap }
    .bc-product .txt small { color:var(--muted); font-size:.74rem }
    .bc-empty { grid-column:1/-1; padding:2.25rem 1rem; text-align:center; color:var(--muted); font-size:.86rem }
    .bc-empty i { display:block; font-size:1.7rem; margin-bottom:.5rem; color:var(--accent-text) }

    .bc-badge { padding:.25rem .6rem; border-radius:999px; background:var(--accent-soft); color:var(--accent-text); font-size:.74rem; font-weight:700; white-space:nowrap }
    .bc-canvas { min-height:250px; padding:1rem; border-radius:12px; background-color:var(--wash); background-image:radial-gradient(var(--line) 1px,transparent 1px); background-size:16px 16px }
    #labelsContainer:empty::before { content:attr(data-empty); display:block; padding:2.5rem 1rem; text-align:center; color:var(--muted); font-size:.86rem }
    @media screen { #labelsContainer svg { max-width:100%; height:auto } }

    @media (max-width:991.98px) {
        .bc { padding-bottom:6.5rem }
        .bc-actionbar { position:fixed; left:0; right:0; bottom:0; margin:0; border-width:1px 0 0; border-radius:0 }
        .bc-actionbar .bc-panel-body { display:flex; flex-wrap:wrap; align-items:center; gap:.75rem; padding:.6rem .75rem calc(.6rem + env(safe-area-inset-bottom,0px)) }
        .bc-actionbar__count { flex:1 1 auto; display:flex; align-items:center; gap:.5rem; margin:0 }
        .bc-actionbar__btns { flex:1 1 260px; display:flex !important; gap:.5rem }
        .bc-actionbar__btns .btn { flex:1 1 0; min-width:0; padding:.5rem }
    }
    @media (max-width:575.98px) {
        .bc-head h1 { font-size:1.3rem }
        .bc-panel-head { padding:.85rem 1rem }
        .bc-panel-body { padding:1rem }
        .bc-selected { grid-template-columns:1fr }
        #labelsContainer > [class*="col-"] { flex:0 0 100%; max-width:100% }
    }
    @media (prefers-reduced-motion:reduce) { .bc-style { transition:none } }

    /* Printing: strip all chrome, keep only the generated labels. */
    @media print {
        .bc .bc-panel { border:0; background:none; box-shadow:none; margin:0 }
        .bc .bc-panel-head, .bc .bc-panel-body { padding:0 }
        .bc .bc-canvas { background:none; padding:0; min-height:0 }
        #labelsContainer:empty::before { content:none }
    }
</style>

<div class="container-fluid p-0 bc">
    <header class="bc-head no-print">
        <div>
            <div class="bc-eyebrow">Products / Tools</div>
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
    </header>

    <div id="alertsContainer" class="no-print" aria-live="polite"></div>
    <input type="hidden" id="siteName" value="{{ $siteName }}">

    <div class="row g-3">
        {{-- left: build --}}
        <div class="col-xl-4 no-print">
            <section class="bc-panel">
                <div class="bc-panel-head">
                    <span class="bc-panel-icon"><i class="bi bi-search"></i></span>
                    <div class="flex-grow-1"><h2>Search products</h2><p>Add products by name or code</p></div>
                </div>
                <div class="bc-panel-body">
                    <div class="bc-search">
                        <button type="button" class="bc-search-icon" id="searchIconBtn" aria-label="Show products"><i class="bi bi-search"></i></button>
                        <input type="text" class="form-control" id="searchInput" placeholder="Click to browse products, or type to filter..." autocomplete="off" aria-label="Search products">
                        <div id="searchDropdown" class="bc-results w-100" style="display:none"></div>
                    </div>
                </div>
            </section>

            <section class="bc-panel mt-3">
                <div class="bc-panel-head">
                    <span class="bc-panel-icon"><i class="bi bi-palette"></i></span>
                    <div class="flex-grow-1"><h2>Label style</h2><p>Choose how each label is arranged</p></div>
                </div>
                <div class="bc-panel-body">
                    <div class="bc-styles">
                        <div class="bc-style is-active" data-style="1" role="button" tabindex="0">
                            <div class="bc-mock s1"><div><i class="long"></i><i class="short"></i></div><div><i class="bar"></i></div></div>
                            <span class="bc-style-name">Style 1</span>
                        </div>
                        <div class="bc-style" data-style="2" role="button" tabindex="0">
                            <div class="bc-mock"><i class="long"></i><i class="bar"></i><i class="short"></i></div>
                            <span class="bc-style-name">Style 2</span>
                        </div>
                        <div class="bc-style" data-style="3" role="button" tabindex="0">
                            <div class="bc-mock"><i class="short"></i><i class="bar"></i><i class="long"></i></div>
                            <span class="bc-style-name">Style 3</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bc-panel bc-actionbar mt-3">
                <div class="bc-panel-body">
                    <div class="d-flex justify-content-between align-items-center mb-3 bc-actionbar__count">
                        <span class="fw-semibold">Selected products</span>
                        <span class="bc-count" id="selectedCount">0</span>
                    </div>
                    <div class="d-grid gap-2 bc-actionbar__btns">
                        <button class="btn btn-primary" id="generateLabelsBtn"><i class="bi bi-arrow-repeat me-1"></i>Generate labels</button>
                        <button class="btn btn-outline-custom" id="printBtn"><i class="bi bi-printer me-1"></i>Print selected</button>
                        <button class="btn btn-light btn-sm" id="clearBtn"><i class="bi bi-x-circle me-1"></i>Clear selection</button>
                    </div>
                </div>
            </section>
        </div>

        {{-- right: selection + preview --}}
        <div class="col-xl-8">
            <section class="bc-panel no-print">
                <div class="bc-panel-head">
                    <span class="bc-panel-icon"><i class="bi bi-check2-square"></i></span>
                    <div class="flex-grow-1"><h2>Selected products</h2><p>Products queued for label printing</p></div>
                    <span class="bc-count" id="selectedBadge">0</span>
                </div>
                <div class="bc-panel-body">
                    <div id="selectedProductList" class="bc-selected"></div>
                </div>
            </section>

            <section class="bc-panel print-area mt-3" id="previewArea">
                <div class="bc-panel-head no-print">
                    <span class="bc-panel-icon"><i class="bi bi-eye"></i></span>
                    <div class="flex-grow-1"><h2>Label preview</h2><p>Generated labels appear below</p></div>
                    <span class="bc-badge" id="styleBadge">Style 1</span>
                </div>
                <div class="bc-panel-body" id="previewBody">
                    <div class="bc-canvas">
                        <div id="labelsContainer" class="row print-only g-3" data-empty="Choose products, then tap Generate labels to preview them here."></div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const products = @json($products);
    let selectedProducts = [];
    let currentStyle = '1';

    const msgSelectProduct = @json(__('messages.please_select_product_you_want_print'));
    const msgSelectProductFrist = @json(__('messages.select_product_frist'));
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isCompact = () => window.matchMedia('(max-width: 991.98px)').matches;

    const esc = v => String(v ?? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[c]));

    const money = v => '$' + parseFloat(v || 0).toFixed(2);

    function scrollToEl(el) {
        el.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
    }

    function showError(message) {
        $('#alertsContainer').html(`
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                ${esc(message)}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>`);
        if (isCompact()) scrollToEl(document.getElementById('alertsContainer'));
    }

    /* ===== STYLE TILES ===== */
    function chooseStyle(option) {
        document.querySelectorAll('.bc-style').forEach(o => o.classList.remove('is-active'));
        option.classList.add('is-active');
        currentStyle = option.dataset.style;
        document.getElementById('styleBadge').textContent = 'Style ' + currentStyle;
    }

    document.querySelectorAll('.bc-style').forEach(option => {
        option.addEventListener('click', () => chooseStyle(option));
        option.addEventListener('keydown', e => {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); chooseStyle(option); }
        });
    });

    /* ===== PRODUCT SEARCH ===== */
    const searchInput = document.getElementById('searchInput');
    const searchDropdown = document.getElementById('searchDropdown');

    function renderSearchResults(term = '') {
        term = term.trim().toLowerCase();

        const results = products.filter(p => {
            if (!term) return true;
            return String(p.code || '').toLowerCase().includes(term) ||
                   String(p.name || '').toLowerCase().includes(term);
        });

        if (!results.length) {
            searchDropdown.innerHTML = `<div class="p-3 text-center text-muted small">No products found</div>`;
            searchDropdown.style.display = 'block';
            return;
        }

        searchDropdown.innerHTML = results.map(p => `
            <div class="bc-result${selectedProducts.includes(p.id) ? ' is-selected' : ''}" data-id="${p.id}" role="button">
                <img src="${esc(p.image_url)}" alt="" loading="lazy">
                <div class="txt"><strong>${esc(p.name)}</strong><small>${esc(p.code)} · ${money(p.selling_price)}</small></div>
                <i class="bi ${selectedProducts.includes(p.id) ? 'bi-check-circle-fill' : 'bi-plus-circle'}"></i>
            </div>`).join('');
        searchDropdown.style.display = 'block';

        searchDropdown.querySelectorAll('[data-id]').forEach(item => {
            item.addEventListener('click', function () {
                const id = parseInt(this.dataset.id, 10);
                if (!selectedProducts.includes(id)) selectedProducts.push(id);
                renderSelected();
                searchInput.value = '';
                searchDropdown.style.display = 'none';
            });
        });
    }

    searchInput.addEventListener('focus', () => renderSearchResults(searchInput.value));
    searchInput.addEventListener('click', () => renderSearchResults(searchInput.value));
    searchInput.addEventListener('input', e => renderSearchResults(e.target.value));

    document.getElementById('searchIconBtn').addEventListener('click', () => {
        searchInput.focus();
        renderSearchResults(searchInput.value);
    });

    document.addEventListener('click', e => {
        if (!e.target.closest('#searchInput') &&
            !e.target.closest('#searchIconBtn') &&
            !e.target.closest('#searchDropdown')) {
            searchDropdown.style.display = 'none';
        }
    });

    /* ===== SELECTED PRODUCTS ===== */
    function renderSelected() {
        const selected = products.filter(p => selectedProducts.includes(p.id));
        const count = selected.length;

        document.getElementById('selectedCount').textContent = count;
        document.getElementById('selectedBadge').textContent = count;

        const container = document.getElementById('selectedProductList');
        if (!count) {
            container.innerHTML = `<div class="bc-empty"><i class="bi bi-inbox"></i>No products selected yet</div>`;
            return;
        }

        container.innerHTML = selected.map(p => `
            <div class="bc-product">
                <img src="${esc(p.image_url)}" alt="" loading="lazy">
                <div class="txt"><strong>${esc(p.name)}</strong><small>${esc(p.code)} · ${money(p.selling_price)}</small></div>
                <button type="button" class="btn btn-sm btn-outline-danger flex-shrink-0 remove-product" data-id="${p.id}" aria-label="Remove ${esc(p.name)}"><i class="bi bi-x"></i></button>
            </div>`).join('');
    }

    document.getElementById('selectedProductList').addEventListener('click', e => {
        const btn = e.target.closest('.remove-product');
        if (!btn) return;
        const id = parseInt(btn.dataset.id, 10);
        selectedProducts = selectedProducts.filter(pid => pid !== id);
        renderSelected();
    });

    document.getElementById('clearBtn').addEventListener('click', () => {
        selectedProducts = [];
        renderSelected();
        document.getElementById('labelsContainer').innerHTML = '';
    });

    renderSelected();

    /* ===== GENERATE LABELS ===== */
    document.getElementById('generateLabelsBtn').addEventListener('click', () => {
        if (!selectedProducts.length) { showError(msgSelectProductFrist); return; }

        $('#alertsContainer').empty();
        const container = document.getElementById('labelsContainer');
        container.innerHTML = '';

        const selected = products.filter(p => selectedProducts.includes(p.id));
        const siteName = document.getElementById('siteName').value || 'My Store';

        selected.forEach(p => {
            const barcodeId = `barcode-${p.id}-${Date.now()}-${Math.random().toString(36).slice(2, 7)}`;
            let colClass = 'col-6 mb-3';
            let innerHtml = '';

            if (currentStyle === '1') {
                colClass = 'col-12 mb-3';
                innerHtml = `
                    <div class="label-box label-box-s1">
                        <div class="s1-left">
                            <div class="s1-name">${esc(p.name)}</div>
                            <div class="s1-price">${money(p.selling_price)}</div>
                            <div class="s1-store">${esc(siteName)}</div>
                        </div>
                        <div class="s1-right">
                            <svg id="${barcodeId}"></svg>
                            <div class="s1-code">${esc(p.code || '')}</div>
                        </div>
                    </div>`;
            }

            if (currentStyle === '2') {
                colClass = 'col-6 mb-3';
                innerHtml = `
                    <div class="label-box label-box-s2">
                        <div class="s2-top"><span class="s2-name">${esc(p.name)}</span><span class="s2-price">${money(p.selling_price)}</span></div>
                        <div class="s2-barcode"><svg id="${barcodeId}"></svg></div>
                        <div class="s2-bottom"><span class="s2-store">${esc(siteName)}</span><span class="s2-code">${esc(p.code || '')}</span></div>
                    </div>`;
            }

            if (currentStyle === '3') {
                colClass = 'col-4 mb-3';
                innerHtml = `
                    <div class="label-box label-box-s3">
                        <div class="s3-header">${esc(siteName)}</div>
                        <div class="s3-barcode"><svg id="${barcodeId}"></svg></div>
                        <div class="s3-name">${esc(p.name)}</div>
                        <div class="s3-price">${money(p.selling_price)}</div>
                    </div>`;
            }

            const colDiv = document.createElement('div');
            colDiv.className = colClass;
            colDiv.innerHTML = innerHtml;
            container.appendChild(colDiv);

            if (p.code) {
                JsBarcode(`#${barcodeId}`, p.code, {
                    format: 'CODE128',
                    width: currentStyle === '3' ? 1.4 : 2,
                    height: currentStyle === '3' ? 35 : 50,
                    displayValue: currentStyle !== '1',
                    fontSize: 11,
                    margin: 4
                });
            }
        });

        if (isCompact()) scrollToEl(document.getElementById('previewArea'));
    });

    /* ===== PRINT ===== */
    document.getElementById('printBtn').addEventListener('click', () => {
        if (!selectedProducts.length) { showError(msgSelectProduct); return; }
        window.print();
    });
</script>
@endpush
