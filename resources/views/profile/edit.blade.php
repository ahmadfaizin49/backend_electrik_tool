@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')

<div class="page-header">
    <h1 class="page-title">Edit Profil</h1>
    <div class="breadcrumb">
        <i class="fas fa-house" style="font-size:11px;"></i>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span class="sep">/</span>
        <span class="current">Edit Profil</span>
    </div>
</div>

<hr class="divider">

<div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px; align-items:start;">

    <!-- ── Informasi Akun ── -->
    <div class="card">
        <div style="margin-bottom:20px; padding-bottom:14px; border-bottom:1px solid rgba(255,255,255,0.07);">
            <span class="section-title">Informasi Akun</span>
        </div>

        @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-circle-check"></i> {{ session('success') }}
        </div>
        @endif

        @if($errors->has('name') || $errors->has('email'))
        <div class="alert alert-error">
            <i class="fas fa-circle-exclamation"></i>
            <div>
                @foreach($errors->only(['name','email']) as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <!-- Avatar display -->
            <div style="display:flex; justify-content:center; margin-bottom:24px;">
                <div style="width:80px; height:80px; border-radius:50%;
                            background:linear-gradient(135deg,#6c63ff,#a855f7);
                            display:flex; align-items:center; justify-content:center;
                            font-size:34px;">
                    <i class="fas fa-user-tie" style="color:#fff;"></i>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Nama <span style="color:#e74c3c;">*</span></label>
                <div style="position:relative;">
                    <i class="fas fa-user" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:rgba(255,255,255,0.3);font-size:13px;"></i>
                    <input type="text" name="name" class="form-control" style="padding-left:40px;"
                        value="{{ old('name', $user->name) }}" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Email <span style="color:#e74c3c;">*</span></label>
                <div style="position:relative;">
                    <i class="fas fa-envelope" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:rgba(255,255,255,0.3);font-size:13px;"></i>
                    <input type="email" name="email" class="form-control" style="padding-left:40px;"
                        value="{{ old('email', $user->email) }}" required>
                </div>
            </div>

            <div style="display:flex; gap:10px; margin-top:24px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-floppy-disk"></i> Simpan Perubahan
                </button>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-xmark"></i> Batal
                </a>
            </div>
        </form>
    </div>

    <!-- ── Ubah Password ── -->
    <div class="card">
        <div style="margin-bottom:20px; padding-bottom:14px; border-bottom:1px solid rgba(255,255,255,0.07);">
            <span class="section-title">Ubah Password</span>
        </div>

        @if(session('success_password'))
        <div class="alert alert-success">
            <i class="fas fa-circle-check"></i> {{ session('success_password') }}
        </div>
        @endif

        @if($errors->has('current_password') || $errors->has('password'))
        <div class="alert alert-error">
            <i class="fas fa-circle-exclamation"></i>
            <div>
                @foreach($errors->only(['current_password','password']) as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        </div>
        @endif

        <form method="POST" action="{{ route('profile.password') }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Password Saat Ini <span style="color:#e74c3c;">*</span></label>
                <div style="position:relative;">
                    <i class="fas fa-lock" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:rgba(255,255,255,0.3);font-size:13px;"></i>
                    <input type="password" name="current_password" id="current_password"
                        class="form-control" style="padding-left:40px; padding-right:40px;" required>
                    <button type="button" class="toggle-pw" data-target="current_password">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Password Baru <span style="color:#e74c3c;">*</span></label>
                <div style="position:relative;">
                    <i class="fas fa-lock" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:rgba(255,255,255,0.3);font-size:13px;"></i>
                    <input type="password" name="password" id="new_password"
                        class="form-control" style="padding-left:40px; padding-right:40px;"
                        placeholder="Min. 8 karakter" required>
                    <button type="button" class="toggle-pw" data-target="new_password">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Konfirmasi Password Baru <span style="color:#e74c3c;">*</span></label>
                <div style="position:relative;">
                    <i class="fas fa-lock" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:rgba(255,255,255,0.3);font-size:13px;"></i>
                    <input type="password" name="password_confirmation" id="confirm_password"
                        class="form-control" style="padding-left:40px; padding-right:40px;" required>
                    <button type="button" class="toggle-pw" data-target="confirm_password">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <div style="margin-top:24px;">
                <button type="submit" class="btn btn-success" style="width:100%;">
                    <i class="fas fa-key"></i> Ubah Password
                </button>
            </div>
        </form>
    </div>

</div>

@push('styles')
<style>
    .toggle-pw {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: rgba(255,255,255,0.3);
        font-size: 13px;
        cursor: pointer;
        padding: 0;
        transition: color 0.2s;
    }
    .toggle-pw:hover { color: rgba(255,255,255,0.6); }
</style>
@endpush

@push('scripts')
<script>
    document.querySelectorAll('.toggle-pw').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.target);
            const icon  = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    });
</script>
@endpush

@endsection
