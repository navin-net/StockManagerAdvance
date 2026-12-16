@extends('admin.layouts.master')
@section('title', __('messages.barcode-generator'))
@section('content')
    <style>
        /* ==========================================================
           Barcode generator - built on layout-v2.css tokens
           (same look as the Add product page)
           All rules below apply on screen only, or are reset for print,
           so the printed labels are not changed.
           ========================================================== */
        .pl-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 14px; margin-bottom: 1rem; }
        .pl-card:hover { transform: none; box-shadow: 0 1px 2px rgba(16, 24, 40, .05); }
        .pl-card-h { display: flex; align-items: center; justify-content: space-between; gap: .75rem; padding: 1rem 1.25rem .9rem; border-bottom: 1px solid var(--border-color); }
        .pl-card-h > div { min-width: 0; }
        .pl-card-h h2 { font-size: 1rem; font-weight: 700; margin: 0; }
        .pl-card-h p { margin: .15rem 0 0; font-size: .8rem; color: var(--text-muted); }
        .pl-card-b { padding: 1.25rem; }

        .pl-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: .75rem 1rem; margin-bottom: 1.25rem; }
        .pl-head > div { min-width: 0; max-width: 100%; }
        .pl-head h1 { font-size: 1.5rem; font-weight: 800; letter-spacing: -.02em; margin: 0 0 .35rem; overflow-wrap: anywhere; }
        .pl-head nav { overflow-x: auto; scrollbar-width: none; }
        .pl-head nav::-webkit-scrollbar { display: none; }
        .pl-head .breadcrumb { font-size: .8rem; flex-wrap: nowrap; }
        .pl-head .breadcrumb-item { white-space: nowrap; }
        .pl-chip { display: inline-flex; align-items: center; flex-wrap: wrap; gap: .25rem .45rem; max-width: 100%; padding: .35rem .75rem; border-radius: 999px; border: 1px solid var(--border-color); background: var(--card-bg); font-size: .78rem; color: var(--text-muted); }
        .pl-chip b { color: var(--text-color); font-weight: 600; overflow-wrap: anywhere; }

        .pl-form .form-control { height: 42px; }
        .pl-count { display: inline-grid; place-items: center; min-width: 28px; height: 28px; padding: 0 .5rem; border-radius: 999px; background: var(--brand-soft); color: var(--brand); font-weight: 700; font-size: .85rem; font-variant-numeric: tabular-nums; }

        /* label style tiles */
        .pl-style { cursor: pointer; background: var(--bg-color); transition: border-color .15s, background .15s; }
        .pl-style:hover { border-color: var(--brand) !important; }
        .pl-style.parent-active { border-color: var(--brand) !important; background: var(--brand-soft); color: var(--brand); }
        .pl-style:focus-visible { outline: 2px solid var(--brand); outline-offset: 2px; }

        /* search results */
        .pl-dropdown { max-height: 300px; overflow-y: auto; margin-top: .25rem; background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 12px; box-shadow: 0 8px 24px rgba(16, 24, 40, .12); }
        .pl-dropdown .suggestion-item { cursor: pointer; padding: .6rem .85rem; }
        .pl-dropdown .suggestion-item:hover { background: var(--hover-bg); }
        .pl-dropdown .suggestion-item:last-child { border-bottom: 0 !important; }

        /* selected products */
        .pl-item { display: flex; align-items: center; justify-content: space-between; gap: .75rem; padding: .6rem .85rem; margin-bottom: .5rem; border: 1px solid var(--border-color); border-radius: 12px; background: var(--bg-color); }
        .pl-item:last-child { margin-bottom: 0; }
        .pl-item__text { min-width: 0; overflow-wrap: anywhere; }
        .pl-item__text small { color: var(--text-muted); }
        .pl-empty { margin: 0; text-align: center; color: var(--text-muted); font-size: .88rem; padding: .5rem 0; }

        /* preview */
        #labelsContainer:empty::before { content: attr(data-empty); flex: 0 0 100%; text-align: center; color: var(--text-muted); font-size: .88rem; padding: 1.5rem 0; }

        @media screen {
            #previewBody { overflow-x: auto; }
            #labelsContainer svg { max-width: 100%; height: auto; }
        }

        /* printing: show only the labels, no card chrome */
        @media print {
            .bc .pl-card { border: 0; background: none; box-shadow: none; margin: 0; }
            .bc .pl-card-b { padding: 0; }
            #labelsContainer:empty::before { content: none; }
        }

        /* tablet and phone: actions pinned to the bottom of the screen */
        @media screen and (max-width: 991.98px) {
            .bc { padding-bottom: 6rem; }

            .bc-actions { position: fixed; left: 0; right: 0; bottom: 0; z-index: 1030; margin: 0; border-radius: 0; border-width: 1px 0 0; box-shadow: 0 -4px 12px rgba(16, 24, 40, .08); }
            .bc-actions .pl-card-b { display: flex; align-items: center; gap: .5rem; padding: .5rem .75rem calc(.5rem + env(safe-area-inset-bottom, 0px)); }
            .bc-actions__count { flex: none; display: flex; align-items: center; gap: .4rem; font-size: .88rem; font-weight: 600; white-space: nowrap; }
            .bc-actions__btns { flex: 1 1 auto; min-width: 0; display: flex !important; gap: .5rem; }
            .bc-actions__btns .btn { flex: 1 1 0; min-width: 0; min-height: 44px; white-space: nowrap; padding-left: .5rem; padding-right: .5rem; }
        }

        @media screen and (max-width: 575.98px) {
            .pl-head h1 { font-size: 1.25rem; }
            .pl-card-h { padding: .85rem 1rem .75rem; }
            .pl-card-b { padding: 1rem; }
            .pl-dropdown { max-height: 45vh; }
            .pl-dropdown .suggestion-item { padding: .8rem .85rem; }
            .bc-selected { max-height: 40vh; overflow-y: auto; }
            .pl-item .btn { min-width: 44px; min-height: 44px; }
            /* one label per row on a phone so each one stays readable */
            #labelsContainer > [class*="col-"] { flex: 0 0 100%; max-width: 100%; }
        }

        @media screen and (max-width: 359.98px) {
            .bc-actions__btns .btn i { display: none; }
        }

        @media (prefers-reduced-motion: reduce) {
            .pl-style { transition: none; }
        }
    </style>

    <div class="container-fluid p-0 bc pl-form">

        {{-- page head --}}
        <div class="pl-head no-print">
            <div>
                <h1>{{ $pageTitle }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        @foreach ($breadcrumbs as $breadcrumb)
                            @if (!$breadcrumb['active'])
                                <li class="breadcrumb-item">
                                    <a href="{{ $breadcrumb['url'] }}" class="text-decoration-none">{{ $breadcrumb['label'] }}</a>
                                </li>
                            @else
                                <li class="breadcrumb-item active text-muted" aria-current="page">{{ $breadcrumb['label'] }}</li>
                            @endif
                        @endforeach
                    </ol>
                </nav>
            </div>
            <span class="pl-chip">
                <i class="bi bi-hdd-network"></i>
                {{ __('messages.ip_address') }}: <b>{{ auth()->user()->ip_address }}</b>
            </span>
        </div>

        <div id="alertsContainer" class="no-print" aria-live="polite"></div>

        <input type="hidden" id="siteName" value="My Store">

        <div class="row g-3">

            {{-- left: find products, pick a style, act --}}
            <div class="col-lg-4 no-print">

                <section class="pl-card">
                    <div class="pl-card-h">
                        <div>
                            <h2><i class="bi bi-search me-2"></i>Search Product</h2>
                            <p>By code or name</p>
                        </div>
                    </div>
                    <div class="pl-card-b">
                        <div class="position-relative">
                            <input type="text" class="form-control" id="searchInput"
                                   placeholder="Search by code or name..." autocomplete="off"
                                   aria-label="Search Product">
                            <div id="searchDropdown" class="pl-dropdown position-absolute w-100"
                                 style="display: none; z-index: 1000; top: 100%;"></div>
                        </div>
                    </div>
                </section>

                <section class="pl-card">
                    <div class="pl-card-h">
                        <h2><i class="bi bi-palette me-2"></i>Label Style</h2>
                    </div>
                    <div class="pl-card-b">
                        <div class="row g-2">
                            <div class="col-4">
                                <div class="border border-2 border-secondary p-2 text-center rounded style-option pl-style parent-active"
                                     data-style="1" role="button" tabindex="0">
                                    <i class="bi bi-card-image fs-3"></i>
                                    <div class="small mt-1">Style 1</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="border border-2 border-secondary p-2 text-center rounded style-option pl-style"
                                     data-style="2" role="button" tabindex="0">
                                    <i class="bi bi-upc fs-3"></i>
                                    <div class="small mt-1">Style 2</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="border border-2 border-secondary p-2 text-center rounded style-option pl-style"
                                     data-style="3" role="button" tabindex="0">
                                    <i class="bi bi-upc fs-3"></i>
                                    <div class="small mt-1">Style 3</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- actions (pinned to the bottom of the screen on phones and tablets) --}}
                <section class="pl-card bc-actions">
                    <div class="pl-card-b">
                        <div class="d-flex justify-content-between align-items-center mb-3 bc-actions__count">
                            <span class="fw-semibold">Selected</span>
                            <span class="pl-count" id="selectedCount">0</span>
                        </div>
                        <div class="d-grid gap-2 bc-actions__btns">
                            <button class="btn btn-primary fw-semibold" id="generateLabelsBtn">
                                <i class="bi bi-arrow-repeat me-2"></i><span>Generate Labels</span>
                            </button>
                            <button class="btn btn-warning fw-semibold" id="printBtn">
                                <i class="bi bi-printer me-2"></i><span>Print Selected</span>
                            </button>
                        </div>
                    </div>
                </section>
            </div>

            {{-- right: selection and preview --}}
            <div class="col-lg-8">

                <section class="pl-card no-print">
                    <div class="pl-card-h">
                        <h2><i class="bi bi-check2-square me-2"></i>Selected Products</h2>
                    </div>
                    <div class="pl-card-b">
                        <div id="selectedProductList" class="bc-selected">
                            <p class="pl-empty">No product selected</p>
                        </div>
                    </div>
                </section>

                <section class="pl-card print-area" id="previewArea">
                    <div class="pl-card-h d-print-none">
                        <h2><i class="bi bi-eye me-2"></i>Label Preview</h2>
                    </div>
                    <div class="pl-card-b" id="previewBody">
                        <div id="labelsContainer" class="row print-only" data-empty="Labels will appear here after you tap Generate Labels."></div>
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

        // Escape text before putting it into HTML, so a product name with < or " cannot break the page
        const esc = v => String(v ?? '').replace(/[&<>"']/g, c => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));

        function scrollToEl(el) {
            el.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
        }

        function showError(message) {
            $('#alertsContainer').html(`
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>`);
            if (isCompact()) scrollToEl(document.getElementById('alertsContainer'));
        }

        /* ===== STYLE SELECTION ===== */
        function chooseStyle(option) {
            document.querySelectorAll('.style-option').forEach(o => {
                o.classList.remove('parent-active');
                o.classList.add('border-secondary');
            });
            option.classList.add('parent-active');
            option.classList.remove('border-secondary');
            currentStyle = option.dataset.style;
        }

        document.querySelectorAll('.style-option').forEach(option => {
            option.addEventListener('click', () => chooseStyle(option));
            option.addEventListener('keydown', e => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    chooseStyle(option);
                }
            });
        });


        /* ===== SEARCH DROPDOWN ===== */
        document.getElementById('searchInput').addEventListener('input', e => {
            const term = e.target.value.trim().toLowerCase();
            const dropdown = document.getElementById('searchDropdown');

            if (!term) { dropdown.style.display = 'none'; return; }

            const results = products.filter(p =>
                p.code.toLowerCase().includes(term) ||
                p.name.toLowerCase().includes(term)
            );

            if (!results.length) {
                dropdown.innerHTML = `<div class="p-3 text-center text-muted">No products</div>`;
                dropdown.style.display = 'block';
                return;
            }

            dropdown.innerHTML = results.map(p => `
                <div class="border-bottom suggestion-item" data-id="${p.id}" role="button">
                    <div class="fw-bold small">${esc(p.name)}</div>
                    <div class="text-muted" style="font-size:12px;">${esc(p.code)} · $${esc(p.selling_price)}</div>
                </div>
            `).join('');

            dropdown.style.display = 'block';

            dropdown.querySelectorAll('[data-id]').forEach(item => {
                item.addEventListener('click', function () {
                    const id = parseInt(this.dataset.id);
                    if (!selectedProducts.includes(id)) selectedProducts.push(id);
                    renderSelectedProducts();
                    document.getElementById('searchInput').value = '';
                    dropdown.style.display = 'none';
                });
            });
        });

        document.addEventListener('click', e => {
            if (!e.target.closest('#searchInput') &&
                !e.target.closest('#searchDropdown')) {
                document.getElementById('searchDropdown').style.display = 'none';
            }
        });

        /* ===== RENDER SELECTED PRODUCTS ===== */
        function renderSelectedProducts() {
            const container = document.getElementById('selectedProductList');
            const selected = products.filter(p => selectedProducts.includes(p.id));
            document.getElementById('selectedCount').innerText = selected.length;

            if (!selected.length) {
                container.innerHTML = `<p class="pl-empty">No product selected</p>`;
                return;
            }

            container.innerHTML = selected.map(p => `
                <div class="pl-item">
                    <div class="pl-item__text">
                        <div class="fw-bold">${esc(p.name)}</div>
                        <small>${esc(p.code)}</small>
                    </div>

                    <button class="btn btn-sm btn-outline-danger flex-shrink-0" onclick="removeProduct(${p.id})" aria-label="Remove ${esc(p.name)}">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            `).join('');
        }

        function removeProduct(id) {
            selectedProducts = selectedProducts.filter(pid => pid !== id);

            renderSelectedProducts();
        }

        /* ================= GENERATE LABELS ================= */
        document.getElementById('generateLabelsBtn').addEventListener('click', () => {
            if (!selectedProducts.length) {
                showError(msgSelectProductFrist);
                return;
            }

            $('#alertsContainer').empty();

            const container = document.getElementById('labelsContainer');
            container.innerHTML = '';

            const selected = products.filter(p => selectedProducts.includes(p.id));
            const siteName = document.getElementById('siteName').value || 'My Store';

            selected.forEach(p => {
                const barcodeId = `barcode-${p.id}-${Date.now()}`;
                let colClass = 'col-6 mb-3';
                let innerHtml = '';

                if (currentStyle === '1') {
                    colClass = 'col-12 mb-3';
                    innerHtml = `
                        <div class="label-box label-box-s1">
                            <div class="s1-left">
                                <div class="s1-name">${esc(p.name)}</div>
                                <div class="s1-price">$${parseFloat(p.selling_price || 0).toFixed(2)}</div>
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
                            <div class="s2-top">
                                <span class="s2-name">${esc(p.name)}</span>
                                <span class="s2-price">$${parseFloat(p.selling_price || 0).toFixed(2)}</span>
                            </div>
                            <div class="s2-barcode">
                                <svg id="${barcodeId}"></svg>
                            </div>
                            <div class="s2-bottom">
                                <span class="s2-store">${esc(siteName)}</span>
                                <span class="s2-code">${esc(p.code || '')}</span>
                            </div>
                        </div>`;
                }

                if (currentStyle === '3') {
                    colClass = 'col-4 mb-3';
                    innerHtml = `
                        <div class="label-box label-box-s3">
                            <div class="s3-header">${esc(siteName)}</div>
                            <div class="s3-barcode">
                                <svg id="${barcodeId}"></svg>
                            </div>
                            <div class="s3-name">${esc(p.name)}</div>
                            <div class="s3-price">$${parseFloat(p.selling_price || 0).toFixed(2)}</div>
                        </div>`;
                }

                const colDiv = document.createElement('div');
                colDiv.className = colClass;
                colDiv.innerHTML = innerHtml;
                container.appendChild(colDiv);

                JsBarcode(`#${barcodeId}`, p.code, {
                    format: 'CODE128',
                    width: currentStyle === '3' ? 1.4 : 2,
                    height: currentStyle === '3' ? 35 : 50,
                    displayValue: currentStyle !== '1',
                    fontSize: 11,
                    margin: 4
                });
            });

            // On a phone the preview sits below the fold, so bring it into view
            if (isCompact()) scrollToEl(document.getElementById('previewArea'));
        });


        /* ===== PRINT ===== */
        document.getElementById('printBtn').addEventListener('click', () => {
            if (!selectedProducts.length) {
                showError(msgSelectProduct);
                return;
            }
            window.print();
        });

    </script>
@endpush
