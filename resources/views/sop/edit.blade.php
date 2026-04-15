@extends('layouts.app')

@section('title', 'Edit SOP Elektrik')
@section('topbar-title', 'SOP Elektrik')

@section('content')

<div class="page-header">
    <h1 class="page-title">Edit SOP Elektrik</h1>
    <div class="breadcrumb">
        <i class="fas fa-house" style="font-size:11px;"></i>
        <a href="{{ url('/dashboard') }}">Dashboard</a>
        <span class="sep">/</span>
        <a href="{{ url('/sop') }}">SOP Elektrik</a>
        <span class="sep">/</span>
        <span class="current">Edit</span>
    </div>
</div>

<hr class="divider">

@if($errors->any())
<div class="alert alert-error">
    <i class="fas fa-circle-exclamation"></i>
    <div>
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
</div>
@endif

@if(session('success'))
<div class="alert alert-success">
    <i class="fas fa-circle-check"></i> {{ session('success') }}
</div>
@endif

<div style="display:grid; grid-template-columns: 2fr 1fr; gap:20px;">

    <div class="card">
        <div style="margin-bottom:20px; padding-bottom:14px; border-bottom:1px solid rgba(255,255,255,0.07);">
            <span class="section-title">Edit Informasi Dokumen</span>
        </div>

        <form action="{{ route('sop.update', $sop->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Judul Dokumen <span style="color:#e74c3c;">*</span></label>
                <input type="text" name="judul" class="form-control"
                    placeholder="Contoh: Panduan Pemeriksaan Kabel Listrik"
                    value="{{ old('judul', $sop->judul) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control"
                    placeholder="Deskripsi singkat dokumen SOP...">{{ old('deskripsi', $sop->deskripsi) }}</textarea>
            </div>

            <!-- File saat ini -->
            <div class="form-group">
                <label class="form-label">File Saat Ini</label>
                <div style="display:flex; align-items:center; gap:10px; padding:10px 14px; background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.08); border-radius:8px;">
                    <i class="fas fa-file-pdf" style="color:#e74c3c; font-size:20px;"></i>
                    <div>
                        <div style="color:rgba(255,255,255,0.8); font-size:13.5px;">{{ $sop->file_asli }}</div>
                        <div style="font-size:12px; color:rgba(255,255,255,0.35);">File aktif</div>
                    </div>
                    <a href="{{ route('file.show', $sop->file) }}" target="_blank" style="margin-left:auto;" class="btn btn-edit">
                        <i class="fas fa-eye"></i> Lihat
                    </a>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Ganti File (Opsional)</label>
                <input type="file" name="file" class="form-file" accept=".pdf,.doc,.docx">
                <div style="font-size:12px; color:rgba(255,255,255,0.3); margin-top:6px;">
                    <i class="fas fa-info-circle"></i> Kosongkan jika tidak ingin mengganti file
                </div>
            </div>

            <div style="display:flex; gap:10px; margin-top:24px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-floppy-disk"></i> Update Dokumen
                </button>
                <a href="{{ url('/sop') }}" class="btn btn-secondary">
                    <i class="fas fa-xmark"></i> Batal
                </a>
            </div>
        </form>
    </div>

    <!-- Info panel -->
    <div>
        <div class="card" style="margin-bottom:16px;">
            <div style="margin-bottom:14px; padding-bottom:12px; border-bottom:1px solid rgba(255,255,255,0.07);">
                <span class="section-title" style="font-size:15px;">Info Dokumen</span>
            </div>
            <div style="font-size:13px; color:rgba(255,255,255,0.5); line-height:1.8;">
                <div>ID: <span style="color:rgba(255,255,255,0.75);">#{{ $sop->id }}</span></div>
                <div>Dibuat: <span style="color:rgba(255,255,255,0.75);">{{ $sop->created_at->format('d M Y') }}</span></div>
                <div>Diperbarui: <span style="color:rgba(255,255,255,0.75);">{{ $sop->updated_at->format('d M Y') }}</span></div>
            </div>
        </div>

        <div class="card" style="background:rgba(231,76,60,0.07); border-color:rgba(231,76,60,0.2);">
            <div style="font-size:13px; color:rgba(255,255,255,0.5); line-height:1.6;">
                <i class="fas fa-triangle-exclamation" style="color:#e74c3c;"></i>
                Perubahan yang disimpan akan segera berlaku dan menimpa data lama.
            </div>
        </div>
    </div>

</div>

@endsection
