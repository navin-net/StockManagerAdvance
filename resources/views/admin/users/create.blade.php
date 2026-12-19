@extends('admin.layouts.master')
@section('title', __('messages.add_user'))

@php
    use Illuminate\Support\Facades\Lang;
    $t = fn($key, $fallback) => Lang::has('messages.' . $key) ? __('messages.' . $key) : $fallback;
@endphp

@push('styles')
    <style>
        .au-card { padding: 1.5rem; }
        .au-title { display: flex; align-items: center; gap: .75rem; margin-bottom: 1.25rem; }
        .au-title i { width: 38px; height: 38px; border-radius: 10px; display: grid; place-items: center; background: rgba(var(--brand-rgb), .14); color: var(--brand-text); flex: none; }
        .au-title h2 { font-size: 1.02rem; font-weight: 700; margin: 0; }
        .au-title small { display: block; color: var(--text-muted); font-weight: 500; font-size: .78rem; }

        .au-input { position: relative; }
        .au-input > i { position: absolute; left: .9rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none; z-index: 2; }
        .au-input .form-control, .au-input .form-select { height: 46px; padding-left: 2.6rem; border-radius: 12px; }
        .au-input.has-toggle .form-control { padding-right: 2.8rem; }
        .au-toggle {
            position: absolute; right: .35rem; top: 50%; transform: translateY(-50%);
            width: 36px; height: 36px; border: 0; border-radius: 8px; background: transparent;
            color: var(--text-muted); display: grid; place-items: center; z-index: 3;
        }
        .au-toggle:hover { background: var(--hover-bg, rgba(0,0,0,.05)); color: var(--text-color); }

        .au-aside { position: sticky; top: calc(var(--header-height) + 1rem); }
        .au-note { font-size: .82rem; color: var(--text-muted); line-height: 1.6; margin: 0; }
        .au-note + .au-note { margin-top: .75rem; }
        .au-info {
            display: flex; gap: .75rem; padding: .9rem 1rem; border: 1px solid var(--border-color);
            border-radius: 14px; background: var(--bg-color); color: var(--text-muted); font-size: .82rem; line-height: 1.6;
        }
        .au-info i { color: var(--brand-text); margin-top: .1rem; }

        .au-bar {
            display: flex; justify-content: flex-end; gap: .6rem; flex-wrap: wrap;
            padding: .9rem 1.25rem; border: 1px solid var(--border-color); border-radius: 16px; background: var(--card-bg);
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid">

        {{-- ============ Page header ============ --}}
        <div class="row align-items-center mb-4">
            <div class="col-md-8">
                <h1 class="h3 fw-bold mb-1">{{ $pageTitle }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 small">
                        @foreach ($breadcrumbs as $breadcrumb)
                            @if (!$breadcrumb['active'])
                                <li class="breadcrumb-item">
                                    <a href="{{ $breadcrumb['url'] }}" class="text-decoration-none">{{ $breadcrumb['label'] }}</a>
                                </li>
                            @else
                                <li class="breadcrumb-item active" aria-current="page">{{ $breadcrumb['label'] }}</li>
                            @endif
                        @endforeach
                    </ol>
                </nav>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill"></i><div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>{{ $t('check_fields', 'Please check the highlighted fields.') }}</div>
            </div>
        @endif

        <form method="POST" action="{{ route('users.store') }}" id="userForm">
            @csrf

            <div class="row g-4">

                {{-- ============ Side info ============ --}}
                <div class="col-lg-4">
                    <div class="card au-card au-aside">
                        <div class="au-title">
                            <i class="bi bi-person-plus"></i>
                            <h2>{{ __('messages.user') }}<small>{{ $t('user_create_hint', 'Create a new system user account') }}</small></h2>
                        </div>

                        <div class="au-info">
                            <i class="bi bi-shield-check"></i>
                            <div>
                                <div class="fw-semibold text-body mb-1">{{ $t('access_control', 'Access control') }}</div>
                                <div>{{ $t('access_control_hint', 'Assign the right group so this user gets the permissions they need.') }}</div>
                            </div>
                        </div>

                        <p class="au-note mt-3">
                            <i class="bi bi-info-circle me-1"></i>
                            {{ $t('user_password_note', 'Use a strong password and share it securely with the user.') }}
                        </p>
                    </div>
                </div>

                {{-- ============ Form ============ --}}
                <div class="col-lg-8 d-flex flex-column gap-4">

                    <div class="card au-card">
                        <div class="au-title">
                            <i class="bi bi-person-lines-fill"></i>
                            <h2>{{ $t('account_details', 'Account details') }}<small>{{ $t('account_details_hint', 'Basic information for the new user') }}</small></h2>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-semibold">{{ __('messages.name') }} <span class="text-danger">*</span></label>
                                <div class="au-input">
                                    <i class="bi bi-person"></i>
                                    <input type="text" name="name" id="name"
                                           class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name') }}" placeholder="{{ __('messages.name') }}" required autocomplete="name">
                                </div>
                                @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold">{{ __('messages.email') }} <span class="text-danger">*</span></label>
                                <div class="au-input">
                                    <i class="bi bi-envelope"></i>
                                    <input type="email" name="email" id="email"
                                           class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email') }}" placeholder="name@example.com" required autocomplete="email">
                                </div>
                                @error('email')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="group_id" class="form-label fw-semibold">{{ __('messages.group') }} <span class="text-danger">*</span></label>
                                <div class="au-input">
                                    <i class="bi bi-people"></i>
                                    <select name="group_id" id="group_id" class="form-select @error('group_id') is-invalid @enderror" required>
                                        <option value="">{{ __('messages.select_group') }}</option>
                                        @foreach ($groups as $group)
                                            <option value="{{ $group->id }}" @selected(old('group_id') == $group->id)>{{ $group->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('group_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="card au-card">
                        <div class="au-title">
                            <i class="bi bi-shield-lock"></i>
                            <h2>{{ $t('security', 'Security') }}<small>{{ $t('security_hint', 'Set a password for this account') }}</small></h2>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label fw-semibold">{{ __('messages.password') }} <span class="text-danger">*</span></label>
                                <div class="au-input has-toggle">
                                    <i class="bi bi-lock"></i>
                                    <input type="password" name="password" id="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           placeholder="{{ __('messages.password') }}" required autocomplete="new-password" minlength="8">
                                    <button type="button" class="au-toggle" data-toggle-password="password" aria-label="{{ $t('show_password', 'Show password') }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text">{{ $t('password_min', 'Use at least 8 characters.') }}</div>
                            </div>

                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label fw-semibold">{{ __('messages.confirm_password') }} <span class="text-danger">*</span></label>
                                <div class="au-input has-toggle">
                                    <i class="bi bi-lock-fill"></i>
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                           class="form-control @error('password_confirmation') is-invalid @enderror"
                                           placeholder="{{ __('messages.confirm_password') }}" required autocomplete="new-password" minlength="8">
                                    <button type="button" class="au-toggle" data-toggle-password="password_confirmation" aria-label="{{ $t('show_password', 'Show password') }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                @error('password_confirmation')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- ============ Actions ============ --}}
                    <div class="au-bar">
                        <a href="{{ route('users.index') }}" class="btn btn-outline-custom">
                            <i class="bi bi-x-circle me-1"></i>{{ __('messages.cancel') }}
                        </a>
                        <button type="submit" class="btn btn-primary px-4" id="saveBtn">
                            <i class="bi bi-check2 me-1"></i>{{ __('messages.submit') }}
                        </button>
                    </div>

                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const input = document.getElementById(this.dataset.togglePassword);
                    if (!input) return;
                    const show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    const icon = this.querySelector('i');
                    icon.classList.toggle('bi-eye', !show);
                    icon.classList.toggle('bi-eye-slash', show);
                    this.setAttribute('aria-label', show ? @json($t('hide_password', 'Hide password')) : @json($t('show_password', 'Show password')));
                });
            });

            const form = document.getElementById('userForm');
            form.addEventListener('submit', function () {
                if (!form.checkValidity()) return;
                const btn = document.getElementById('saveBtn');
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' + @json($t('saving', 'Saving...'));
            });
        })();
    </script>
@endpush
