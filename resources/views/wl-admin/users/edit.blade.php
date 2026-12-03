@extends('wl-admin.layouts.app')

@section('title', 'Edit user')

@section('content')
<div class="container-fluid py-4 flight">

    @include('wl-admin.layouts.sessionmessage')

    <header class="page-head mb-4">
        <div class="page-head__main">
            <span class="page-head__icon"><i class='bx bx-user-check'></i></span>
            <div>
                <h1>Edit user</h1>
                <p>Update user details or reset the password.</p>
            </div>
        </div>
        <div class="page-head__actions">
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-sky"><i class='bx bx-arrow-back'></i> Back to users</a>
        </div>
    </header>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- ===================== ACCOUNT ===================== --}}
        <section class="panel mb-4">
            <div class="form-section">
                <span class="form-section__icon"><i class='bx bx-user'></i></span>
                <h2>Account details</h2>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name" class="field-label">Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required autocomplete="off"
                           class="form-control form-field @error('name') is-invalid @enderror">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="email" class="field-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="off"
                           class="form-control form-field @error('email') is-invalid @enderror">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </section>

        {{-- ===================== PASSWORD ===================== --}}
        <section class="panel mb-4">
            <div class="form-section">
                <span class="form-section__icon"><i class='bx bx-lock-alt'></i></span>
                <h2>Password</h2>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="password" class="field-label">New password</label>
                    <div class="input-group">
                        <input type="password" id="password" name="password" autocomplete="new-password"
                               class="form-control form-field @error('password') is-invalid @enderror">
                        <button type="button" class="pw-toggle" data-toggle-password="password" aria-label="Show password">
                            <i class='bx bx-show'></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <div class="form-hint">Leave blank to keep the current password.</div>
                </div>

                <div class="col-md-6">
                    <label for="password_confirmation" class="field-label">Confirm new password</label>
                    <div class="input-group">
                        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"
                               class="form-control form-field">
                        <button type="button" class="pw-toggle" data-toggle-password="password_confirmation" aria-label="Show password">
                            <i class='bx bx-show'></i>
                        </button>
                    </div>
                    <div id="match-msg" class="match-msg" aria-live="polite"></div>
                </div>
            </div>
        </section>

        {{-- ===================== SAVE ===================== --}}
        <section class="panel">
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-sky">Cancel</a>
                <button type="submit" class="btn btn-sunset px-4"><i class='bx bx-save'></i> Save changes</button>
            </div>
        </section>

    </form>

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

        /* Forms */
        .form-section { display: flex; align-items: center; gap: .7rem; margin: 0 0 1.1rem; }
        .form-section__icon { width: 34px; height: 34px; display: grid; place-items: center; border-radius: 50%; font-size: 1.15rem; color: var(--navy-soft); background: var(--sky-soft); }
        .form-section h2 { font-family: var(--display-font); font-size: 1.2rem; font-weight: 700; margin: 0; color: var(--navy-deep); }
        .form-section__hint { margin-left: auto; font-size: .82rem; color: var(--ink-soft); }

        .field-label { font-weight: 700; font-size: .85rem; color: var(--navy-soft); margin-bottom: .35rem; }
        .flight .form-field { min-height: 44px; border: 1px solid rgba(45, 56, 43, .22); border-radius: .6rem; background-color: #fff; }
        .flight textarea.form-field { min-height: 0; }
        .flight input[type="file"].form-field { padding: .55rem .75rem; }
        .flight .form-field:focus { border-color: var(--sunset); box-shadow: 0 0 0 .22rem rgba(156, 96, 55, .2); }
        .flight .form-field.is-invalid { border-color: var(--red); background-image: none; }
        .form-hint { font-size: .8rem; color: var(--ink-soft); margin-top: .3rem; }
        .form-hint strong { font-family: var(--mono-font); font-size: .78rem; color: var(--navy-soft); }

        .counter { font-weight: 600; font-size: .78rem; color: var(--ink-soft); font-family: var(--mono-font); }
        .counter--warning { color: #b0701f; }
        .counter--danger { color: var(--red); }
        .invalid-feedback-live { display: block; font-size: .8rem; color: var(--red); margin-top: .25rem; min-height: 1.1rem; }


        .form-actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; }
        .form-actions__status { display: flex; align-items: center; gap: .75rem; }
        .form-actions__status .form-field { width: 190px; }

        
        @media (max-width: 768px) {
            .form-actions__status .form-field { width: 100%; }
        }

        /* password field with show / hide button */
        .flight .input-group > .form-field { border-radius: .6rem 0 0 .6rem; }
        .flight .input-group > .form-field:focus { z-index: 3; }
        .pw-toggle { display: grid; place-items: center; width: 46px; border: 1px solid rgba(45, 56, 43, .22); border-left: 0; border-radius: 0 .6rem .6rem 0; background: #fff; color: var(--ink-soft); font-size: 1.25rem; }
        .pw-toggle:hover { color: var(--navy-deep); background: var(--sky-soft); }
        .pw-toggle:focus-visible { outline: 3px solid var(--sky-bright); outline-offset: 2px; }
        .match-msg { font-size: .8rem; min-height: 1.1rem; margin-top: .3rem; color: var(--red); }
</style>
@endsection


@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Show / hide password buttons
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const input = document.getElementById(this.getAttribute('data-toggle-password'));
            const icon  = this.querySelector('i');
            if (!input) return;

            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            icon.className = show ? 'bx bx-hide' : 'bx bx-show';
            this.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });
    });

    // Live "passwords match" hint
    const pw      = document.getElementById('password');
    const confirm = document.getElementById('password_confirmation');
    const msg     = document.getElementById('match-msg');

    if (pw && confirm && msg) {
        function check() {
            msg.textContent = (confirm.value && pw.value !== confirm.value) ? "Passwords don't match yet." : '';
        }
        pw.addEventListener('input', check);
        confirm.addEventListener('input', check);
    }
});
</script>
@endsection