@php
    use Illuminate\Support\Facades\Lang;
    $t = fn($key, $fallback) => Lang::has('messages.' . $key) ? __('messages.' . $key) : $fallback;
@endphp

<style>
    .bu-list-head { display:flex; align-items:center; justify-content:space-between; gap:1rem; margin-bottom:1rem; flex-wrap:wrap; }
    .bu-list-meta { display:flex; align-items:center; gap:.75rem; min-width:0; }
    .bu-list-icon { width:42px; height:42px; border-radius:12px; display:grid; place-items:center; background:rgba(var(--brand-rgb), .14); color:var(--brand-text); flex:none; font-size:1.05rem; }
    .bu-list-title { font-weight:700; margin:0; line-height:1.2; }
    .bu-list-sub { font-size:.8rem; color:var(--text-muted); margin-top:.15rem; }
    .bu-count { display:inline-flex; align-items:center; gap:.35rem; padding:.3rem .7rem; border-radius:999px; background:rgba(var(--brand-rgb), .1); color:var(--brand-text); font-size:.78rem; font-weight:700; white-space:nowrap; }

    .bu-users { display:flex; flex-direction:column; gap:.65rem; }
    .bu-user-row {
        display:flex; align-items:center; justify-content:space-between; gap:1rem;
        padding:.85rem 1rem; border:1px solid var(--border-color); border-radius:14px; background:var(--bg-color);
    }
    .bu-user-main { display:flex; align-items:center; gap:.85rem; min-width:0; }
    .bu-user-avatar {
        width:42px; height:42px; border-radius:12px; display:grid; place-items:center; flex:none;
        background:var(--card-bg); border:1px solid var(--border-color); color:var(--brand-text); font-weight:800; font-size:.9rem;
    }
    .bu-user-name { font-weight:700; line-height:1.25; color:var(--text-color); }
    .bu-user-email { font-size:.8rem; color:var(--text-muted); margin-top:.15rem; word-break:break-word; }
    .bu-user-actions { display:flex; align-items:center; gap:.45rem; flex:none; }
    .bu-icon-btn {
        width:36px; height:36px; border-radius:10px; display:inline-grid; place-items:center;
        border:1px solid var(--border-color); background:var(--card-bg); color:var(--text-muted);
        text-decoration:none; transition:.15s ease;
    }
    .bu-icon-btn:hover { color:var(--brand-text); border-color:rgba(var(--brand-rgb), .35); background:rgba(var(--brand-rgb), .06); }
    .bu-icon-btn.danger:hover { color:#dc3545; border-color:rgba(220,53,69,.35); background:rgba(220,53,69,.06); }

    .bu-empty {
        padding:2rem 1rem; text-align:center; border:1px dashed var(--border-color); border-radius:14px; background:var(--bg-color);
    }
    .bu-empty-icon { width:56px; height:56px; border-radius:16px; display:grid; place-items:center; margin:0 auto .85rem; background:rgba(var(--brand-rgb), .1); color:var(--brand-text); font-size:1.4rem; }
    .bu-empty h6 { font-weight:700; margin-bottom:.25rem; }
    .bu-empty p { color:var(--text-muted); font-size:.85rem; margin:0; }

    @media (max-width: 575.98px) {
        .bu-user-row { align-items:flex-start; flex-direction:column; }
        .bu-user-actions { width:100%; justify-content:flex-end; }
    }
</style>

<div class="bu-list-head">
    <div class="bu-list-meta">
        <div class="bu-list-icon"><i class="bi bi-people"></i></div>
        <div class="min-w-0">
            <p class="bu-list-title">{{ $biller->name }}</p>
            <div class="bu-list-sub">{{ $t('biller_users_subtitle', 'Users who can access this biller account') }}</div>
        </div>
    </div>
    <span class="bu-count">
        <i class="bi bi-person"></i>
        {{ $biller->users->count() }} {{ $biller->users->count() === 1 ? $t('user', 'User') : $t('users', 'Users') }}
    </span>
</div>

@if($biller->users->count())
    <div class="bu-users">
        @foreach($biller->users as $user)
            <div class="bu-user-row">
                <div class="bu-user-main">
                    <div class="bu-user-avatar">{{ mb_strtoupper(mb_substr($user->name ?? 'U', 0, 1)) }}</div>
                    <div class="min-w-0">
                        <div class="bu-user-name">{{ $user->name }}</div>
                        <div class="bu-user-email"><i class="bi bi-envelope me-1"></i>{{ $user->email }}</div>
                    </div>
                </div>
                <div class="bu-user-actions">
                    <a href="{{ route('billers.users.edit', $user->id) }}" class="bu-icon-btn" title="{{ __('messages.edit_user') }}" aria-label="{{ __('messages.edit_user') }}">
                        <i class="bi bi-pencil-square"></i>
                    </a>
                    <button type="button" class="bu-icon-btn danger deleteUserBtn" data-id="{{ $user->id }}" title="{{ __('messages.delete') }}" aria-label="{{ __('messages.delete') }}">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="bu-empty">
        <div class="bu-empty-icon"><i class="bi bi-people"></i></div>
        <h6>{{ __('messages.no_users_found') }}</h6>
        <p>{{ $t('no_users_found_hint', 'Add a user to give this biller account access.') }}</p>
    </div>
@endif
