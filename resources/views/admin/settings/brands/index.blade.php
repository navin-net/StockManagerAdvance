@extends('admin.layouts.master')

@section('title', __('messages.brands_list'))

@push('styles')
<style>
    .bm {
        --line: var(--border-color);
        --muted: var(--text-muted);
        --accent: var(--brand);
        --accent-soft: var(--brand-soft);
        --accent-text: var(--brand-text);
        --paper: var(--card-bg);
        --wash: var(--bg-color);
    }

    .bm-head { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:flex-end; gap:1rem; margin-bottom:1.25rem }
    .bm-eyebrow { color:var(--muted); font-size:.72rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase }
    .bm-head h1 { font-size:1.55rem; font-weight:800; letter-spacing:-.03em; margin:.25rem 0 .4rem }
    .bm-head .breadcrumb { margin-bottom:0; font-size:.85rem }
    .bm-tools { display:flex; flex-wrap:wrap; align-items:center; gap:.6rem }
    .bm-chip { display:inline-flex; align-items:center; gap:.5rem; padding:.4rem .8rem; border:1px solid var(--line); border-radius:999px; color:var(--muted); font-size:.82rem; background:var(--paper) }
    .bm-chip strong { color:var(--accent-text) }
    .bm-selected { padding:.4rem .8rem; border-radius:999px; background:var(--accent-soft); color:var(--accent-text); font-size:.82rem; font-weight:650 }
    .bm-selected[hidden] { display:none }
    .bm-actions .btn { border-radius:10px; font-weight:650 }

    .bm-card { background:var(--paper); border:1px solid var(--line); border-radius:14px; padding:1rem 1.15rem }
    .bm .table { --bs-table-bg:transparent; --bs-table-color:inherit; --bs-table-hover-bg:var(--wash); --bs-table-hover-color:inherit; --bs-table-border-color:var(--line); margin-bottom:0 }
    .bm .table thead th { color:var(--muted); font-size:.78rem; font-weight:650; white-space:nowrap; border-bottom:1px solid var(--line); background:transparent; padding:.75rem .65rem }
    .bm .table tbody td { padding:.65rem; border-bottom:1px solid var(--line); vertical-align:middle }
    .bm .table tbody tr:last-child td { border-bottom:0 }
    .bm-check { width:38px }
    .bm-thumb { width:44px; height:44px; object-fit:cover; border-radius:9px; border:1px solid var(--line); background:var(--wash); cursor:zoom-in; transition:transform .15s }
    .bm-thumb:hover { transform:scale(1.06) }
    .bm-name { font-weight:650 }
    .bm-code { display:inline-block; padding:.15rem .55rem; border-radius:6px; background:var(--wash); font-family:ui-monospace,SFMono-Regular,Menlo,monospace; font-size:.8rem; color:var(--accent-text) }
    .bm-slug { display:inline-block; padding:.15rem .55rem; border-radius:6px; background:var(--wash); font-family:ui-monospace,SFMono-Regular,Menlo,monospace; font-size:.8rem; color:var(--muted) }
    .bm-desc { max-width:240px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; color:var(--muted); font-size:.85rem }
    .bm .form-check-input:checked { background-color:var(--accent); border-color:var(--accent) }

    .bm .dataTables_wrapper .row:first-child,
    .bm .dt-container .row:first-child { margin-bottom:.75rem }
    .bm .dataTables_filter input,
    .bm .dt-search input,
    .bm .dataTables_length select,
    .bm .dt-length select { background:transparent; color:inherit; border:1px solid var(--line); border-radius:8px; padding:.35rem .65rem }
    .bm .dataTables_filter input:focus,
    .bm .dt-search input:focus { outline:none; border-color:var(--accent); box-shadow:0 0 0 .2rem var(--accent-soft) }
    .bm .dataTables_info,
    .bm .dt-info { color:var(--muted); font-size:.85rem }
    .bm .page-link { background:transparent; color:inherit; border-color:var(--line) }
    .bm .page-item.active .page-link { background:var(--accent); border-color:var(--accent); color:#fff }

    #brandsTable .row-action-toggle { width:34px; height:34px; display:inline-grid; place-items:center; padding:0; border:1px solid var(--line); border-radius:10px; background:var(--paper); color:var(--muted); font-size:1.05rem; transition:all .15s ease }
    #brandsTable .row-action-toggle:hover,
    #brandsTable .row-action-toggle[aria-expanded="true"] { border-color:var(--accent); background:var(--accent-soft); color:var(--accent-text) }
    #brandsTable .row-action-menu { min-width:170px; padding:.4rem; border:1px solid var(--line); border-radius:11px; background:var(--paper); box-shadow:0 12px 30px rgba(0,0,0,.18) }
    #brandsTable .row-action-menu .dropdown-item { display:flex; align-items:center; width:100%; padding:.55rem .65rem; border:0; border-radius:7px; background:transparent; color:var(--text-color); font-size:.82rem; font-weight:550 }
    #brandsTable .row-action-menu .dropdown-item:hover { background:var(--accent-soft); color:var(--accent-text) }
    #brandsTable .row-action-menu .dropdown-item.text-danger { color:#e5484d !important }

    /* Modals follow the same pattern as the user/record modals (values from layout-v2.css) */
    #brandModal .modal-dialog { max-width:620px }
    #brandModal .brand-modal-content,
    #deleteBrandModal .brand-delete-content,
    #bulkDeleteModal .brand-delete-content,
    #imageModal .brand-modal-content { overflow:hidden; border:1px solid var(--border-color) !important; border-radius:16px; background:var(--card-bg); color:var(--text-color) }
    #brandModal .brand-modal-head,
    #deleteBrandModal .brand-delete-head,
    #bulkDeleteModal .brand-delete-head { display:flex; align-items:center; gap:.85rem; padding:1.15rem 1.25rem; border-bottom:1px solid var(--border-color) }
    #brandModal .brand-modal-icon { width:42px; height:42px; display:grid; place-items:center; border-radius:12px; background:var(--brand-soft); color:var(--brand-text); font-size:1.1rem }
    #deleteBrandModal .brand-delete-icon,
    #bulkDeleteModal .brand-delete-icon { width:42px; height:42px; display:grid; place-items:center; border-radius:12px; background:rgba(229,72,77,.13); color:#e5484d; font-size:1.1rem }
    #brandModal .brand-modal-title,
    #deleteBrandModal .brand-delete-title,
    #bulkDeleteModal .brand-delete-title { margin:0; font-size:1.05rem; font-weight:750 }
    #brandModal .brand-modal-subtitle,
    #deleteBrandModal .brand-delete-subtitle,
    #bulkDeleteModal .brand-delete-subtitle { margin:.15rem 0 0; color:var(--text-muted); font-size:.8rem }
    #brandModal .modal-body,
    #deleteBrandModal .modal-body,
    #bulkDeleteModal .modal-body,
    #imageModal .modal-body { padding:1.25rem }
    #brandModal .modal-body .form-label { font-size:.82rem; font-weight:650 }
    #brandModal .modal-body .form-control { min-height:46px; border-radius:12px }
    #brandModal .modal-body textarea.form-control { min-height:90px; resize:vertical }
    #brandModal .bm-input { position:relative }
    #brandModal .bm-input > i { position:absolute; left:.9rem; top:50%; transform:translateY(-50%); color:var(--text-muted); pointer-events:none; z-index:2 }
    #brandModal .bm-input .form-control { padding-left:2.6rem }
    #brandModal .invalid-feedback:empty { display:none !important }
    #brandModal .modal-footer,
    #deleteBrandModal .modal-footer,
    #bulkDeleteModal .modal-footer { gap:.5rem; padding:0 1.25rem 1.25rem; border:0 }
    #brandModal .modal-footer .btn,
    #deleteBrandModal .modal-footer .btn,
    #bulkDeleteModal .modal-footer .btn { min-height:40px; padding:.5rem 1rem; border-radius:9px; font-size:.83rem; font-weight:700 }
    #deleteBrandModal .brand-delete-message,
    #bulkDeleteModal .brand-delete-message { padding:.85rem; border:1px solid rgba(229,72,77,.2); border-radius:10px; background:rgba(229,72,77,.06); font-size:.88rem; line-height:1.5 }
    #deleteBrandModal .modal-footer form,
    #bulkDeleteModal .modal-footer form { margin:0 }
    .bm-auto { border:0; background:transparent; color:var(--brand-text); font-size:.8rem; font-weight:650; padding:0 }
    .bm-auto.is-off { color:var(--text-muted) }
    .bm-hint { margin-top:.35rem; color:var(--text-muted); font-size:.8rem }
    .bm-drop { display:flex; align-items:center; gap:.9rem; padding:.85rem; border:1px dashed var(--border-color); border-radius:12px; background:var(--bg-color); cursor:pointer; transition:border-color .15s,background .15s }
    .bm-drop:hover { border-color:var(--brand); background:var(--brand-soft) }
    .bm-drop img { width:56px; height:56px; flex:none; object-fit:cover; border-radius:10px; border:1px solid var(--border-color); background:var(--card-bg) }
    .bm-drop span { display:block; color:var(--text-muted); font-size:.8rem }
    .bm-drop input { display:none }
</style>
@endpush

@section('content')
<div class="container-fluid py-4 bm">
    <header class="bm-head">
        <div>
            <div class="bm-eyebrow">System settings</div>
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
        <div class="bm-tools">
            <span class="bm-selected" id="selectedChip" hidden></span>
            <div class="dropdown bm-actions">
                <button class="btn btn-primary dropdown-toggle" type="button" id="brandActions" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-gear-fill me-1"></i>{{ __('messages.actions') }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="brandActions">
                    <li><a class="dropdown-item" href="#" id="addBrandBtn"><i class="bi bi-plus-circle me-2"></i>{{ __('messages.add_brand') }}</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="#" id="bulkDeleteBtn"><i class="bi bi-trash me-2"></i>{{ __('messages.delete') }}<span class="badge rounded-pill text-bg-danger ms-1" id="bulkDeleteBadge" hidden></span></a></li>
                </ul>
            </div>
        </div>
    </header>

    <div id="alertsContainer" class="mb-3">
        @if (session('success'))<div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>@endif
        @if (session('error'))<div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>@endif
    </div>

    <section class="bm-card">
        <div class="table-responsive">
            <table id="brandsTable" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th class="bm-check"><input type="checkbox" id="selectAll" class="form-check-input" aria-label="Select all"></th>
                        <th>{{ __('messages.image') }}</th>
                        <th>{{ __('messages.name') }}</th>
                        <th>{{ __('messages.code') }}</th>
                        <th>{{ __('messages.slug') }}</th>
                        <th>{{ __('messages.description') }}</th>
                        <th class="text-center">{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </section>
</div>

{{-- ADD / EDIT BRAND --}}
<div class="modal fade" id="brandModal" tabindex="-1" aria-labelledby="brandModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content brand-modal-content shadow">
            <form id="brandForm" enctype="multipart/form-data" novalidate>
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <input type="hidden" name="id" id="brand_id">
                <div class="modal-header brand-modal-head">
                    <span class="brand-modal-icon"><i class="bi bi-patch-plus"></i></span>
                    <div class="flex-grow-1">
                        <h5 class="brand-modal-title" id="brandModalLabel">{{ __('messages.add_brand') }}</h5>
                        <p class="brand-modal-subtitle">Keep the brand identity and reference details in one place.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label for="name" class="form-label">{{ __('messages.name') }} <span class="text-danger">*</span></label>
                            <div class="bm-input">
                                <i class="bi bi-type"></i>
                                <input type="text" class="form-control" id="name" name="name" maxlength="50" placeholder="{{ __('messages.name') }}" required>
                            </div>
                            <div class="invalid-feedback" data-error="name"></div>
                        </div>
                        <div class="col-md-5">
                            <label for="code" class="form-label">{{ __('messages.code') }}</label>
                            <div class="bm-input">
                                <i class="bi bi-upc-scan"></i>
                                <input type="text" class="form-control" id="code" name="code" maxlength="20" placeholder="{{ __('messages.code') }}">
                            </div>
                            <div class="invalid-feedback" data-error="code"></div>
                        </div>
                        <div class="col-12">
                            <label for="slug" class="form-label d-flex justify-content-between">
                                <span>{{ __('messages.slug') }}</span>
                                <button type="button" class="bm-auto" id="slugAuto"><i class="bi bi-magic me-1"></i><span id="slugAutoLabel">Auto</span></button>
                            </label>
                            <div class="bm-input">
                                <i class="bi bi-link-45deg"></i>
                                <input type="text" class="form-control" id="slug" name="slug" maxlength="55" placeholder="brand-slug">
                            </div>
                            <div class="invalid-feedback" data-error="slug"></div>
                            <div class="bm-hint" id="slugHint">The slug follows the name while you type.</div>
                        </div>
                        <div class="col-12">
                            <label for="image" class="form-label">{{ __('messages.image') }}</label>
                            <label class="bm-drop" for="image">
                                <img id="imagePreview" src="{{ asset('noimage.png') }}" alt="Brand image preview">
                                <span><span class="d-block mb-1"><i class="bi bi-image me-1"></i><strong class="text-body" id="imageLabel">{{ __('messages.image') }}</strong></span>PNG or JPG, up to 1 MB. Leave empty to keep the current image.</span>
                                <input type="file" id="image" name="image" accept="image/*">
                            </label>
                            <div class="invalid-feedback" data-error="image"></div>
                        </div>
                        <div class="col-12">
                            <label for="description" class="form-label">{{ __('messages.description') }}</label>
                            <textarea class="form-control" id="description" name="description" rows="3" maxlength="255"></textarea>
                            <div class="invalid-feedback" data-error="description"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">{{ __('messages.cancel') }}</button>
                    <button type="submit" class="btn btn-primary" id="saveBtn"><i class="bi bi-check2 me-1"></i>{{ __('messages.save') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- DELETE ONE --}}
<div class="modal fade" id="deleteBrandModal" tabindex="-1" aria-labelledby="deleteBrandModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content brand-delete-content shadow">
            <div class="modal-header brand-delete-head">
                <span class="brand-delete-icon"><i class="bi bi-trash3"></i></span>
                <div class="flex-grow-1">
                    <h5 class="brand-delete-title" id="deleteBrandModalLabel">{{ __('messages.confirm_delete') }}</h5>
                    <p class="brand-delete-subtitle">This action cannot be undone.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="brand-delete-message">{{ __('messages.delete_confirm') }}<strong class="d-block mt-1" id="deleteBrandName"></strong></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">{{ __('messages.cancel') }}</button>
                <form id="deleteBrandForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash3 me-1"></i>{{ __('messages.delete') }}</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- DELETE SELECTED --}}
<div class="modal fade" id="bulkDeleteModal" tabindex="-1" aria-labelledby="bulkDeleteLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content brand-delete-content shadow">
            <div class="modal-header brand-delete-head">
                <span class="brand-delete-icon"><i class="bi bi-trash3"></i></span>
                <div class="flex-grow-1">
                    <h5 class="brand-delete-title" id="bulkDeleteLabel">{{ __('messages.confirm_bulk_delete') }}</h5>
                    <p class="brand-delete-subtitle">This action cannot be undone.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="brand-delete-message">You are about to delete <strong id="bulkDeleteCount">0</strong> selected brands.<div class="mt-1">{{ __('messages.delete_confirm') }}</div></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">{{ __('messages.cancel') }}</button>
                <button type="button" class="btn btn-danger" id="confirmBulkDelete"><i class="bi bi-trash3 me-1"></i>{{ __('messages.delete') }}</button>
            </div>
        </div>
    </div>
</div>

{{-- IMAGE VIEWER --}}
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content brand-modal-content shadow">
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Brand image" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const baseUrl = "{{ url('admin/system_settings/brands') }}/";
    const imageBaseUrl = "{{ asset('storage/images') }}/";
    const noImage = "{{ asset('noimage.png') }}";
    const txt = {
        create: @json(__('messages.add_brand')),
        edit: @json(__('messages.edit_brand')),
        save: @json(__('messages.save')),
        update: @json(__('messages.update'))
    };

    const esc = v => String(v ?? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[c]));

    const slugify = value => String(value ?? '')
        .normalize('NFC')
        .toLowerCase()
        .trim()
        .replace(/[^\p{L}\p{M}\p{N}\s_-]/gu, '')
        .replace(/[\s_-]+/g, '-')
        .replace(/^-+|-+$/g, '');

    function showAlert(type, message) {
        $('#alertsContainer').html(`
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${esc(message)}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>`);
    }

    $(function () {
        const table = $('#brandsTable').DataTable({
            pageLength: 10,
            lengthMenu: [[10, 20, 30, 50, -1], [10, 20, 30, 50, "{{ __('messages.all') }}"]],
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: "{{ route('brands.index') }}",
            columns: [
                {
                    data: 'id', name: 'id', orderable: false, searchable: false,
                    render: data => `<input type="checkbox" class="form-check-input rowCheck" value="${esc(data)}">`
                },
                {
                    data: 'image', name: 'image', orderable: false, searchable: false,
                    render: function (data, type) {
                        if (type !== 'display') return data;
                        const src = data ? imageBaseUrl + encodeURIComponent(data) : noImage;
                        return `<img src="${src}" class="bm-thumb image-popup" data-image="${src}" alt="Brand image">`;
                    }
                },
                { data: 'name', name: 'name', render: (d, t) => t === 'display' ? `<span class="bm-name">${esc(d)}</span>` : d },
                { data: 'code', name: 'code', render: (d, t) => t === 'display' && d ? `<span class="bm-code">${esc(d)}</span>` : (d ?? '') },
                { data: 'slug', name: 'slug', render: (d, t) => t === 'display' && d ? `<span class="bm-slug">${esc(d)}</span>` : (d ?? '') },
                { data: 'description', name: 'description', render: (d, t) => t === 'display' ? `<span class="bm-desc" title="${esc(d)}">${esc(d ?? '')}</span>` : (d ?? '') },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
            ],
            drawCallback: function () {
                $('#selectAll').prop('checked', false);
                updateSelected();
            },
            language: {
                paginate: {
                    previous: '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/></svg>',
                    next: '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/></svg>'
                },
                lengthMenu: '{{ __('messages.show') }} _MENU_ {{ __('messages.entries') }}',
                search: '{{ __('messages.search') }}',
                emptyTable: "{{ __('messages.no_data_available') }}",
                processing: "{{ __('messages.processing') }}",
                zeroRecords: "{{ __('messages.no_matching_records') }}",
                infoEmpty: "{{ __('messages.showing_0_to_0_of_0_entries') }}",
                infoFiltered: "{{ __('messages.filtered_from_total_entries', ['total' => '_MAX_']) }}"
            }
        });

        /* ===== SELECTION ===== */
        function updateSelected() {
            const n = $('.rowCheck:checked').length;
            $('#selectedChip').prop('hidden', n === 0).text(n + ' selected');
            $('#bulkDeleteBadge').prop('hidden', n === 0).text(n);
        }
        const selectedIds = () => $('.rowCheck:checked').map(function () { return $(this).val(); }).get();

        $('#selectAll').on('change', function () {
            $('.rowCheck').prop('checked', this.checked);
            updateSelected();
        });
        $('#brandsTable').on('change', '.rowCheck', function () {
            const all = $('.rowCheck').length;
            $('#selectAll').prop('checked', all > 0 && $('.rowCheck:checked').length === all);
            updateSelected();
        });

        /* ===== ADD / EDIT MODAL ===== */
        const $form = $('#brandForm');
        let autoSlug = true;

        function setAuto(on) {
            autoSlug = on;
            $('#slugAuto').toggleClass('is-off', !on);
            $('#slugAutoLabel').text(on ? 'Auto' : 'Manual');
            $('#slugHint').text(on
                ? 'The slug follows the name while you type.'
                : 'Manual. Click Auto to build it from the name again.');
        }

        function clearErrors() {
            $form.find('.is-invalid').removeClass('is-invalid');
            $form.find('[data-error]').text('');
        }

        function setPreview(src, label) {
            $('#imagePreview').attr('src', src);
            if (label) $('#imageLabel').text(label);
        }

        function openModal(mode, data) {
            clearErrors();
            $form[0].reset();
            $('#brand_id').val(data ? data.id : '');
            $('#formMethod').val(mode === 'edit' ? 'PUT' : 'POST');
            $('#brandModalLabel').text(mode === 'edit' ? txt.edit : txt.create);
            $('#saveBtn').html('<i class="bi bi-check2 me-1"></i>' + (mode === 'edit' ? txt.update : txt.save));
            $('#image').val('');

            if (data) {
                $('#name').val(data.name ?? '');
                $('#code').val(data.code ?? '');
                $('#slug').val(data.slug ?? '');
                $('#description').val(data.description ?? '');
                setPreview(data.image ? imageBaseUrl + encodeURIComponent(data.image) : noImage, data.image ? data.image : '{{ __('messages.image') }}');
                setAuto(false);
            } else {
                setPreview(noImage, '{{ __('messages.image') }}');
                setAuto(true);
            }

            bootstrap.Modal.getOrCreateInstance(document.getElementById('brandModal')).show();
            setTimeout(() => $('#name').trigger('focus'), 250);
        }

        $('#name').on('input', function () { if (autoSlug) $('#slug').val(slugify(this.value)); });
        $('#slug').on('input', function () { setAuto(false); });
        $('#slugAuto').on('click', function () {
            setAuto(true);
            $('#slug').val(slugify($('#name').val()));
        });
        $('#image').on('change', function () {
            const file = this.files && this.files[0];
            if (file) {
                setPreview(URL.createObjectURL(file), file.name);
            } else {
                setPreview($('#brand_id').val() ? $('#imagePreview').attr('src') : noImage);
            }
        });

        $('#addBrandBtn').on('click', function (e) { e.preventDefault(); openModal('create'); });

        $(document).on('click', '.editBrandBtn', function (e) {
            e.preventDefault();
            $.get(baseUrl + $(this).data('id') + '/edit')
                .done(data => openModal('edit', data))
                .fail(() => showAlert('danger', 'Could not load the brand. Please try again.'));
        });

        $form.on('submit', function (e) {
            e.preventDefault();
            clearErrors();

            const editing = $('#formMethod').val() === 'PUT';
            const url = editing ? baseUrl + $('#brand_id').val() : "{{ route('brands.store') }}";
            const btn = $('#saveBtn');
            const label = btn.html();
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');

            $.ajax({
                url: url,
                method: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false
            })
            .done(function (response) {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('brandModal')).hide();
                table.ajax.reload(null, false);
                showAlert('success', response.success || (editing ? txt.update : txt.save));
            })
            .fail(function (xhr) {
                const errors = xhr.responseJSON && xhr.responseJSON.errors;
                if (errors) {
                    Object.entries(errors).forEach(([field, messages]) => {
                        $form.find('[name="' + field + '"]').addClass('is-invalid');
                        $form.find('[data-error="' + field + '"]').text(messages[0]).show();
                    });
                } else {
                    showAlert('danger', (xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong.');
                }
            })
            .always(function () { btn.prop('disabled', false).html(label); });
        });

        /* ===== DELETE ONE ===== */
        $(document).on('click', '.deleteBrandBtn', function (e) {
            e.preventDefault();
            const id = $(this).data('id');
            const row = table.row($(this).closest('tr')).data();
            $('#deleteBrandForm').data('id', id);
            $('#deleteBrandName').text(row ? row.name : '');
            bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteBrandModal')).show();
        });

        $('#deleteBrandForm').on('submit', function (e) {
            e.preventDefault();
            const id = $(this).data('id');
            if (!id) return;
            $.ajax({
                url: baseUrl + id,
                type: 'DELETE',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'), 'Accept': 'application/json' },
                data: $(this).serialize()
            })
            .done(function (response) {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteBrandModal')).hide();
                table.ajax.reload(null, false);
                showAlert('success', response.success);
            })
            .fail(function (xhr) {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteBrandModal')).hide();
                showAlert('danger', (xhr.responseJSON && xhr.responseJSON.message) || 'Could not delete the brand.');
            });
        });

        /* ===== BULK DELETE ===== */
        $('#bulkDeleteBtn').on('click', function (e) {
            e.preventDefault();
            const n = selectedIds().length;
            if (!n) return showAlert('danger', 'Please select the brands you want to delete first.');
            $('#bulkDeleteCount').text(n);
            bootstrap.Modal.getOrCreateInstance(document.getElementById('bulkDeleteModal')).show();
        });

        $('#confirmBulkDelete').on('click', function () {
            const ids = selectedIds();
            if (!ids.length) return;
            const btn = $(this);
            btn.prop('disabled', true);
            $.ajax({
                url: "{{ route('brands.bulkDelete') }}",
                type: 'POST',
                data: { ids: ids, _token: "{{ csrf_token() }}" }
            })
            .done(function (response) {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('bulkDeleteModal')).hide();
                table.ajax.reload(null, false);
                showAlert('success', response.success);
            })
            .fail(function (xhr) {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('bulkDeleteModal')).hide();
                showAlert('danger', (xhr.responseJSON && xhr.responseJSON.message) || 'Could not delete the selected brands.');
            })
            .always(function () { btn.prop('disabled', false); });
        });

        /* ===== IMAGE VIEWER ===== */
        $(document).on('click', '.image-popup', function (e) {
            e.preventDefault();
            $('#modalImage').attr('src', $(this).data('image'));
            bootstrap.Modal.getOrCreateInstance(document.getElementById('imageModal')).show();
        });
    });
</script>
@endpush
