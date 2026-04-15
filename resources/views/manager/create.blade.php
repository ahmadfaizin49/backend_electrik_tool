@extends('layouts.app')

@section('title', 'Tambah Instruksi Manager')
@section('topbar-title', 'Instruksi Manager')

@section('content')

<div class="page-header">
    <h1 class="page-title">Tambah Instruksi Manager</h1>
    <div class="breadcrumb">
        <i class="fas fa-house" style="font-size:11px;"></i>
        <a href="{{ url('/dashboard') }}">Dashboard</a>
        <span class="sep">/</span>
        <a href="{{ url('/manager') }}">Instruksi Manager</a>
        <span class="sep">/</span>
        <span class="current">Tambah</span>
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

<div style="display:grid; grid-template-columns: 2fr 1fr; gap:20px;">

    <div class="card">
        <div style="margin-bottom:20px; padding-bottom:14px; border-bottom:1px solid rgba(255,255,255,0.07);">
            <span class="section-title">Informasi Dokumen Manager</span>
        </div>

        <form action="{{ url('/manager') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label class="form-label">Judul Dokumen <span style="color:#e74c3c;">*</span></label>
                <input type="text" name="judul" class="form-control"
                    placeholder="Contoh: Standar Manajemen Risiko Kelistrikan"
                    value="{{ old('judul') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control"
                    placeholder="Deskripsi singkat standar manager...">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Upload File PDF <span style="color:#e74c3c;">*</span></label>
                <input type="file" name="file" class="form-file" accept=".pdf,.doc,.docx" required>
                <div style="font-size:12px; color:rgba(255,255,255,0.3); margin-top:6px;">
                    <i class="fas fa-info-circle"></i> Format: PDF, DOC, DOCX. Maks: 10MB
                </div>
            </div>

            <div style="display:flex; gap:10px; margin-top:24px;">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-floppy-disk"></i> Simpan Dokumen
                </button>
                <a href="{{ url('/manager') }}" class="btn btn-secondary">
                    <i class="fas fa-xmark"></i> Batal
                </a>
            </div>
        </form>
    </div>

    <div>
        <div class="card" style="margin-bottom:16px;">
            <div style="margin-bottom:14px; padding-bottom:12px; border-bottom:1px solid rgba(255,255,255,0.07);">
                <span class="section-title" style="font-size:15px;">Panduan Upload</span>
            </div>
            <ul style="list-style:none; padding:0; margin:0;">
                <li style="display:flex; gap:8px; align-items:flex-start; margin-bottom:10px; font-size:13px; color:rgba(255,255,255,0.55);">
                    <i class="fas fa-check-circle" style="color:#e74c8b; margin-top:2px; flex-shrink:0;"></i>
                    Judul harus mencerminkan isi dokumen
                </li>
                <li style="display:flex; gap:8px; align-items:flex-start; margin-bottom:10px; font-size:13px; color:rgba(255,255,255,0.55);">
                    <i class="fas fa-check-circle" style="color:#e74c8b; margin-top:2px; flex-shrink:0;"></i>
                    Pilih jenis standar yang tepat
                </li>
                <li style="display:flex; gap:8px; align-items:flex-start; font-size:13px; color:rgba(255,255,255,0.55);">
                    <i class="fas fa-check-circle" style="color:#e74c8b; margin-top:2px; flex-shrink:0;"></i>
                    Dokumen wajib sudah disetujui manajemen
                </li>
            </ul>
        </div>

        <div class="card" style="background:rgba(231,76,139,0.08); border-color:rgba(231,76,139,0.2);">
            <div style="font-size:13px; color:rgba(255,255,255,0.5); line-height:1.6;">
                <i class="fas fa-circle-info" style="color:#e74c8b;"></i>
                Instruksi Manager adalah kebijakan dan prosedur tingkat manajemen untuk tata kelola operasional kelistrikan.
            </div>
        </div>
    </div>

</div>

@endsection
