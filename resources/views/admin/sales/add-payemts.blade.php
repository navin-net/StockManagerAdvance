@extends('admin.layouts.master')

@section('title', __('messages.add_payments'))

@section('content')
    <style>
        .pay-page { --pay-ink:#172b4d; --pay-muted:#718096; --pay-line:#e8edf4; color:var(--text-color, var(--pay-ink)); }
        .pay-head { display:flex; justify-content:space-between; align-items:flex-end; gap:1rem; margin:0 0 1.4rem; }
        .pay-head h1 { font-size:1.55rem; font-weight:800; letter-spacing:-.035em; margin:0 0 .35rem; }
        .pay-head .breadcrumb { margin:0; font-size:.82rem; }
        .pay-back { display:inline-flex; align-items:center; gap:.5rem; padding:.65rem .9rem; border:1px solid var(--border-color, var(--pay-line)); border-radius:10px; color:var(--text-color, var(--pay-ink)); text-decoration:none; font-weight:600; background:var(--card-bg, #fff); }
        .pay-back:hover { color:var(--brand, #4263eb); border-color:var(--brand, #4263eb); }
        .pay-grid { display:grid; grid-template-columns:minmax(0,1.45fr) minmax(280px,.75fr); gap:1.25rem; align-items:start; }
        .pay-card { background:var(--card-bg, #fff); border:1px solid var(--border-color, var(--pay-line)); border-radius:16px; box-shadow:0 4px 18px rgba(28,45,75,.045); overflow:hidden; }
        .pay-card-head { padding:1.2rem 1.35rem; border-bottom:1px solid var(--border-color, var(--pay-line)); display:flex; align-items:center; gap:.85rem; }
        .pay-icon { width:42px;height:42px;display:grid;place-items:center;border-radius:12px;background:rgba(var(--brand-rgb,66,99,235),.1);color:var(--brand, #4263eb);font-size:1.2rem; }
        .pay-card-head h2 { font-size:1rem;font-weight:750;margin:0 0 .2rem; }
        .pay-card-head p { margin:0;font-size:.82rem;color:var(--text-muted, var(--pay-muted)); }
        .pay-card-body { padding:1.35rem; }
        .pay-label { display:block;font-size:.82rem;font-weight:650;margin-bottom:.45rem; }
        .pay-control { width:100%; min-height:46px; border:1px solid var(--border-color, var(--pay-line)); border-radius:10px; background:var(--bg-color, #fff); color:var(--text-color, var(--pay-ink)); padding:.65rem .8rem; }
        .pay-control:focus { outline:0;border-color:var(--brand, #4263eb);box-shadow:0 0 0 .2rem rgba(var(--brand-rgb,66,99,235),.14); }
        .pay-field { margin-bottom:1.05rem; }
        .pay-field small { display:block;margin-top:.35rem;color:var(--text-muted, var(--pay-muted));font-size:.75rem; }
        .pay-amount-wrap { position:relative; }
        .pay-amount-wrap span { position:absolute;left:.85rem;top:50%;transform:translateY(-50%);font-weight:700;color:var(--text-muted, var(--pay-muted)); }
        .pay-amount { padding-left:2rem;font-size:1.2rem;font-weight:750;font-variant-numeric:tabular-nums; }
        .pay-methods { display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:.55rem; }
        .pay-method { position:relative; }
        .pay-method input { position:absolute;opacity:0;inset:0;cursor:pointer; }
        .pay-method label { display:flex;flex-direction:column;align-items:center;justify-content:center;gap:.3rem;min-height:74px;padding:.55rem .25rem;border:1px solid var(--border-color, var(--pay-line));border-radius:10px;cursor:pointer;font-size:.75rem;font-weight:650;color:var(--text-muted, var(--pay-muted)); }
        .pay-method label i {font-size:1.1rem;}
        .pay-method input:checked + label { color:var(--brand, #4263eb);border-color:var(--brand, #4263eb);background:rgba(var(--brand-rgb,66,99,235),.07); }
        .pay-method input:focus-visible + label { outline:2px solid var(--brand, #4263eb);outline-offset:2px; }
        .pay-summary { padding:1.25rem; }
        .pay-summary h2 {font-size:.95rem;font-weight:750;margin:0 0 1rem;}
        .pay-invoice { padding:.95rem;background:var(--bg-color, #f7f9fc);border-radius:12px;margin-bottom:1rem; }
        .pay-invoice small {display:block;color:var(--text-muted, var(--pay-muted));font-size:.72rem;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.25rem;}
        .pay-invoice strong {font-size:1.04rem;overflow-wrap:anywhere;}
        .pay-stats {display:grid;gap:.75rem;}
        .pay-stat {display:flex;justify-content:space-between;gap:1rem;font-size:.85rem;color:var(--text-muted, var(--pay-muted));}
        .pay-stat strong {color:var(--text-color, var(--pay-ink));font-variant-numeric:tabular-nums;}
        .pay-stat--balance {margin-top:.2rem;padding-top:.9rem;border-top:1px solid var(--border-color, var(--pay-line));font-weight:700;color:var(--text-color, var(--pay-ink));}
        .pay-stat--balance strong {color:var(--brand, #4263eb);font-size:1.2rem;}
        .pay-note {display:flex;gap:.55rem;margin-top:1rem;padding:.8rem;border-radius:10px;background:rgba(16,185,129,.08);color:#13805c;font-size:.78rem;line-height:1.45;}
        .pay-actions {display:flex;justify-content:flex-end;gap:.65rem;margin-top:1.25rem;padding-top:1rem;border-top:1px solid var(--border-color, var(--pay-line));}
        .pay-submit {min-height:44px;padding:.65rem 1.1rem;border:0;border-radius:10px;background:var(--brand, #4263eb);color:#fff;font-weight:700;}
        .pay-submit:hover {filter:brightness(.96);}
        .pay-submit:disabled {opacity:.65;cursor:wait;}
        @media(max-width:850px){.pay-grid{grid-template-columns:1fr}.pay-summary{order:-1}}
        @media(max-width:520px){.pay-head{align-items:flex-start}.pay-back span{display:none}.pay-card-body{padding:1rem}.pay-methods{grid-template-columns:repeat(2,minmax(0,1fr))}}
    </style>

    <div class="container-fluid pay-page">
        <header class="pay-head">
            <div>
                <h1>{{ $pageTitle }} <span class="text-muted fw-normal">/ {{ $sale->reference ?: $sale->invoice_no }}</span></h1>
                <nav aria-label="breadcrumb"><ol class="breadcrumb">
                    @foreach ($breadcrumbs as $breadcrumb)
                        @if (!$breadcrumb['active'])<li class="breadcrumb-item"><a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['label'] }}</a></li>
                        @else<li class="breadcrumb-item active" aria-current="page">{{ $breadcrumb['label'] }}</li>@endif
                    @endforeach
                </ol></nav>
            </div>
            <a class="pay-back" href="{{ route('sales.index') }}"><i class="bi bi-arrow-left"></i><span>{{ __('messages.sales_list') }}</span></a>
        </header>

        <div class="pay-grid">
            <section class="pay-card">
                <div class="pay-card-head">
                    <div class="pay-icon"><i class="bi bi-credit-card-2-front"></i></div>
                    <div><h2>{{ __('messages.record_payment') }}</h2><p>{{ __('messages.payment_details_sale') }}</p></div>
                </div>
                <div class="pay-card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert"><strong>{{ __('messages.review_payment_details') }}</strong><ul class="mb-0 mt-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                    @endif

                    <form method="POST" action="{{ route('sales.storePayment') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="sale_id" value="{{ $sale->id }}">
                        <input type="hidden" name="status" value="paid">
                        <div class="pay-field">
                            <label class="pay-label" for="payment-amount">{{ __('messages.amount_to_collect') }}</label>
                            <div class="pay-amount-wrap"><span>$</span><input id="payment-amount" type="number" name="amount" value="{{ old('amount', number_format($balance, 2, '.', '')) }}" step="0.01" min="0.01" max="{{ number_format($balance, 2, '.', '') }}" class="pay-control pay-amount" required></div>
                            <small>{{ __('messages.cannot_exceed_balance') }}</small>
                        </div>
                        <div class="pay-field">
                            <span class="pay-label">{{ __('messages.payment_method') }}</span>
                            <div class="pay-methods">
                                @foreach ([['cash',__('messages.cash'),'bi-cash-coin'],['qr',__('messages.qr_payment'),'bi-qr-code']] as [$value,$label,$icon])
                                    <div class="pay-method"><input id="method-{{ $value }}" type="radio" name="method" value="{{ $value }}" @checked(old('method', 'cash') === $value) required><label for="method-{{ $value }}"><i class="bi {{ $icon }}"></i>{{ $label }}</label></div>
                                @endforeach
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6 pay-field"><label class="pay-label" for="paid-at">{{ __('messages.payment_date_time') }}</label><input id="paid-at" type="datetime-local" name="paid_at" value="{{ old('paid_at', now()->format('Y-m-d\\TH:i')) }}" class="pay-control" required></div>
                            <div class="col-md-6 pay-field"><label class="pay-label" for="reference">{{ __('messages.transaction_reference') }} <span class="text-muted fw-normal">({{ __('messages.optional') }})</span></label><input id="reference" type="text" name="reference" value="{{ old('reference') }}" class="pay-control" placeholder="{{ __('messages.payment_reference_placeholder') }}" maxlength="255"></div>
                        </div>
                        <div class="pay-field mb-0"><label class="pay-label" for="attachment">{{ __('messages.receipt_attachment') }} <span class="text-muted fw-normal">({{ __('messages.optional') }})</span></label><input id="attachment" type="file" name="attachment" class="pay-control" accept=".jpg,.jpeg,.png,.pdf"><small>{{ __('messages.receipt_file_hint') }}</small></div>
                        <div class="pay-actions"><button type="submit" class="pay-submit"><i class="bi bi-check2-circle me-1"></i> {{ __('messages.confirm_payment') }}</button></div>
                    </form>
                </div>
            </section>

            <aside class="pay-card pay-summary">
                <h2>{{ __('messages.sale_summary') }}</h2>
                <div class="pay-invoice"><small>{{ __('messages.invoice_reference') }}</small><strong>{{ $sale->reference ?: ($sale->invoice_no ?? 'Sale #'.$sale->id) }}</strong></div>
                <div class="pay-stats">
                    <div class="pay-stat"><span>{{ __('messages.sale_total') }}</span><strong>${{ number_format($sale->total_amount, 2) }}</strong></div>
                    <div class="pay-stat"><span>{{ __('messages.paid_to_date') }}</span><strong>${{ number_format($totalPaid, 2) }}</strong></div>
                    <div class="pay-stat pay-stat--balance"><span>{{ __('messages.balance_due') }}</span><strong>${{ number_format($balance, 2) }}</strong></div>
                </div>
                <div class="pay-note"><i class="bi bi-shield-check"></i><span>{{ __('messages.payment_recorded_notice') }}</span></div>
            </aside>
        </div>
    </div>
@endsection
