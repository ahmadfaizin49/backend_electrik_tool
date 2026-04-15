@extends('layouts.app')

@section('title', 'Tambah SOP Elektrik')
@section('topbar-title', 'SOP Elektrik')

@section('content')

<div class="page-header">
    <h1 class="page-title">Tambah SOP Elektrik</h1>
    <div class="breadcrumb">
        <i class="fas fa-house" style="font-size:11px;"></i>
        <a href="{{ url('/dashboard') }}">Dashboard</a>
        <span class="sep">/</span>
        <a href="{{ url('/sop') }}">SOP Elektrik</a>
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

    <!-- Form utama -->
    <div class="card">
        <div style="margin-bottom:20px; padding-bottom:14px; border-bottom:1px solid rgba(255,255,255,0.07);">
            <span class="section-title">Informasi Dokumen</span>
        </div>

        <form action="{{ url('/sop') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label class="form-label">Judul Dokumen <span style="color:#e74c3c;">*</span></label>
                <input type="text" name="judul" class="form-control"
                    placeholder="Contoh: Panduan Pemeriksaan Kabel Listrik"
                    value="{{ old('judul') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control"
                    placeholder="Deskripsi singkat dokumen SOP...">{{ old('deskripsi') }}</textarea>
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
                <a href="{{ url('/sop') }}" class="btn btn-secondary">
                    <i class="fas fa-xmark"></i> Batal
                </a>
            </div>
        </form>
    </div>

    <!-- Panel info -->
    <div>
        <div class="card" style="margin-bottom:16px;">
            <div style="margin-bottom:14px; padding-bottom:12px; border-bottom:1px solid rgba(255,255,255,0.07);">
                <span class="section-title" style="font-size:15px;">Panduan Upload</span>
            </div>
            <ul style="list-style:none; padding:0; margin:0;">
                <li style="display:flex; gap:8px; align-items:flex-start; margin-bottom:10px; font-size:13px; color:rgba(255,255,255,0.55);">
                    <i class="fas fa-check-circle" style="color:#27ae60; margin-top:2px; flex-shrink:0;"></i>
                    Judul harus jelas dan deskriptif
                </li>
                <li style="display:flex; gap:8px; align-items:flex-start; margin-bottom:10px; font-size:13px; color:rgba(255,255,255,0.55);">
                    <i class="fas fa-check-circle" style="color:#27ae60; margin-top:2px; flex-shrink:0;"></i>
                    File dalam format PDF direkomendasikan
                </li>
                <li style="display:flex; gap:8px; align-items:flex-start; margin-bottom:10px; font-size:13px; color:rgba(255,255,255,0.55);">
                    <i class="fas fa-check-circle" style="color:#27ae60; margin-top:2px; flex-shrink:0;"></i>
                    Ukuran file maksimal 10MB
                </li>
                <li style="display:flex; gap:8px; align-items:flex-start; font-size:13px; color:rgba(255,255,255,0.55);">
                    <i class="fas fa-check-circle" style="color:#27ae60; margin-top:2px; flex-shrink:0;"></i>
                    Pilih kategori yang sesuai
                </li>
            </ul>
        </div>

        <div class="card" style="background:rgba(79,142,247,0.08); border-color:rgba(79,142,247,0.2);">
            <div style="font-size:13px; color:rgba(255,255,255,0.5); line-height:1.6;">
                <i class="fas fa-circle-info" style="color:#4f8ef7;"></i>
                SOP (Standard Operating Procedure) adalah dokumen yang berisi instruksi langkah demi langkah untuk melaksanakan pekerjaan kelistrikan.
            </div>
        </div>
    </div>

</div>

@endsection
