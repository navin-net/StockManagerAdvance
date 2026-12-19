@extends('admin.layouts.master')
@section('title', __('messages.suppliers_list'))
@push('styles')
<style>
    #suppliersTable .row-action-toggle,#customersTable .row-action-toggle{width:34px;height:34px;display:inline-grid;place-items:center;padding:0;border:1px solid var(--border-color);border-radius:10px;background:var(--card-bg);color:var(--text-muted);font-size:1.05rem;transition:all .15s ease}
    #suppliersTable .row-action-toggle:hover,#customersTable .row-action-toggle:hover,#suppliersTable .row-action-toggle[aria-expanded="true"],#customersTable .row-action-toggle[aria-expanded="true"]{border-color:var(--brand);background:var(--brand-soft);color:var(--brand-text)}
    #suppliersTable .row-action-menu,#customersTable .row-action-menu{min-width:172px;padding:.4rem;border:1px solid var(--border-color);border-radius:11px;background:var(--card-bg);box-shadow:0 12px 30px rgba(0,0,0,.18)}
    #suppliersTable .row-action-menu .dropdown-item,#customersTable .row-action-menu .dropdown-item{display:flex;align-items:center;padding:.55rem .65rem;border-radius:7px;color:var(--text-color);font-size:.82rem;font-weight:550}
    #suppliersTable .row-action-menu .dropdown-item:hover,#customersTable .row-action-menu .dropdown-item:hover{background:var(--brand-soft);color:var(--brand-text)}
    #suppliersTable .row-action-menu .dropdown-item.text-danger,#customersTable .row-action-menu .dropdown-item.text-danger{color:#e5484d!important}
    #suppliersTable .row-action-menu .dropdown-divider,#customersTable .row-action-menu .dropdown-divider{border-color:var(--border-color)}
</style>
@endpush
@section('content')
    <div class="container-fluid py-4">
        <div class="row align-items-center mb-4">

            <div class="col-md-6">
                <div class="pagetitle">
                    <h1 class="h3 fw-bold mb-2">{{ $pageTitle }}</h1>

                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            @foreach ($breadcrumbs as $breadcrumb)
                                @if (!$breadcrumb['active'])
                                    <li class="breadcrumb-item">
                                        <a href="{{ $breadcrumb['url'] }}" class="text-decoration-none">
                                            {{ $breadcrumb['label'] }}
                                        </a>
                                    </li>
                                @else
                                    <li class="breadcrumb-item active text-muted" aria-current="page">
                                        {{ $breadcrumb['label'] }}
                                    </li>
                                @endif
                            @endforeach
                        </ol>
                    </nav>
                </div>
            </div>

        </div>
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card border-0 shadow-sm rounded-3">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="card-title mb-0 fw-semibold"></h5>
                                <div class="dropdown">
                                    <button class="btn btn-primary btn-sm dropdown-toggle rounded-3" type="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-gear-fill me-1"></i> Actions
                                    </button>
                                    <ul class="dropdown-menu shadow-sm rounded-3">
                                        <li><a class="dropdown-item" href="{{ route('suppliers.create') }}" id="addProductBtn">
                                                <i class="bi bi-plus-circle me-2"></i>{{ __('messages.add') }}</a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item text-danger" href="#" id="bulkDeleteBtn">
                                                <i class="bi bi-trash me-2"></i>{{ __('messages.delete') }}</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div id="alertsContainer" class="mb-4"></div>

                            <div class="table-responsive">
                                <table class="table table-striped table-bordered rounded-3 align-middle" id="suppliersTable">
                                    <thead class="table-primary">
                                    <tr>
                                        <th scope="col" class="py-3"><input type="checkbox" id="selectAll"></th>
                                        <th scope="col" class="py-3">Name</th>
                                        <th scope="col" class="py-3">Group</th>
                                        <th scope="col" class="py-3">Email</th>
                                        <th scope="col" class="py-3">Phone</th>
                                        <th scope="col" class="py-3">City</th>
                                        <th scope="col" class="py-3 text-center">Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            const table = $('#suppliersTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('suppliers.index') }}",
                columns: [{
                    data: 'id',
                    render: data => `<input type="checkbox" class="selectRow" value="${data}">`,
                    orderable: false,
                    searchable: false
                },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'group_name',
                        name: 'group_name'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'phone',
                        name: 'phone'
                    },
                    {
                        data: 'city',
                        name: 'city'
                    },
                    {
                        data: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    }
                ],

                language: {
                    paginate: {
                        previous: '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/></svg>',
                        next: '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/></svg>'
                    },
                    // info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                    lengthMenu: '{{ __('messages.show') }} _MENU_{{ __('messages.entries') }}',
                    search: '{{ __('messages.search') }}',
                    emptyTable: "{{ __('messages.no_data_available') }}",
                    processing: "{{ __('messages.processing') }}",
                    zeroRecords: "{{ __('messages.no_matching_records') }}",
                    infoEmpty: "{{ __('messages.showing_0_to_0_of_0_entries') }}",
                    infoFiltered: "{{ __('messages.filtered_from_total_entries', ['total' => '_MAX_']) }}"
                }
            });

            function showError(xhr) {
                $('#alertsContainer').empty().append($('<div class="alert alert-danger" role="alert">').text(xhr.responseJSON?.message || 'Unable to delete supplier.'));
            }
            function removeSuppliers(url, method, data) {
                $.ajax({url, type: method, data,
                    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'), 'Accept': 'application/json'},
                    success: function(response) {
                        table.ajax.reload(null, false);
                        $('#selectAll').prop('checked', false);
                        $('#alertsContainer').empty().append($('<div class="alert alert-success" role="status">').text(response.success));
                    }, error: showError
                });
            }
            $('#suppliersTable').on('click', '.deleteBillerBtn', function(e) {
                e.preventDefault();
                if (confirm(@json(__('messages.confirm_delete')))) {
                    removeSuppliers(@json(url('/admin/suppliers')) + '/' + $(this).data('id'), 'DELETE', {});
                }
            });
            $('#selectAll').on('change', function() {
                $('#suppliersTable .selectRow').prop('checked', this.checked);
            });
            $('#bulkDeleteBtn').on('click', function(e) {
                e.preventDefault();
                const ids = $('#suppliersTable .selectRow:checked').map(function() { return this.value; }).get();
                if (ids.length && confirm(@json(__('messages.confirm_delete')))) {
                    removeSuppliers(@json(route('suppliers.bulk-delete')), 'POST', {ids});
                }
            });
        });
    </script>
@endpush
