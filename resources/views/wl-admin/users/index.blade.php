@extends('wl-admin.layouts.app')

@section('title', 'User accounts')

@section('content')
<div class="container-fluid py-4 flight">

    @include('wl-admin.layouts.sessionmessage')

    <header class="page-head mb-4">
        <div class="page-head__main">
            <span class="page-head__icon"><i class='bx bx-group'></i></span>
            <div>
                <h1>User accounts</h1>
                <p>Users with access to the admin panel and their assigned role.</p>
            </div>
        </div>
        <div class="page-head__actions">
            <a href="{{ route('admin.users.create') }}" class="btn btn-sunset"><i class='bx bx-user-plus'></i> Add user</a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-sky"><i class='bx bx-home-alt'></i> Dashboard</a>
        </div>
    </header>

    <section class="panel panel--flush">

        <div class="table-responsive">
            <table class="table board-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-center">ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($users as $user)
                    @php
                        $isYou = auth('admin')->id() === $user->id;
                    @endphp

                    <tr class="{{ $user->role === 'admin' ? 'is-published' : 'is-draft' }}">

                        <td class="text-center serial">{{ $user->id }}</td>

                        <td>
                            <div class="user-cell">
                                <span class="avatar">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                                <span class="title-cell__main">
                                    {{ $user->name }}
                                    @if($isYou)
                                        <span class="you-tag">You</span>
                                    @endif
                                </span>
                            </div>
                        </td>

                        <td><span class="email-text">{{ $user->email }}</span></td>

                        <td>
                            <span class="role-pill {{ $user->role === 'admin' ? 'role-pill--admin' : 'role-pill--user' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>

                        <td class="text-nowrap">{{ $user->created_at->format('d M Y') }}</td>

                        <td class="pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.users.edit', $user->id) }}"
                                   class="icon-btn icon-btn--edit" title="Edit" aria-label="Edit">
                                    <i class='bx bx-edit'></i>
                                </a>

                                @unless($isYou)
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                          data-title="{{ $user->name }}" class="d-inline m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="icon-btn icon-btn--delete js-delete"
                                                title="Delete" aria-label="Delete">
                                            <i class='bx bx-trash'></i>
                                        </button>
                                    </form>
                                @endunless
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="empty-state">
                            <i class='bx bx-group'></i>
                            <div class="empty-state__title">No users found</div>
                            <div class="empty-state__hint">Add a user to give someone access to the admin panel.</div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="panel__footer">
            <div>
                @if($users->total() > 0)
                    Showing <strong>{{ $users->firstItem() }}</strong>–<strong>{{ $users->lastItem() }}</strong>
                    of <strong>{{ $users->total() }}</strong> users
                @else
                    No results
                @endif
            </div>

            @if($users->hasPages())
                <div class="pagination-wrapper">
                    {{ $users->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </section>

</div>
@endsection


@section('styles')
<style>
.flight { color: var(--ink); }
/* Buttons */
        .flight .btn { border-radius: .6rem; font-weight: 600; padding: .55rem 1.1rem; display: inline-flex; align-items: center; justify-content: center; gap: .4rem; }
        .flight .btn i { font-size: 1.15rem; }
        .flight .btn-sm { padding: .35rem .8rem; font-size: .85rem; }
        .flight .btn-sunset { background: var(--sunset); border: 1px solid var(--sunset); color: #fff; }
        .flight .btn-sunset:hover { background: var(--sunset-bright); border-color: var(--sunset-bright); color: var(--navy-deep); box-shadow: 0 8px 18px rgba(156, 96, 55, .3); }
        .flight .btn-outline-sky { background: transparent; border: 1px solid var(--navy-soft); color: var(--navy-soft); }
        .flight .btn-outline-sky:hover { background: var(--navy-soft); color: #fff; }
        .flight .btn-remove { background: transparent; border: 1px solid rgba(214, 69, 69, .5); color: var(--red); }
        .flight .btn-remove:hover { background: var(--red); border-color: var(--red); color: #fff; }
        .flight .btn:focus-visible, .flight .icon-btn:focus-visible, .flight .route-link:focus-visible { outline: 3px solid var(--sky-bright); outline-offset: 2px; }

        /* Page header (inner pages) */
        .page-head {
            position: relative; overflow: hidden;
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;
            padding: 1.25rem 1.5rem 1.25rem 1.75rem; background: #fff;
            border: 1px solid var(--line); border-radius: .9rem;
            box-shadow: 0 6px 18px rgba(45, 56, 43, .07);
        }
        .page-head::before { content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 5px; background: var(--sunset); }
        .page-head__main { display: flex; align-items: center; gap: 1rem; min-width: 0; }
        .page-head__icon {
            width: 52px; height: 52px; flex-shrink: 0; display: grid; place-items: center; border-radius: 50%;
            font-size: 1.6rem; color: var(--sunset-bright); background: var(--navy-deep);
            box-shadow: 0 0 0 4px rgba(156, 96, 55, .18);
        }
        .page-head h1 { font-family: var(--display-font); font-weight: 700; font-size: 1.6rem; margin: 0; color: var(--navy-deep); }
        .page-head p { margin: .15rem 0 0; color: var(--ink-soft); font-size: .92rem; }
        .page-head__actions { display: flex; gap: .6rem; flex-wrap: wrap; }

        /* Panels */
        .panel { position: relative; background: #fff; border: 1px solid var(--line); border-radius: .9rem; padding: 1.25rem 1.4rem; box-shadow: 0 6px 18px rgba(45, 56, 43, .07); }
        .panel--flush { padding: 0; overflow: hidden; }
        .panel__footer {
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;
            padding: .9rem 1.25rem; border-top: 1px dashed rgba(45, 56, 43, .18); color: var(--ink-soft); font-size: .85rem; background: #fff;
        }

        /* Table (departure board) */
        .board-table { --bs-table-bg: transparent; }
        .board-table thead th { background: var(--navy-deep); color: var(--sky-bright); font-family: var(--display-font); font-weight: 600; font-size: .95rem; letter-spacing: .03em; padding: .95rem .75rem; border: 0; white-space: nowrap; }
        .board-table tbody td { padding: .85rem .75rem; border-color: var(--line); font-size: .92rem; }
        .board-table tbody tr { transition: background .2s ease; }
        .board-table tbody tr:hover { background: var(--sky-soft); }
        .board-table tbody tr.is-published td:first-child { box-shadow: inset 4px 0 0 var(--green); }
        .board-table tbody tr.is-draft td:first-child { box-shadow: inset 4px 0 0 var(--sunset); }
        .serial { font-family: var(--mono-font); color: var(--ink-soft); font-size: .82rem !important; }
        .title-cell { min-width: 220px; }
        .title-cell__main { font-weight: 600; color: var(--navy-deep); }
        .title-cell__sub { font-size: .8rem; color: var(--ink-soft); margin-top: .15rem; }

        .status { display: inline-flex; align-items: center; gap: .45rem; padding: .3rem .75rem; border-radius: 999px; font-size: .8rem; font-weight: 700; }
        .status::before { content: ""; width: 8px; height: 8px; border-radius: 50%; background: currentColor; }
        .status--published { background: rgba(61, 122, 74, .12); color: #2f6a3d; }
        .status--draft { background: var(--sunset-soft); color: #8a4f27; }

        .icon-btn { width: 38px; height: 38px; display: inline-grid; place-items: center; border: 0; border-radius: .6rem; font-size: 1.2rem; text-decoration: none; cursor: pointer; transition: transform .15s ease, background .2s ease, color .2s ease; }
        .icon-btn:hover { transform: translateY(-2px); }
        .icon-btn--preview { background: var(--sky-soft); color: var(--sky); }
        .icon-btn--preview:hover { background: var(--sky); color: #fff; }
        .icon-btn--edit { background: var(--sunset-soft); color: #8a4f27; }
        .icon-btn--edit:hover { background: var(--sunset); color: #fff; }
        .icon-btn--delete { background: rgba(214, 69, 69, .12); color: var(--red); }
        .icon-btn--delete:hover { background: var(--red); color: #fff; }
        .icon-btn--disabled { background: #eceff3; color: #aab3bd; cursor: not-allowed; }
        .icon-btn--disabled:hover { transform: none; }

        .empty-state { text-align: center; padding: 3.5rem 1rem !important; color: var(--ink-soft); }
        .empty-state i { font-size: 2.6rem; color: var(--sky); }
        .empty-state__title { font-family: var(--display-font); font-weight: 700; font-size: 1.3rem; color: var(--navy-deep); margin-top: .4rem; }
        .empty-state__hint { font-size: .9rem; }

        /* Pagination (Laravel's bootstrap-5 view prints its own "Showing x to y" text; hide it) */
        .pagination-wrapper p.small { display: none; }
        .flight .pagination { margin: 0; }
        .flight .pagination .page-link { color: var(--navy-soft); border-color: var(--line); border-radius: .5rem; margin: 0 2px; }
        .flight .pagination .page-link:hover { background: var(--sky-soft); border-color: var(--sky); color: var(--navy-deep); }
        .flight .pagination .page-item.active .page-link { background: var(--navy-soft); border-color: var(--navy-soft); color: #fff; }
        .flight .pagination .page-item.disabled .page-link { color: #9aa3a8; }

        @media (max-width: 768px) {
            .pagination-wrapper { width: 100%; overflow-x: auto; }
            .flight .pagination { flex-wrap: nowrap; }
            .panel__footer { flex-direction: column; align-items: flex-start; }
        }

        .slug-text { font-family: var(--mono-font); font-size: .8rem; color: var(--navy-soft); }

        .user-cell { display: flex; align-items: center; gap: .75rem; }
        .avatar { width: 38px; height: 38px; flex-shrink: 0; display: grid; place-items: center; border-radius: 50%; font-family: var(--display-font); font-weight: 700; font-size: 1rem; color: var(--sunset-bright); background: var(--navy-deep); }
        .you-tag { margin-left: .4rem; padding: .1rem .5rem; border-radius: 999px; font-size: .7rem; font-weight: 700; color: var(--navy-soft); background: var(--sky-soft); vertical-align: middle; }
        .email-text { font-family: var(--mono-font); font-size: .8rem; color: var(--navy-soft); word-break: break-all; }
        .role-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .3rem .75rem; border-radius: 999px; font-size: .8rem; font-weight: 700; }
        .role-pill--admin { background: var(--navy-deep); color: var(--sky-bright); }
        .role-pill--user { background: var(--sky-soft); color: var(--navy-soft); }
</style>
@endsection


@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Delete confirmation (SweetAlert is loaded by the layout; .js-delete avoids the layout's generic handler)
    document.querySelectorAll('.js-delete').forEach(function (button) {
        button.addEventListener('click', function () {
            const form = this.closest('form');
            const name = form.getAttribute('data-title') || 'this user';

            Swal.fire({
                title: `Delete "${name}"?`,
                text: 'This user will lose access to the admin panel. This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d64545',
                cancelButtonColor: '#4f6149',
                confirmButtonText: 'Yes, delete it',
                cancelButtonText: 'Cancel'
            }).then(function (result) {
                if (result.isConfirmed) form.submit();
            });
        });
    });
});
</script>
@endsection