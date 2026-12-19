@extends('admin.layouts.master')

@section('title', __('messages.list_users'))

@push('styles')
<style>
    #usersTable .row-action-toggle{width:34px;height:34px;display:inline-grid;place-items:center;padding:0;border:1px solid var(--border-color);border-radius:10px;background:var(--card-bg);color:var(--text-muted);font-size:1.05rem;transition:all .15s ease}
    #usersTable .row-action-toggle:hover,#usersTable .row-action-toggle[aria-expanded="true"]{border-color:var(--brand);background:var(--brand-soft);color:var(--brand-text)}
    #usersTable .row-action-menu{min-width:150px;padding:.4rem;border:1px solid var(--border-color);border-radius:11px;background:var(--card-bg);box-shadow:0 12px 30px rgba(0,0,0,.18)}
    #usersTable .row-action-menu .dropdown-item{display:flex;align-items:center;width:100%;padding:.55rem .65rem;border:0;border-radius:7px;background:transparent;color:var(--text-color);font-size:.82rem;font-weight:550;text-align:left}
    #usersTable .row-action-menu .dropdown-item:hover{background:var(--brand-soft);color:var(--brand-text)}
    #usersTable .row-action-menu .dropdown-item.text-danger{color:#e5484d!important}
    #usersTable .row-action-menu .dropdown-divider{border-color:var(--border-color)}
    #editUserModal .modal-dialog{max-width:540px}
    #editUserModal .user-modal-content{overflow:hidden;border:1px solid var(--border-color)!important;border-radius:16px;background:var(--card-bg);color:var(--text-color)}
    #editUserModal .user-modal-head{display:flex;align-items:center;gap:.85rem;padding:1.15rem 1.25rem;border-bottom:1px solid var(--border-color)}
    #editUserModal .user-modal-icon{width:42px;height:42px;display:grid;place-items:center;border-radius:12px;background:var(--brand-soft);color:var(--brand-text);font-size:1.1rem}
    #editUserModal .user-modal-title{margin:0;font-size:1.05rem;font-weight:750}
    #editUserModal .user-modal-subtitle{margin:.15rem 0 0;color:var(--text-muted);font-size:.8rem}
    #editUserModal .modal-body{padding:1.25rem}
    #editUserModal .modal-body .form-label{font-size:.82rem;font-weight:650}
    #editUserModal .modal-body .form-control,#editUserModal .modal-body .form-select{height:46px;border-radius:12px}
    #editUserModal .um-input{position:relative}
    #editUserModal .um-input > i{position:absolute;left:.9rem;top:50%;transform:translateY(-50%);color:var(--text-muted);pointer-events:none;z-index:2}
    #editUserModal .um-input .form-control,#editUserModal .um-input .form-select{padding-left:2.6rem}
    #editUserModal .um-input.has-toggle .form-control{padding-right:2.8rem}
    #editUserModal .um-toggle{position:absolute;right:.35rem;top:50%;transform:translateY(-50%);width:36px;height:36px;border:0;border-radius:8px;background:transparent;color:var(--text-muted);display:grid;place-items:center;z-index:3}
    #editUserModal .um-toggle:hover{background:var(--hover-bg,rgba(0,0,0,.05));color:var(--text-color)}
    #editUserModal .um-divider{margin:.35rem 0;border-color:var(--border-color);opacity:1}
    #editUserModal .um-section-label{font-weight:700;font-size:.9rem;color:var(--text-color)}
    #editUserModal .invalid-feedback:empty{display:none !important}
    #editUserModal .modal-footer{gap:.5rem;padding:0 1.25rem 1.25rem;border:0}
    #editUserModal .modal-footer .btn{min-height:40px;padding:.5rem 1rem;border-radius:9px;font-size:.83rem;font-weight:700}
    #deleteModal .user-delete-content{overflow:hidden;border:1px solid var(--border-color)!important;border-radius:16px;background:var(--card-bg);color:var(--text-color)}
    #deleteModal .user-delete-head{display:flex;align-items:center;gap:.85rem;padding:1.15rem 1.25rem;border-bottom:1px solid var(--border-color)}
    #deleteModal .user-delete-icon{width:42px;height:42px;display:grid;place-items:center;border-radius:12px;background:rgba(229,72,77,.13);color:#e5484d;font-size:1.1rem}
    #deleteModal .user-delete-title{margin:0;font-size:1.05rem;font-weight:750}
    #deleteModal .user-delete-subtitle{margin:.15rem 0 0;color:var(--text-muted);font-size:.8rem}
    #deleteModal .modal-body{padding:1.25rem;color:var(--text-muted)}
    #deleteModal .user-delete-message{padding:.85rem;border:1px solid rgba(229,72,77,.2);border-radius:10px;background:rgba(229,72,77,.06);font-size:.88rem;line-height:1.5}
    #deleteModal .modal-footer{gap:.5rem;padding:0 1.25rem 1.25rem;border:0}
    #deleteModal .modal-footer .btn{min-height:40px;padding:.5rem 1rem;border-radius:9px;font-size:.83rem;font-weight:700}
    #deleteModal .modal-footer form{margin:0}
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
                                        <li><a class="dropdown-item" href="{{ route('users.create') }}">
                                                <i class="bi bi-plus-circle me-2"></i>{{ __('messages.add') }}</a>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item text-danger" href="#" id="bulkDeleteBtn" disabled>
                                                <i class="bi bi-trash me-2"></i>{{ __('messages.delete') }}</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div id="alertsContainer" class="mb-4"></div>

                            <div class="table-responsive">
                                <table class="table table-striped table-bordered rounded-3 align-middle" id="usersTable">
                                    <thead class="table-primary">
                                        <tr>
                                            <th scope="col" class="py-3"><input type="checkbox" id="selectAll"></th>
                                            <th scope="col" class="py-3">{{ __('messages.name') }}</th>
                                            <th scope="col" class="py-3">{{ __('messages.email') }}</th>
                                            <th scope="col" class="py-3">{{ __('messages.group') }}</th>
                                            <th scope="col" class="py-3">{{ __('messages.status') }}</th>
                                            <th scope="col" class="py-3 text-center">{{ __('messages.actions') }}</th>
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


    <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content user-modal-content shadow">
                <form id="editUserForm">
                    @csrf
                    <input type="hidden" id="edit_id" name="id">
                    <div class="modal-header user-modal-head">
                        <span class="user-modal-icon"><i class="bi bi-person-gear"></i></span>
                        <div class="flex-grow-1">
                            <h5 class="user-modal-title">{{ __('messages.edit_user') }}</h5>
                            <p class="user-modal-subtitle">{{ \Illuminate\Support\Facades\Lang::has('messages.edit_user_hint') ? __('messages.edit_user_hint') : 'Update account details and access.' }}</p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="edit_name" class="form-label fw-semibold">{{ __('messages.name') }} <span class="text-danger">*</span></label>
                                <div class="um-input">
                                    <i class="bi bi-person"></i>
                                    <input type="text" class="form-control" name="name" id="edit_name" placeholder="{{ __('messages.name') }}" required>
                                </div>
                                <div class="invalid-feedback d-block" id="edit_name_error"></div>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_email" class="form-label fw-semibold">{{ __('messages.email') }} <span class="text-danger">*</span></label>
                                <div class="um-input">
                                    <i class="bi bi-envelope"></i>
                                    <input type="email" name="email" id="edit_email" class="form-control" placeholder="name@example.com" required>
                                </div>
                                <div class="invalid-feedback d-block" id="edit_email_error"></div>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_group_id" class="form-label fw-semibold">{{ __('messages.group') }} <span class="text-danger">*</span></label>
                                <div class="um-input">
                                    <i class="bi bi-people"></i>
                                    <select class="form-select" name="group_id" id="edit_group_id" required>
                                        <option value="">{{ __('messages.select_group') }}</option>
                                        @foreach ($groups as $group)
                                            <option value="{{ $group->id }}">{{ $group->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="invalid-feedback d-block" id="edit_group_id_error"></div>
                            </div>
                            <div class="col-12"><hr class="um-divider"></div>
                            <div class="col-12">
                                <div class="um-section-label"><i class="bi bi-shield-lock me-1"></i>{{ \Illuminate\Support\Facades\Lang::has('messages.security') ? __('messages.security') : 'Security' }}</div>
                                <div class="text-muted small">{{ \Illuminate\Support\Facades\Lang::has('messages.password_optional_hint') ? __('messages.password_optional_hint') : 'Leave blank to keep the current password.' }}</div>
                            </div>
                            <div class="col-md-6">
                                <label for="password" class="form-label fw-semibold">{{ __('messages.password') }}</label>
                                <div class="um-input has-toggle">
                                    <i class="bi bi-lock"></i>
                                    <input type="password" name="password" id="password" class="form-control" placeholder="{{ __('messages.password') }}" autocomplete="new-password" minlength="8">
                                    <button type="button" class="um-toggle toggle-password" aria-label="Show password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div class="invalid-feedback d-block" id="edit_password_error"></div>
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label fw-semibold">{{ __('messages.confirm_password') }}</label>
                                <div class="um-input has-toggle">
                                    <i class="bi bi-lock-fill"></i>
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="{{ __('messages.confirm_password') }}" autocomplete="new-password" minlength="8">
                                    <button type="button" class="um-toggle toggle-password" aria-label="Show password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div class="invalid-feedback d-block" id="edit_password_confirmation_error"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">{{ __('messages.cancel') }}</button>
                        <button type="submit" class="btn btn-primary" id="updateUserBtn"><i class="bi bi-check2 me-1"></i>{{ \Illuminate\Support\Facades\Lang::has('messages.update_user') ? __('messages.update_user') : 'Update user' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content user-delete-content shadow">
                <div class="modal-header user-delete-head">
                    <span class="user-delete-icon"><i class="bi bi-trash3"></i></span>
                    <div class="flex-grow-1"><h5 class="user-delete-title" id="deleteModalLabel">{{ __('messages.confirm_delete') }}</h5><p class="user-delete-subtitle">This action cannot be undone.</p></div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="user-delete-message">{{ __('messages.delete_confirm') }}</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">{{ __('messages.cancel') }}</button>
                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"><i class="bi bi-trash3 me-1"></i>{{ __('messages.delete') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>



@endsection
@push('scripts')
    <script>
        $(document).ready(function() {

            // TAble
            const table = $('#usersTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('users.index') }}",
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
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'group_name',
                        name: 'group_name'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        render: function(data) {
                            if (data === 1) {
                                return '<span class="badge bg-success">Active</span>';
                            } else {
                                return '<span class="badge bg-danger">Inactive</span>';
                            }
                        }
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





            function clearEditUserErrors() {
                $('#editUserForm .invalid-feedback').text('');
                $('#editUserForm .is-invalid').removeClass('is-invalid');
            }

            function showEditUserErrors(errors) {
                clearEditUserErrors();
                Object.keys(errors || {}).forEach(function (field) {
                    const message = (errors[field] && errors[field][0]) ? errors[field][0] : '';
                    const input = $('#editUserForm [name="' + field + '"]');
                    input.addClass('is-invalid');
                    $('#edit_' + field + '_error').text(message);
                });
            }

            // Edit
            $(document).on('click', '.editUser', function() {
                var id = $(this).data('id');
                clearEditUserErrors();
                $.get("{{ url('admin/users') }}/" + id + "/edit", function(data) {
                    $('#edit_name').val(data.user.name);
                    $('#edit_email').val(data.user.email);
                    $('#edit_group_id').val(data.user.group_id);
                    $('#password').val('');
                    $('#password_confirmation').val('');
                    $('#editUserForm').attr('action', "{{ url('admin/users') }}/" + id);
                    $('#editUserModal').modal('show');
                });
            });

            $('#editUserModal').on('hidden.bs.modal', function () {
                clearEditUserErrors();
                $('#editUserForm')[0].reset();
            });

            // Update User
            $('#editUserForm').submit(function(e) {
                e.preventDefault();
                const form = $(this);
                const id = form.attr('action').split('/').pop();
                const btn = $('#updateUserBtn');
                clearEditUserErrors();
                btn.prop('disabled', true).data('html', btn.html()).html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>{{ \Illuminate\Support\Facades\Lang::has('messages.saving') ? __('messages.saving') : 'Saving...' }}');

                $.ajax({
                    url: "{{ url('admin/users') }}/" + id,
                    method: 'PUT',
                    data: form.serialize(),
                    success: function(response) {
                        $('#editUserModal').modal('hide');
                        table.ajax.reload(null, false);
                        $('#alertsContainer').html(`
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                ${response.success || '{{ \Illuminate\Support\Facades\Lang::has('messages.user_updated_successfully') ? __('messages.user_updated_successfully') : 'User updated successfully.' }}'}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>`);
                    },
                    error: function(xhr) {
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            showEditUserErrors(xhr.responseJSON.errors);
                            return;
                        }
                        const message = (xhr.responseJSON && (xhr.responseJSON.message || xhr.responseJSON.error))
                            ? (xhr.responseJSON.message || xhr.responseJSON.error)
                            : 'An error occurred. Please try again.';
                        $('#alertsContainer').html(`
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                ${message}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>`);
                    },
                    complete: function () {
                        btn.prop('disabled', false).html(btn.data('html'));
                    }
                });
            });


            // Password visibility toggle (edit modal)
            $(document).on('click', '.toggle-password', function () {
                const input = $(this).closest('.um-input, .input-group').find('input');
                const icon = $(this).find('i');
                const show = input.attr('type') === 'password';
                input.attr('type', show ? 'text' : 'password');
                icon.toggleClass('bi-eye', !show).toggleClass('bi-eye-slash', show);
                $(this).attr('aria-label', show ? 'Hide password' : 'Show password');
            });

            // Delete User
            $(document).on('click', '.deleteUser', function() {
                const id = $(this).data('id');
                const deleteUrl = "{{ url('admin/users') }}/" + id;
                $('#deleteForm').attr('action', deleteUrl);
                $('#deleteModal').modal('show');
            });

            $('#deleteForm').on('submit', function(e) {
                e.preventDefault();
                const form = $(this);
                const action = form.attr('action');

                $.ajax({
                    url: action,
                    type: 'DELETE',
                    data: form.serialize(),
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#deleteModal').modal('hide');
                            table.ajax.reload();
                            $('#alertsContainer').html(`
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            ${response.message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'Failed to delete the user. Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        $('#deleteModal').modal('hide'); // close modal if needed
                        $('#alertsContainer').html(`
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        ${errorMessage}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `);
                    }
                });
            });





        });
    </script>
@endpush
