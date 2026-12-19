@extends('admin.layouts.master')

@section('title', __('Banners Management'))

@push('styles')
<style>
    .banner-page { --banner-line: var(--wire2, rgba(148,163,184,.2)); --banner-muted: var(--muted, #94a3b8); }
    .banner-page .banner-heading { display:flex; justify-content:space-between; align-items:flex-end; gap:1rem; margin-bottom:1.5rem; }
    .banner-page .banner-heading h1 { font-size:1.65rem; font-weight:750; letter-spacing:-.035em; margin:.35rem 0 .4rem; }
    .banner-page .banner-eyebrow { color:var(--banner-muted); font-size:.72rem; text-transform:uppercase; letter-spacing:.12em; font-weight:700; }
    .banner-page .banner-heading p { color:var(--banner-muted); margin:0; }
    .banner-page .banner-ip { color:var(--banner-muted); font-size:.8rem; }
    .banner-page .banner-ip strong { display:block; color:var(--chalk, inherit); font-size:.9rem; margin-top:.2rem; }
    .banner-page .banner-summary { display:flex; align-items:center; gap:1rem; padding:1rem 1.25rem; margin-bottom:1rem; border:1px solid var(--banner-line); border-radius:14px; background:var(--ink2, rgba(255,255,255,.025)); }
    .banner-page .summary-icon { width:42px; height:42px; display:grid; place-items:center; border-radius:12px; background:rgba(99,102,241,.13); color:#818cf8; font-size:1.2rem; }
    .banner-page .summary-copy { flex:1; }
    .banner-page .summary-copy strong { display:block; font-size:.95rem; }
    .banner-page .summary-copy span { color:var(--banner-muted); font-size:.82rem; }
    .banner-page .summary-count { font-size:.8rem; color:var(--banner-muted); white-space:nowrap; }
    .banner-page .summary-count strong { color:var(--chalk, inherit); font-size:1rem; }
    .banner-page .banner-list { display:grid; gap:1rem; }
    .banner-page .banner-card { overflow:hidden; border:1px solid var(--banner-line); border-radius:15px; background:var(--ink2, rgba(255,255,255,.025)); transition:border-color .2s, transform .2s; }
    .banner-page .banner-card:hover { border-color:rgba(129,140,248,.55); transform:translateY(-1px); }
    .banner-page .banner-card[hidden] { display:none!important; }
    .banner-page .banner-card-head { display:flex; align-items:center; gap:.75rem; padding:.8rem 1rem; border-bottom:1px solid var(--banner-line); }
    .banner-page .banner-number { width:30px; height:30px; display:grid; place-items:center; border-radius:9px; background:rgba(129,140,248,.13); color:#a5b4fc; font-size:.78rem; font-weight:700; }
    .banner-page .banner-label { flex:1; font-weight:650; }
    .banner-page .banner-state { font-size:.72rem; color:var(--banner-muted); }
    .banner-page .banner-card-body { display:grid; grid-template-columns:minmax(0, 1fr) minmax(240px, .8fr); gap:1.25rem; padding:1.1rem; }
    .banner-page .banner-fields { display:grid; gap:.95rem; align-content:start; }
    .banner-page .banner-fields label { font-size:.8rem; font-weight:600; margin-bottom:.38rem; }
    .banner-page .banner-fields .form-control { min-height:42px; border-radius:9px; }
    .banner-page .banner-preview-wrap { min-width:0; }
    .banner-page .preview-label { color:var(--banner-muted); font-size:.75rem; font-weight:650; margin-bottom:.45rem; }
    .banner-page .banner-preview { aspect-ratio:16/7; display:grid; place-items:center; overflow:hidden; border:1px dashed var(--banner-line); border-radius:11px; background:rgba(15,23,42,.22); color:var(--banner-muted); }
    .banner-page .banner-preview img { width:100%; height:100%; object-fit:cover; }
    .banner-page .banner-preview .preview-empty { display:flex; flex-direction:column; align-items:center; gap:.45rem; font-size:.78rem; }
    .banner-page .banner-preview .preview-empty i { font-size:1.4rem; }
    .banner-page .banner-options { display:flex; justify-content:space-between; align-items:center; gap:.75rem; margin-top:.75rem; }
    .banner-page .form-check.form-switch { margin:0; padding-left:2.8rem; }
    .banner-page .form-check-input { cursor:pointer; }
    .banner-page .remove-banner { color:#f87171; }
    .banner-page .remove-banner:hover { color:#fff; background:#dc2626; }
    .banner-page .banner-actions { display:flex; justify-content:space-between; align-items:center; gap:.75rem; margin-top:1rem; }
    .banner-page .banner-savebar { position:sticky; bottom:0; z-index:4; display:flex; justify-content:space-between; align-items:center; gap:1rem; margin-top:1.25rem; padding:1rem 1.1rem; border:1px solid var(--banner-line); border-radius:14px; background:var(--bs-body-bg, #111827); box-shadow:0 -8px 24px rgba(0,0,0,.12); }
    .banner-page .save-hint { color:var(--banner-muted); font-size:.8rem; }
    .banner-page .banner-empty { padding:2.2rem 1rem; text-align:center; border:1px dashed var(--banner-line); border-radius:14px; color:var(--banner-muted); }
    .banner-page .banner-empty i { display:block; font-size:1.8rem; margin-bottom:.5rem; }
    @media(max-width:767.98px) { .banner-page .banner-heading { align-items:flex-start; flex-direction:column; } .banner-page .banner-ip { display:none; } .banner-page .banner-summary { gap:.7rem; padding:.85rem; } .banner-page .banner-summary .summary-count { display:none; } .banner-page .banner-card-body { grid-template-columns:1fr; } .banner-page .banner-savebar { position:static; } }
</style>
@endpush

@section('content')
<div class="container-fluid py-4 banner-page">
    <header class="banner-heading">
        <div>
            <div class="banner-eyebrow">Shop appearance</div>
            <h1>{{ $pageTitle }}</h1>
            <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0">
                @foreach ($breadcrumbs as $breadcrumb)
                    @if (!$breadcrumb['active'])
                        <li class="breadcrumb-item"><a href="{{ $breadcrumb['url'] }}" class="text-decoration-none">{{ $breadcrumb['label'] }}</a></li>
                    @else
                        <li class="breadcrumb-item active text-muted" aria-current="page">{{ $breadcrumb['label'] }}</li>
                    @endif
                @endforeach
            </ol></nav>
        </div>
        
    </header>

    @if (session('success')) <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div> @endif
    @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

    <div class="banner-summary">
        <div class="summary-icon"><i class="bi bi-images"></i></div>
        <div class="summary-copy"><strong>Homepage banners</strong><span>Manage the images and links shown in your shop slider.</span></div>
        <div class="summary-count"><strong id="bannerCount">{{ $banners->count() }}</strong> banners</div>
    </div>

    <form method="POST" action="{{ route('shop.banners.update') }}" enctype="multipart/form-data" id="bannerForm">
        @csrf
        <div id="bannerContainer" class="banner-list">
            @foreach ($banners as $index => $banner)
                <article class="banner-card" data-index="{{ $index }}">
                    <input type="hidden" name="banners[{{ $index }}][id]" value="{{ $banner->id }}">
                    <input type="hidden" name="banners[{{ $index }}][_delete]" value="0" class="delete-flag">
                    <div class="banner-card-head">
                        <span class="banner-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="banner-label">Banner {{ $loop->iteration }}</span>
                        <span class="banner-state">{{ $banner->status ? 'Published' : 'Hidden' }}</span>
                    </div>
                    <div class="banner-card-body">
                        <div class="banner-fields">
                            <div><label for="banner-title-{{ $index }}">Title</label><input id="banner-title-{{ $index }}" type="text" name="banners[{{ $index }}][title]" class="form-control" value="{{ $banner->title }}" placeholder="Summer collection"></div>
                            <div><label for="banner-link-{{ $index }}">Destination link</label><input id="banner-link-{{ $index }}" type="url" name="banners[{{ $index }}][link]" class="form-control" value="{{ $banner->link }}" placeholder="https://example.com/collection"></div>
                            <div><label for="banner-image-{{ $index }}">Replace image</label><input id="banner-image-{{ $index }}" type="file" name="banners[{{ $index }}][image]" class="form-control image-input" accept="image/*"><div class="form-text">Wide images work best. Leave empty to keep the current image.</div></div>
                        </div>
                        <div class="banner-preview-wrap">
                            <div class="preview-label">Image preview</div>
                            <div class="banner-preview">
                                @if ($banner->image)<img class="banner-image" src="{{ asset('storage/banners/' . $banner->image) }}" alt="Banner preview">
                                @else<img class="banner-image d-none" alt="Banner preview"><div class="preview-empty"><i class="bi bi-image"></i><span>Choose an image to preview</span></div>@endif
                            </div>
                            <div class="banner-options">
                                <div class="form-check form-switch"><input id="banner-status-{{ $index }}" class="form-check-input status-input" type="checkbox" name="banners[{{ $index }}][status]" value="1" {{ $banner->status ? 'checked' : '' }}><label class="form-check-label" for="banner-status-{{ $index }}">Visible in shop</label></div>
                                <button type="button" class="btn btn-sm btn-outline-danger remove-banner"><i class="bi bi-trash3 me-1"></i>Remove</button>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="banner-actions"><span class="save-hint">Changes take effect after saving.</span><button type="button" class="btn btn-outline-primary" id="addBanner"><i class="bi bi-plus-lg me-1"></i>Add banner</button></div>
        <div class="banner-savebar"><span class="save-hint"><i class="bi bi-info-circle me-1"></i>Remember to save your banner changes.</span><button type="submit" class="btn btn-primary px-4"><i class="bi bi-check2 me-1"></i>{{ __('messages.save') }}</button></div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('bannerContainer');
    const count = document.getElementById('bannerCount');
    let nextIndex = {{ $banners->count() }};
    const refresh = () => {
        const cards = [...container.querySelectorAll('.banner-card:not([hidden])')];
        count.textContent = cards.length;
        cards.forEach((card, i) => {
            card.querySelector('.banner-number').textContent = String(i + 1).padStart(2, '0');
            card.querySelector('.banner-label').textContent = `Banner ${i + 1}`;
        });
    };
    document.getElementById('addBanner').addEventListener('click', function () {
        const i = nextIndex++;
        const card = document.createElement('article');
        card.className = 'banner-card';
        card.dataset.index = i;
        card.innerHTML = `
            <input type="hidden" name="banners[${i}][id]" value="">
            <input type="hidden" name="banners[${i}][_delete]" value="0" class="delete-flag">
            <div class="banner-card-head"><span class="banner-number"></span><span class="banner-label"></span><span class="banner-state">Published</span></div>
            <div class="banner-card-body"><div class="banner-fields">
                <div><label for="banner-title-${i}">Title</label><input id="banner-title-${i}" type="text" name="banners[${i}][title]" class="form-control" placeholder="Summer collection"></div>
                <div><label for="banner-link-${i}">Destination link</label><input id="banner-link-${i}" type="url" name="banners[${i}][link]" class="form-control" placeholder="https://example.com/collection"></div>
                <div><label for="banner-image-${i}">Banner image</label><input id="banner-image-${i}" type="file" name="banners[${i}][image]" class="form-control image-input" accept="image/*"><div class="form-text">Wide images work best.</div></div>
            </div><div class="banner-preview-wrap"><div class="preview-label">Image preview</div><div class="banner-preview"><img class="banner-image d-none" alt="Banner preview"><div class="preview-empty"><i class="bi bi-image"></i><span>Choose an image to preview</span></div></div>
            <div class="banner-options"><div class="form-check form-switch"><input id="banner-status-${i}" class="form-check-input status-input" type="checkbox" name="banners[${i}][status]" value="1" checked><label class="form-check-label" for="banner-status-${i}">Visible in shop</label></div><button type="button" class="btn btn-sm btn-outline-danger remove-banner"><i class="bi bi-trash3 me-1"></i>Remove</button></div></div></div>`;
        container.appendChild(card);
        refresh();
        card.querySelector('input[type="text"]').focus();
    });
    container.addEventListener('change', function (event) {
        if (event.target.matches('.image-input')) {
            const file = event.target.files && event.target.files[0];
            const card = event.target.closest('.banner-card');
            const img = card.querySelector('.banner-image');
            const empty = card.querySelector('.preview-empty');
            if (!file) return;
            const reader = new FileReader();
            reader.onload = e => { img.src = e.target.result; img.classList.remove('d-none'); if (empty) empty.hidden = true; };
            reader.readAsDataURL(file);
        }
        if (event.target.matches('.status-input')) event.target.closest('.banner-card').querySelector('.banner-state').textContent = event.target.checked ? 'Published' : 'Hidden';
    });
    container.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-banner');
        if (!button) return;
        const card = button.closest('.banner-card');
        const deleteInput = card.querySelector('.delete-flag');
        if (card.querySelector('input[name$="[id]"]').value) { deleteInput.value = '1'; card.hidden = true; }
        else card.remove();
        refresh();
    });
    refresh();
});
</script>
@endpush
