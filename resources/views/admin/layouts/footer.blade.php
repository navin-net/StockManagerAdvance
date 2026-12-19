@php
    // Data for the notification center script below (kept out of <script> so editors parse the JS cleanly).
    $nt = fn($k, $fb) => \Illuminate\Support\Facades\Lang::has('messages.' . $k) ? __('messages.' . $k) : $fb;
    $ntLabels = [
        'now' => $nt('just_now', 'Just now'),
        'out' => $nt('out_of_stock', 'Out of stock'),
        'low' => $nt('low_stock', 'Low stock'),
        'left' => $nt('left', 'left'),
        'view' => $nt('view', 'View'),
        'read' => $nt('mark_read', 'Mark read'),
        'dismiss' => $nt('dismiss', 'Dismiss'),
        'empty' => $nt('no_notifications', "You're all caught up"),
        'emptyHint' => $nt('no_notifications_hint', 'New alerts and activity will show up here.'),
        'error' => $nt('alerts_error', 'Could not load stock alerts'),
        'retry' => $nt('retry', 'Retry'),
        'sale' => $nt('sale_complete', 'Sale :ref completed'),
        'created' => $nt('activity_created', 'created'),
        'updated' => $nt('activity_updated', 'updated'),
        'deleted' => $nt('activity_deleted', 'deleted'),
        'opened' => $nt('activity_opened', 'opened'),
        'closed' => $nt('activity_closed', 'closed'),
        'login' => $nt('activity_login', 'logged in'),
        'logout' => $nt('activity_logout', 'logged out'),
        'payment' => $nt('activity_recorded_payment', 'recorded a payment for'),
        'saleType' => $nt('activity_sale', 'sale'),
        'userType' => $nt('activity_user', 'user'),
        'productType' => $nt('activity_product', 'product'),
        'purchaseType' => $nt('activity_purchase', 'purchase'),
        'paymentType' => $nt('activity_payment', 'payment'),
        'customerType' => $nt('activity_customer', 'customer'),
        'billerType' => $nt('activity_biller', 'biller'),
        'supplierType' => $nt('activity_supplier', 'supplier'),
        'companyType' => $nt('activity_company', 'company'),
        'categoryType' => $nt('activity_category', 'category'),
        'subcategoryType' => $nt('activity_subcategory', 'subcategory'),
        'brandType' => $nt('activity_brand', 'brand'),
        'unitType' => $nt('activity_unit', 'unit'),
        'warehouseType' => $nt('activity_warehouse', 'warehouse'),
        'qualityType' => $nt('activity_quality', 'quality'),
        'registerType' => $nt('activity_register', 'register'),
        'activityError' => $nt('activity_error', 'Could not load activity'),
    ];
    $ntFlash = array_values(array_filter([
        session('success') && !session('activity_logged') ? ['success', session('success')] : null,
        session('error') ? ['error', session('error')] : null,
        session('status') ? ['info', session('status')] : null,
    ]));
@endphp
@if (!Request::is('admin/pos*'))
    <!-- Back to Top Button -->
    <button type="button"
            class="btn btn-primary back-to-top rounded-circle shadow d-flex align-items-center justify-content-center no-print"
            id="backToTopBtn" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Back to top"
            aria-label="Back to top">
        <i class="bi bi-arrow-up fs-5"></i>
    </button>

    <!-- Footer -->
    <footer class="footer mt-auto py-3 no-print">
        <div class="container-fluid px-3 px-lg-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-1">
                <span>
                    &copy; {{ date('Y') }}
                    <strong class="text-body">{{ $shopInfo->name_shop ?? 'Stock Management System' }}</strong>.
                    {{ __('messages.add_rights_reserved') }}
                </span>
                <span class="small">{{ config('app.name') }}</span>
            </div>
        </div>
    </footer>
@endif


@if (Request::is('admin/pos'))
    <!-- Calculator Modal -->
    <div id="calc-modal" class="calc-overlay" onclick="if(event.target===this)toggleCalc()">
        <div class="calc-box">

            <div class="calc-header">
                <span class="calc-title"><i class="bi bi-calculator"></i>{{ __('messages.calculator') }}</span>
                <button type="button" onclick="toggleCalc()" class="calc-close" aria-label="Close calculator">&times;</button>
            </div>

            <div class="calc-display">
                <div id="calc-expr">&nbsp;</div>
                <div id="calc-result">0</div>
            </div>

            <div class="calc-grid">
                <button class="cbtn func" onclick="calcFn('AC')">AC</button>
                <button class="cbtn func" onclick="calcFn('+/-')">+/-</button>
                <button class="cbtn func" onclick="calcFn('%')">%</button>
                <button class="cbtn op" onclick="calcFn('/')">÷</button>

                <button class="cbtn num" onclick="calcNum('7')">7</button>
                <button class="cbtn num" onclick="calcNum('8')">8</button>
                <button class="cbtn num" onclick="calcNum('9')">9</button>
                <button class="cbtn op" onclick="calcFn('*')">×</button>

                <button class="cbtn num" onclick="calcNum('4')">4</button>
                <button class="cbtn num" onclick="calcNum('5')">5</button>
                <button class="cbtn num" onclick="calcNum('6')">6</button>
                <button class="cbtn op" onclick="calcFn('-')">−</button>

                <button class="cbtn num" onclick="calcNum('1')">1</button>
                <button class="cbtn num" onclick="calcNum('2')">2</button>
                <button class="cbtn num" onclick="calcNum('3')">3</button>
                <button class="cbtn op" onclick="calcFn('+')">+</button>

                <button class="cbtn num zero" onclick="calcNum('0')">0</button>
                <button class="cbtn num" onclick="calcDot()">.</button>
                <button class="cbtn eq" onclick="calcEq()">=</button>
            </div>

        </div>
    </div>

    <style>
        /* POS register modals — app workspace language, scoped so the POS UI stays untouched. */
        .calc-box { border-radius: 20px; overflow: hidden; border: 1px solid var(--border-color); box-shadow: 0 24px 70px rgba(16,24,40,.32); }
        .calc-header { display:flex; align-items:center; justify-content:space-between; padding:1rem 1.15rem; background:var(--card-bg); color:var(--text-color); border-bottom:1px solid var(--border-color); cursor:move; user-select:none; touch-action:none; }
        .calc-title { display:flex; align-items:center; gap:.65rem; font-weight:700; }
        .calc-title i { display:grid; place-items:center; width:34px; height:34px; border-radius:10px; background:var(--brand-soft); color:var(--brand-text); }
        .calc-display { margin:1rem; padding:1rem; border:1px solid var(--border-color); border-radius:14px; background:var(--bg-color); text-align:right; }
        .calc-grid { padding:0 1rem 1rem; gap:.55rem; }
        .cbtn { border-radius:12px; min-height:52px; font-size:1rem; transition:transform .12s ease, filter .12s ease; }
        .cbtn:hover { transform:translateY(-1px); filter:brightness(.97); }
        .pos-ws-modal {
            overflow: hidden;
            border: 1px solid var(--border-color) !important;
            border-radius: 16px !important;
            background: var(--card-bg) !important;
            color: var(--text-color) !important;
            box-shadow: 0 24px 60px rgba(16, 24, 40, .28);
        }
        .pos-ws-head {
            display: flex; align-items: center; gap: .85rem;
            padding: 1.15rem 1.25rem;
            border-bottom: 1px solid var(--border-color);
            background: var(--card-bg);
        }
        .pos-ws-icon {
            width: 42px; height: 42px; flex: none;
            display: grid; place-items: center;
            border-radius: 12px;
            background: var(--brand-soft); color: var(--brand-text);
            font-size: 1.1rem;
        }
        .pos-ws-icon--danger { background: rgba(229, 72, 77, .13); color: #e5484d; }
        .pos-ws-title { margin: 0; font-size: 1.05rem; font-weight: 750; color: var(--text-color); }
        .pos-ws-subtitle { margin: .15rem 0 0; color: var(--text-muted); font-size: .8rem; }
        .pos-ws-body { padding: 1.25rem; }
        .pos-ws-label { display: block; margin-bottom: .4rem; font-size: .82rem; font-weight: 650; color: var(--text-color); }
        .pos-ws-input-wrap { position: relative; }
        .pos-ws-input-wrap > i {
            position: absolute; left: .9rem; top: 50%; transform: translateY(-50%);
            color: var(--text-muted); pointer-events: none; z-index: 2;
        }
        .pos-ws-input-wrap .form-control { min-height: 46px; padding-left: 2.6rem; border-radius: 12px; background: var(--card-bg); color: var(--text-color); border-color: var(--border-color); }
        .pos-ws-input-wrap .form-control:focus { border-color: var(--brand); box-shadow: 0 0 0 .2rem rgba(var(--brand-rgb), .16); }
        .pos-ws-input-wrap--textarea > i { top: 1.15rem; transform: none; }
        .pos-ws-input-wrap--textarea textarea.form-control { padding-top: .75rem; resize: vertical; }
        .pos-ws-input-wrap--total .form-control { color: var(--brand-text); font-size: 1.05rem; }
        .pos-ws-summary {
            display: flex; align-items: center; gap: .8rem;
            padding: .85rem 1rem; border: 1px solid var(--border-color); border-radius: 12px;
            background: var(--bg-color);
        }
        .pos-ws-summary-icon { width: 38px; height: 38px; flex: none; display: grid; place-items: center; border: 1px solid var(--border-color); border-radius: 10px; background: var(--brand-soft); color: var(--brand-text); font-size: 1rem; }
        .pos-ws-summary > div strong { display: block; font-size: .9rem; }
        .pos-ws-summary > div span { display: block; color: var(--text-muted); font-size: .78rem; }
        .pos-ws-balance {
            display: flex; align-items: center; justify-content: space-between; gap: .75rem;
            padding: .85rem 1rem; border: 1px solid var(--border-color); border-radius: 12px;
            background: var(--bg-color); font-size: .85rem;
        }
        .pos-ws-balance span { color: var(--text-muted); }
        .pos-ws-balance strong { font-size: 1.05rem; color: var(--brand-text); }
        .pos-ws-type { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .75rem; margin-top: 1rem; }
        .pos-ws-type-option {
            position: relative; display: flex; flex-direction: column; align-items: center; gap: .2rem;
            padding: .9rem .5rem; border: 1px solid var(--border-color); border-radius: 12px;
            background: var(--card-bg); cursor: pointer; text-align: center;
            transition: border-color .15s, background .15s;
        }
        .pos-ws-type-option:hover { border-color: var(--brand); background: var(--brand-soft); }
        .pos-ws-type-option input { position: absolute; top: .6rem; right: .6rem; margin: 0; }
        .pos-ws-type-option i { font-size: 1.35rem; color: var(--text-muted); }
        .pos-ws-type-option strong { font-size: .85rem; }
        .pos-ws-type-option small { color: var(--text-muted); font-size: .72rem; }
        .pos-ws-type-option:has(input:checked) { border-color: var(--brand); background: var(--brand-soft); }
        .pos-ws-type-option:has(input:checked) i,
        .pos-ws-type-option:has(input:checked) strong { color: var(--brand-text); }
        .pos-ws-msg:empty { display: none; }
        .pos-ws-msg { padding: .7rem .85rem; border-radius: 10px; background: var(--bg-color); border: 1px solid var(--border-color); font-size: .82rem; }
        .pos-ws-detail-list { border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; }
        .pos-ws-detail {
            display: flex; align-items: center; justify-content: space-between; gap: .75rem;
            padding: .7rem .9rem; font-size: .85rem;
        }
        .pos-ws-detail + .pos-ws-detail { border-top: 1px solid var(--border-color); }
        .pos-ws-detail span { display: inline-flex; align-items: center; gap: .5rem; color: var(--text-muted); }
        .pos-ws-detail span i { width: 18px; text-align: center; color: var(--brand-text); }
        .pos-ws-detail strong { color: var(--text-color); }
        .pos-ws-detail--total { margin-top: .75rem; border: 1px solid var(--border-color) !important; border-radius: 12px; background: var(--brand-soft); }
        .pos-ws-detail--total span, .pos-ws-detail--total strong { color: var(--brand-text); }
        .pos-ws-footer { gap: .5rem; padding: 0 1.25rem 1.25rem; border: 0; background: var(--card-bg); }
        .pos-ws-footer .btn { min-height: 40px; padding: .5rem 1rem; border-radius: 9px; font-size: .83rem; font-weight: 700; }
        @media (max-width: 576px) {
            .pos-ws-type { grid-template-columns: 1fr; }
            .pos-ws-footer { flex-wrap: wrap; }
            .pos-ws-footer .btn { flex: 1 1 auto; }
        }
    </style>

    <div class="modal fade" id="closePos" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
         aria-labelledby="closePosLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content pos-modal pos-ws-modal">

                <div class="modal-header pos-ws-head">
                    <span class="pos-ws-icon pos-ws-icon--danger"><i class="bi bi-power"></i></span>
                    <div class="flex-grow-1">
                        <h5 class="modal-title pos-ws-title" id="closePosLabel">{{ __('messages.close_register') }}</h5>
                        <p class="pos-ws-subtitle">{{ __('messages.cpr') }}</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form method="POST" action="{{ route('pos.close-register') }}">
                    @csrf
                    <div class="modal-body pos-ws-body">
                        <div class="pos-ws-summary">
                            <span class="pos-ws-summary-icon"><i class="bi bi-cash-stack"></i></span>
                            <div>
                                <strong>End-of-shift reconciliation</strong>
                                <span>Confirm the cash counted in the drawer before closing the register.</span>
                            </div>
                        </div>

                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label for="cash_in_hand" class="pos-ws-label">{{ __('messages.cash_in_hand') }}</label>
                                <div class="pos-ws-input-wrap">
                                    <i class="bi bi-cash-coin"></i>
                                    <input min="0" step="0.01" type="number" id="cash_in_hand" name="cash_in_hand"
                                           class="form-control @error('cash_in_hand') is-invalid @enderror"
                                           value="{{ $records->cash_in_hand }}" required>
                                </div>
                                @error('cash_in_hand')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="pos-ws-label">{{ __('messages.cash_payment') ?? 'Cash Payment' }}</label>
                                <div class="pos-ws-input-wrap">
                                    <i class="bi bi-wallet2"></i>
                                    <input type="text" class="form-control" value="{{ $total }}" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="note" class="pos-ws-label">{{ __('messages.note') }}</label>
                                <div class="pos-ws-input-wrap">
                                    <i class="bi bi-stickies"></i>
                                    <input type="text" id="note" name="note" class="form-control" value="Null" placeholder="Closing note">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="pos-ws-label">{{ __('messages.total_cash') }}</label>
                                <div class="pos-ws-input-wrap pos-ws-input-wrap--total">
                                    <i class="bi bi-calculator"></i>
                                    <input type="text" id="total_cash" name="total_cash" class="form-control fw-bold"
                                           value="{{ ($total ?? 0) + ($records->cash_in_hand ?? 0) }}" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer pos-ws-footer">
                        <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">
                            {{ __('messages.cancel') ?? 'Cancel' }}
                        </button>
                        <button type="button" class="btn btn-outline-custom" onclick="printAnyModal('closePos')">
                            <i class="bi bi-printer me-1"></i>{{ __('messages.print') }}
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-lock me-1"></i>{{ __('messages.close') }}
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <div class="modal fade" id="addCash" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content pos-modal pos-ws-modal">

                <div class="modal-header pos-ws-head">
                    <span class="pos-ws-icon"><i class="bi bi-cash-coin"></i></span>
                    <div class="flex-grow-1">
                        <h5 class="modal-title pos-ws-title">Add / Remove Cash</h5>
                        <p class="pos-ws-subtitle">Adjust the drawer balance with a reason for the audit trail.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="cashForm">
                    @csrf
                    <div class="modal-body pos-ws-body">
                        <div class="pos-ws-balance">
                            <span><i class="bi bi-wallet2 me-1"></i>Current balance</span>
                            <strong>480.00</strong>
                        </div>

                        <div class="pos-ws-type" role="group" aria-label="Cash movement type">
                            <label class="pos-ws-type-option">
                                <input type="radio" name="type" value="in" class="form-check-input" checked>
                                <i class="bi bi-plus-circle"></i>
                                <strong>Cash In</strong>
                                <small>Add money</small>
                            </label>
                            <label class="pos-ws-type-option">
                                <input type="radio" name="type" value="out" class="form-check-input">
                                <i class="bi bi-dash-circle"></i>
                                <strong>Cash Out</strong>
                                <small>Remove money</small>
                            </label>
                        </div>

                        <div class="mt-3">
                            <label for="amount" class="pos-ws-label">Amount *</label>
                            <div class="pos-ws-input-wrap">
                                <i class="bi bi-currency-dollar"></i>
                                <input type="number" step="0.01" min="0.01" name="amount" id="amount" class="form-control" placeholder="Enter amount" required>
                            </div>
                        </div>

                        <div class="mt-3">
                            <label for="reason" class="pos-ws-label">Reason</label>
                            <div class="pos-ws-input-wrap pos-ws-input-wrap--textarea">
                                <i class="bi bi-chat-left-text"></i>
                                <textarea name="reason" id="reason" class="form-control" rows="2" placeholder="e.g. Change top-up, bank deposit"></textarea>
                            </div>
                        </div>

                        <div id="cashMsg" class="pos-ws-msg mt-3" role="status" aria-live="polite"></div>
                    </div>

                    <div class="modal-footer pos-ws-footer">
                        <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">{{ __('messages.submit') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="registerDetail" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content pos-modal pos-ws-modal">

                <div class="modal-header pos-ws-head">
                    <span class="pos-ws-icon"><i class="bi bi-cash-register"></i></span>
                    <div class="flex-grow-1">
                        <h5 class="modal-title pos-ws-title">Cash Register Details</h5>
                        <p class="pos-ws-subtitle">A quick snapshot of the current shift totals.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body pos-ws-body">
                    <div class="pos-ws-detail-list">
                        <div class="pos-ws-detail"><span><i class="bi bi-cash"></i>Cash in Hand</span><strong>{{ $records->cash_in_hand }}</strong></div>
                        <div class="pos-ws-detail"><span><i class="bi bi-cart-check"></i>Total Sale Amount</span><strong>480.00</strong></div>
                        <div class="pos-ws-detail"><span><i class="bi bi-credit-card"></i>Total Payment</span><strong>480.00</strong></div>
                        <div class="pos-ws-detail"><span><i class="bi bi-coin"></i>Cash Payment</span><strong>480.00</strong></div>
                        <div class="pos-ws-detail"><span><i class="bi bi-receipt-cutoff"></i>Total Expense</span><strong>480.00</strong></div>
                    </div>
                    <div class="pos-ws-detail pos-ws-detail--total">
                        <span><i class="bi bi-calculator"></i>Total Cash</span>
                        <strong>{{ number_format($total, 2) }}</strong>
                    </div>
                </div>

                <div class="modal-footer pos-ws-footer">
                    <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal"
                            data-bs-toggle="modal" data-bs-target="#closeRegisterModal">
                        <i class="bi bi-lock me-1"></i>Cancel
                    </button>
                </div>

            </div>
        </div>
    </div>
@endif















<script src="{{ asset('backend/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('backend/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('backend/DataTables/datatables.min.js') }}"></script>
<script src="{{ asset('backend/js/chart.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

{{--
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> --}}
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script src="https://cdn.jsdelivr.net/gh/davidshimjs/qrcodejs/qrcode.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/fr.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- SheetJS for Excel/CSV Export -->
<script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/dist/xlsx.full.min.js"></script>

<script>



    var projectName = "{{ config('app.name') }}";
    // console.log("Welcome to " + projectName);

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        const tab = new URLSearchParams(window.location.search).get('tab');
        if (tab) {
            const trigger = document.querySelector(`[data-bs-target="#${tab}"]`);
            if (trigger) {
                new bootstrap.Tab(trigger).show();
            }
        }
    });
    setTimeout(() => {
        $('.alert-success').alert('close');
    }, 4000);

    setTimeout(() => {
        $('.alert-danger').alert('close');
    }, 7000);

    $('#selectAll').on('click', function() {
        $('.Checkbox').prop('checked', $(this).prop('checked'));
        toggleBulkDeleteButton();
    });
    $(document).on('change', '.Checkbox', function() {
        toggleBulkDeleteButton();
    });

    function toggleBulkDeleteButton() {
        const anyChecked = $('.Checkbox:checked').length > 0;
        $('#bulkDeleteBtn').prop('disabled', !anyChecked);
    }


    let editorInstance = null;

    document.addEventListener('DOMContentLoaded', () => {
        const html = document.documentElement;
        const body = document.body;
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarOverlay = document.querySelector('.sidebar-overlay');

        const themeDropdownItems = document.querySelectorAll('.dropdown-item[data-theme]');
        const currentThemeLabels = document.querySelectorAll('#currentThemeLabel');
        const currentThemeIcons = document.querySelectorAll('.dropdown-toggle-color i');

        // Theme Management
        function setTheme(theme) {
            let finalTheme = theme;

            if (theme === 'system') {
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                finalTheme = prefersDark ? 'dark' : 'light';
            }

            html.setAttribute('data-bs-theme', finalTheme);
            localStorage.setItem('theme', theme);

            // Update all labels
            currentThemeLabels.forEach(label => {
                if (theme === 'dark') label.textContent = @json(__('messages.dark'));
                else if (theme === 'light') label.textContent = @json(__('messages.light'));
                else label.textContent = @json(__('messages.system'));
            });

            // Update all icons
            currentThemeIcons.forEach(icon => {
                if (theme === 'system') icon.className = 'bi bi-circle-half me-2 currentThemeIcon';
                else if (theme === 'dark') icon.className = 'bi bi-moon-stars me-2 currentThemeIcon';
                else icon.className = 'bi bi-sun me-2 currentThemeIcon';
            });
        }

        const savedTheme = localStorage.getItem('theme') || 'dark';
        setTheme(savedTheme);

        themeDropdownItems.forEach(item => {
            item.addEventListener('click', e => {
                e.preventDefault();
                const selectedTheme = item.getAttribute('data-theme');
                setTheme(selectedTheme);
            });
        });

        // Desktop (>=1200px, not POS): sidebar is an icon rail; the button pins it open.
        // Mobile / tablet / POS: sidebar is an overlay; the button opens it.
        const sbDesktop = () => window.innerWidth >= 1200 && !body.classList.contains('is-pos');
        const sbOverlayMode = () => !sbDesktop();
        if (localStorage.getItem('rail-pinned') === 'true' && sbDesktop()) body.classList.add('rail-pinned');
        if (localStorage.getItem('sidebar-visible') === 'true' && !sbDesktop()) body.classList.add('sidebar-visible');
        sidebarToggle?.addEventListener('click', () => {
            if (sbDesktop()) {
                const pinned = body.classList.toggle('rail-pinned');
                localStorage.setItem('rail-pinned', pinned);
            } else {
                const isVisible = body.classList.toggle('sidebar-visible');
                localStorage.setItem('sidebar-visible', isVisible);
            }
        });
        sidebarOverlay?.addEventListener('click', () => {
            body.classList.remove('sidebar-visible');
            localStorage.setItem('sidebar-visible', false);
        });
        const sidebarThemeDropdowns = document.querySelectorAll('.sidebar .dropdown-menu');
        sidebarThemeDropdowns.forEach(dropdown => {
            dropdown.addEventListener('click', () => {
                if (sbOverlayMode()) {
                    body.classList.remove('sidebar-visible');
                    localStorage.setItem('sidebar-visible', false);
                }
            });
        });

        const sidebarNavLinks = document.querySelectorAll(
            '.sidebar .nav-link[href]:not([data-bs-toggle="collapse"]):not(.dropdown-toggle)');
        sidebarNavLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (sbOverlayMode()) {
                    body.classList.remove('sidebar-visible');
                    localStorage.setItem('sidebar-visible', false);
                }
            });
        });

        // Also support explicit mobile-close links
        const mobileCloseLinks = document.querySelectorAll('.sidebar .nav-link.mobile-close');
        mobileCloseLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (sbOverlayMode()) {
                    body.classList.remove('sidebar-visible');
                    localStorage.setItem('sidebar-visible', false);
                }
            });
        });

        // ═══════════════════════════════════════════════════════
        // NOTIFICATION CENTER
        //  - stock alerts (out of stock / low stock) from /product-alerts
        //  - activity (create / edit success) with "1 minute ago"
        //  - actions: view product, mark read, dismiss, mark all read, clear
        //  Other scripts can add items:  window.notify('Product saved', 'success')
        // ═══════════════════════════════════════════════════════
        (function () {
            const L = @json($ntLabels);
            const productShowUrl = @json(url('/admin/products/show'));
            const activityUrl = @json(route('notifications.activity'));
            const LS_N = 'app-notifs', LS_S = 'app-stock-state', LS_A = 'app-activity-state';
            const list = document.getElementById('alertList'), badge = document.getElementById('cartBadge');
            const btn = document.getElementById('cartIcon');
            if (!list || !badge) return;

            const load = (k, d) => { try { return JSON.parse(localStorage.getItem(k)) || d; } catch (e) { return d; } };
            const save = (k, v) => { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) {} };
            let acts = load(LS_N, []), state = load(LS_S, {}), activityState = load(LS_A, {}), stock = [], systemActivity = [], tab = 'all', failed = false, activityFailed = false;

            const rtf = new Intl.RelativeTimeFormat(document.documentElement.lang || 'en', { numeric: 'auto' });
            function ago(ts) {
                const s = Math.round((ts - Date.now()) / 1000), a = Math.abs(s);
                if (a < 45) return L.now;
                if (a < 3600) return rtf.format(Math.round(s / 60), 'minute');
                if (a < 86400) return rtf.format(Math.round(s / 3600), 'hour');
                return rtf.format(Math.round(s / 86400), 'day');
            }
            function el(tag, cls, text) {
                const n = document.createElement(tag);
                if (cls) n.className = cls;
                if (text !== undefined) n.textContent = text;
                return n;
            }

            // ---- data ----
            function stockItems() {
                return stock.map(p => {
                    const q = Number(p.stock_quantity), st = state[p.id], same = st && st.q === q;
                    return { kind: 'stock', id: p.id, p, q, out: q <= 0, read: !!(same && st.read), gone: !!(same && st.gone) };
                }).filter(x => !x.gone).sort((a, b) => b.out - a.out);
            }
            function setStock(id, q, patch) { state[id] = Object.assign({ q: q, read: false, gone: false }, state[id] && state[id].q === q ? state[id] : {}, patch); save(LS_S, state); }
            function setActivity(id, patch) { activityState[id] = Object.assign({ read: false, gone: false }, activityState[id] || {}, patch); save(LS_A, activityState); }

            window.notify = function (text, type) {
                if (!text) return;
                const now = Date.now();
                if (acts[0] && acts[0].text === text && now - acts[0].ts < 2500) return; // de-dupe
                acts.unshift({ id: now + Math.random(), type: type || 'success', text: String(text), ts: now, read: false });
                acts = acts.slice(0, 30); save(LS_N, acts); render();
            };

            // ---- render ----
            function row(opts) {
                const r = el('div', 'ntf-item' + (opts.read ? '' : ' unread'));
                r.dataset.key = opts.key;
                const ic = el('span', 'ntf-ic ' + opts.tone); ic.appendChild(el('i', 'bi bi-' + opts.icon));
                const body = el('div', 'ntf-body');
                body.appendChild(el('div', 'ntf-t', opts.title));
                if (opts.sub) body.appendChild(el('div', 'ntf-s', opts.sub));
                const meta = el('div', 'ntf-m');
                if (opts.ts) { const t = el('span', 'ntf-time', ago(opts.ts)); meta.appendChild(t); }
                (opts.actions || []).forEach(a => {
                    const x = a.href ? el('a', 'ntf-act') : el('button', 'ntf-act'); if (a.href) x.href = a.href; else x.type = 'button';
                    x.dataset.act = a.act; x.textContent = a.label; meta.appendChild(x);
                });
                body.appendChild(meta);
                const close = el('button', 'ntf-x'); close.type = 'button'; close.dataset.act = 'dismiss'; close.title = L.dismiss; close.setAttribute('aria-label', L.dismiss);
                close.appendChild(el('i', 'bi bi-x-lg'));
                r.append(ic, body, close);
                return r;
            }

            function render() {
                const S = stockItems(), outs = S.filter(x => x.out), lows = S.filter(x => !x.out);
                const A = systemActivity.map(n => Object.assign({}, n, activityState[n.id] || {})).filter(n => !n.gone);
                const unread = S.filter(x => !x.read).length + acts.filter(n => !n.read).length + A.filter(n => !n.read).length;
                badge.textContent = unread > 99 ? '99+' : unread;
                badge.style.display = unread ? 'inline-flex' : 'none';
                document.querySelector('[data-n="all"]').textContent = S.length + acts.length + A.length;
                document.querySelector('[data-n="stock"]').textContent = S.length;
                document.querySelector('[data-n="act"]').textContent = A.length;

                const rows = [];
                const stockRow = x => row({
                    key: 's' + x.id, read: x.read, tone: x.out ? 'red' : 'amber', icon: x.out ? 'box-seam' : 'exclamation-triangle',
                    title: (x.p.name || x.p.code) + (x.p.name && x.p.code ? ' (' + x.p.code + ')' : ''),
                    sub: x.out ? L.out : L.low + ': ' + x.q + ' ' + L.left,
                    actions: [{ href: productShowUrl + '/' + x.id, act: 'view', label: L.view }].concat(x.read ? [] : [{ act: 'read', label: L.read }])
                });
                const actRow = n => row({
                    key: 'a' + n.id, read: n.read, ts: n.ts, title: n.text,
                    tone: n.type === 'error' ? 'red' : n.type === 'info' ? 'blue' : 'green',
                    icon: n.type === 'error' ? 'x-circle' : n.type === 'info' ? 'info-circle' : 'check-circle',
                    actions: n.read ? [] : [{ act: 'read', label: L.read }]
                });
                const systemRow = n => {
                    const type = ({ sale:L.saleType, user:L.userType, product:L.productType, purchase:L.purchaseType, payment:L.paymentType,
                        customer:L.customerType, biller:L.billerType, supplier:L.supplierType, company:L.companyType,
                        category:L.categoryType, subcategory:L.subcategoryType, brand:L.brandType, unit:L.unitType,
                        warehouse:L.warehouseType, quality:L.qualityType, register:L.registerType })[n.type] || n.type;
                    const action = n.action === 'payment' ? L.payment : (L[n.action] || L.updated);
                    const title = ['login', 'logout'].includes(n.action) ? `${n.actor} ${action}` : `${n.actor} ${action} ${type}: ${n.subject}`;
                    return row({
                        key: 'd' + n.id, read: n.read, ts: n.timestamp ? new Date(n.timestamp).getTime() : Date.now(),
                        title, sub: n.actor, tone: n.action === 'deleted' ? 'red' : n.action === 'created' || n.action === 'payment' ? 'green' : 'blue',
                        icon: n.action === 'deleted' ? 'trash3' : n.action === 'created' ? 'plus-circle' : n.action === 'payment' ? 'cash-coin' : n.action === 'closed' ? 'door-closed' : n.action === 'opened' ? 'door-open' : n.action === 'login' ? 'box-arrow-in-right' : n.action === 'logout' ? 'box-arrow-right' : 'pencil-square',
                        actions: n.url ? [{ href: n.url, act: 'view', label: L.view }].concat(n.read ? [] : [{ act: 'read', label: L.read }]) : (n.read ? [] : [{ act: 'read', label: L.read }])
                    });
                };

                if (tab !== 'act') outs.forEach(x => rows.push(stockRow(x)));
                if (tab !== 'stock') {
                    A.forEach(n => rows.push(systemRow(n)));
                    if (tab === 'all') acts.forEach(n => rows.push(actRow(n)));
                }
                if (tab !== 'act') lows.forEach(x => rows.push(stockRow(x)));

                list.innerHTML = '';
                if (!rows.length) {
                    const e = el('div', 'ntf-empty');
                    if ((failed && tab !== 'act') || (activityFailed && tab === 'act')) {
                        e.appendChild(el('i', 'bi bi-wifi-off')); e.appendChild(el('div', 'fw-semibold', tab === 'act' ? L.activityError : L.error));
                        const r = el('button', 'ntf-act', L.retry); r.type = 'button'; r.dataset.act = 'retry'; e.appendChild(r);
                    } else {
                        e.appendChild(el('i', 'bi bi-bell-slash')); e.appendChild(el('div', 'fw-semibold', L.empty)); e.appendChild(el('small', '', L.emptyHint));
                    }
                    list.appendChild(e);
                } else rows.forEach(r => list.appendChild(r));
            }

            // ---- actions (event delegation) ----
            list.addEventListener('click', e => {
                const t = e.target.closest('[data-act]'); const item = e.target.closest('.ntf-item');
                if (t && t.dataset.act === 'retry') return tab === 'act' ? loadActivity() : loadStock();
                if (!item) return;
                const key = item.dataset.key, id = key.slice(1), act = t ? t.dataset.act : 'read';
                if (act === 'view') return;                                // normal link
                if (key[0] === 's') {
                    const x = stockItems().find(i => String(i.id) === id); if (!x) return;
                    setStock(x.id, x.q, act === 'dismiss' ? { gone: true, read: true } : { read: true });
                } else if (key[0] === 'd') {
                    setActivity(id, act === 'dismiss' ? { gone: true, read: true } : { read: true });
                } else {
                    if (act === 'dismiss') acts = acts.filter(n => String(n.id) !== id);
                    else acts.forEach(n => { if (String(n.id) === id) n.read = true; });
                    save(LS_N, acts);
                }
                render();
            });
            document.getElementById('ntfReadAll').addEventListener('click', () => {
                stockItems().forEach(x => setStock(x.id, x.q, { read: true }));
                systemActivity.forEach(n => setActivity(n.id, { read: true }));
                acts.forEach(n => n.read = true); save(LS_N, acts); render();
            });
            document.getElementById('ntfClear').addEventListener('click', () => {
                stockItems().forEach(x => setStock(x.id, x.q, { gone: true, read: true }));
                systemActivity.forEach(n => setActivity(n.id, { gone: true, read: true }));
                acts = []; save(LS_N, acts); render();
            });
            document.querySelectorAll('.ntf-tabs [data-tab]').forEach(b => b.addEventListener('click', () => {
                tab = b.dataset.tab;
                document.querySelectorAll('.ntf-tabs [data-tab]').forEach(x => x.classList.toggle('on', x === b));
                render();
            }));

            // ---- stock alerts from the server ----
            function loadStock() {
                fetch("{{ url('product-alerts') }}", { headers: { 'Accept': 'application/json' } })
                    .then(r => { if (!r.ok) throw new Error(r.status); return r.json(); })
                    .then(p => { stock = Array.isArray(p) ? p : []; failed = false; render(); })
                    .catch(err => { console.error('Failed to fetch product alerts:', err); failed = true; render(); });
            }

            function loadActivity() {
                fetch(activityUrl, { headers: { 'Accept': 'application/json' } })
                    .then(r => { if (!r.ok) throw new Error(r.status); return r.json(); })
                    .then(items => { systemActivity = Array.isArray(items) ? items : []; activityFailed = false; render(); })
                    .catch(err => { console.error('Failed to fetch activity:', err); activityFailed = true; render(); });
            }

            // ---- success messages become activity items ----
            @json($ntFlash).forEach(function (f) { window.notify(f[1], f[0]); });

            // ---- AJAX saves (customer added, sale completed...) ----
            if (window.jQuery) {
                jQuery(document).ajaxSuccess(function (e, xhr, opts, data) {
                    if (String(opts.type || 'GET').toUpperCase() === 'GET' || !data || typeof data !== 'object') return;
                    if (data.activity_logged) return;
                    if (typeof data.success === 'string') window.notify(data.success, 'success');
                    else if (data.success === true && data.reference) window.notify(L.sale.replace(':ref', data.reference), 'success');
                });
            }

            // ---- keep in sync ----
            window.addEventListener('storage', e => { if (e.key === LS_N) { acts = load(LS_N, []); render(); } if (e.key === LS_S) { state = load(LS_S, {}); render(); } });
            if (btn) btn.addEventListener('shown.bs.dropdown', () => { loadStock(); loadActivity(); });
            setInterval(() => { loadStock(); loadActivity(); }, 60000);
            setInterval(render, 30000);                                   // refresh "x minutes ago"
            render(); loadStock(); loadActivity();
        })();
    });
    @if (!Request::is('admin/pos*'))
    document.addEventListener('DOMContentLoaded', function() {
        const backToTopBtn = document.getElementById('backToTopBtn');
        const scrollThreshold = 400;

        // Initialize Bootstrap tooltip
        const tooltip = new bootstrap.Tooltip(backToTopBtn);

        function toggleBackToTopButton() {
            if (window.pageYOffset > scrollThreshold) {
                backToTopBtn.classList.add('show');
            } else {
                backToTopBtn.classList.remove('show');
            }
        }

        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
            tooltip.hide();
        }
        window.addEventListener('scroll', toggleBackToTopButton);
        backToTopBtn.addEventListener('click', scrollToTop);
        backToTopBtn.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                scrollToTop();
            }
        });


    });
    @endif


    function toggleCalc() {
        document.getElementById('calc-modal').classList.toggle('show');
    }

    (() => {
        const box = document.querySelector('#calc-modal .calc-box');
        const handle = box?.querySelector('.calc-header');
        if (!box || !handle) return;
        let drag = null;
        handle.addEventListener('pointerdown', (event) => {
            if (event.target.closest('.calc-close')) return;
            const rect = box.getBoundingClientRect();
            drag = { x: event.clientX - rect.left, y: event.clientY - rect.top };
            box.style.position = 'fixed';
            box.style.margin = '0';
            box.style.left = `${rect.left}px`;
            box.style.top = `${rect.top}px`;
            handle.setPointerCapture(event.pointerId);
        });
        handle.addEventListener('pointermove', (event) => {
            if (!drag) return;
            const left = Math.max(0, Math.min(innerWidth - box.offsetWidth, event.clientX - drag.x));
            const top = Math.max(0, Math.min(innerHeight - box.offsetHeight, event.clientY - drag.y));
            box.style.left = `${left}px`;
            box.style.top = `${top}px`;
        });
        const stopDrag = () => { drag = null; };
        handle.addEventListener('pointerup', stopDrag);
        handle.addEventListener('pointercancel', stopDrag);
    })();

    let cur = '0',
        op = null,
        prev = null,
        fresh = false;

    function calcNum(d) {
        if (fresh) {
            cur = d;
            fresh = false;
        } else cur = cur === '0' ? d : cur + d;
        calcUpd();
    }

    function calcDot() {
        if (fresh) {
            cur = '0.';
            fresh = false;
        } else if (!cur.includes('.')) cur += '.';
        calcUpd();
    }

    function calcFn(fn) {
        const n = parseFloat(cur);
        if (fn === 'AC') {
            cur = '0';
            op = null;
            prev = null;
            fresh = false;
            calcUpd();
            return;
        }
        if (fn === '+/-') {
            cur = String(-n);
            calcUpd();
            return;
        }
        if (fn === '%') {
            cur = String(n / 100);
            calcUpd();
            return;
        }
        if (prev !== null && !fresh) cur = String(calcDo(prev, n, op));
        prev = parseFloat(cur);
        op = fn;
        fresh = true;
        const sym = fn === '*' ? '×' : fn === '/' ? '÷' : fn;
        document.getElementById('calc-expr').textContent = prev + ' ' + sym;
        document.querySelectorAll('.cbtn.op').forEach(b => b.classList.toggle('active', b.textContent === sym));
        document.getElementById('calc-result').textContent = cur;
    }

    function calcEq() {
        if (!op || prev === null) return;
        const n = parseFloat(cur);
        const sym = op === '*' ? '×' : op === '/' ? '÷' : op;
        const res = calcDo(prev, n, op);
        document.getElementById('calc-expr').textContent = prev + ' ' + sym + ' ' + n + ' =';
        cur = String(parseFloat(res.toFixed(10)));
        op = null;
        prev = null;
        fresh = true;
        document.getElementById('calc-result').textContent = cur;
    }

    function calcDo(a, b, o) {
        if (o === '+') return a + b;
        if (o === '-') return a - b;
        if (o === '*') return a * b;
        if (o === '/') return b !== 0 ? a / b : 0;
    }

    function calcUpd() {
        document.getElementById('calc-result').textContent = cur;
    }

    window.addEventListener('scroll', () => {
        const scrollTop = window.scrollY;
        const docHeight = document.documentElement.scrollHeight
            - document.documentElement.clientHeight;
        const pct = (scrollTop / docHeight) * 100;
        document.getElementById('scroll-bar').style.width = pct + '%';
    });



</script>
