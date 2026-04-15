@extends('layouts.app')

@section('title', 'Edit Standar PUIL')
@section('topbar-title', 'Standar PUIL')

@section('content')

<div class="page-header">
    <h1 class="page-title">Edit Standar PUIL</h1>
    <div class="breadcrumb">
        <i class="fas fa-house" style="font-size:11px;"></i>
        <a href="{{ url('/dashboard') }}">Dashboard</a>
        <span class="sep">/</span>
        <a href="{{ url('/puil') }}">Standar PUIL</a>
        <span class="sep">/</span>
        <span class="current">Edit</span>
    </div>
</div>

<hr class="divider">

@if($errors->any())
<div class="alert alert-error">
    <i class="fas fa-circle-exclamation"></i>
    <div>@foreach($errors->all() as $err)<div>{{ $err }}</div>@endforeach</div>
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
            <span class="section-title">Edit Dokumen PUIL</span>
        </div>

        <form action="{{ route('puil.update', $puil->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Judul Dokumen <span style="color:#e74c3c;">*</span></label>
                <input type="text" name="judul" class="form-control"
                    value="{{ old('judul', $puil->judul) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control">{{ old('deskripsi', $puil->deskripsi) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">File Saat Ini</label>
                <div style="display:flex; align-items:center; gap:10px; padding:10px 14px; background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.08); border-radius:8px;">
                    <i class="fas fa-file-pdf" style="color:#e74c3c; font-size:20px;"></i>
                    <div>
                        <div style="color:rgba(255,255,255,0.8); font-size:13.5px;">{{ $puil->file_asli }}</div>
                        <div style="font-size:12px; color:rgba(255,255,255,0.35);">File aktif</div>
                    </div>
                    <a href="{{ route('file.show', $puil->file) }}" target="_blank" style="margin-left:auto;" class="btn btn-edit">
                        <i class="fas fa-eye"></i> Lihat
                    </a>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Ganti File (Opsional)</label>
                <input type="file" name="file" class="form-file" accept=".pdf,.doc,.docx">
            </div>

            <div style="display:flex; gap:10px; margin-top:24px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-floppy-disk"></i> Update Dokumen
                </button>
                <a href="{{ url('/puil') }}" class="btn btn-secondary">
                    <i class="fas fa-xmark"></i> Batal
                </a>
            </div>
        </form>
    </div>

    <div>
        <div class="card">
            <div style="margin-bottom:14px; padding-bottom:12px; border-bottom:1px solid rgba(255,255,255,0.07);">
                <span class="section-title" style="font-size:15px;">Info Dokumen</span>
            </div>
            <div style="font-size:13px; color:rgba(255,255,255,0.5); line-height:1.8;">
                <div>ID: <span style="color:rgba(255,255,255,0.75);">#{{ $puil->id }}</span></div>
                <div>Dibuat: <span style="color:rgba(255,255,255,0.75);">{{ $puil->created_at->format('d M Y') }}</span></div>
                <div>Diperbarui: <span style="color:rgba(255,255,255,0.75);">{{ $puil->updated_at->format('d M Y') }}</span></div>
            </div>
        </div>
    </div>

</div>

@endsection
