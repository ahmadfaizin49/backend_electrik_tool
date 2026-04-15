@extends('layouts.app')

@section('title', 'Standar PUIL')
@section('topbar-title', 'Standar PUIL')

@section('content')

<div class="page-header">
    <h1 class="page-title">Standar PUIL</h1>
    <div class="breadcrumb">
        <i class="fas fa-house" style="font-size:11px;"></i>
        <a href="{{ url('/dashboard') }}">Dashboard</a>
        <span class="sep">/</span>
        <span class="current">Standar PUIL</span>
    </div>
</div>

<hr class="divider">

@if(session('success'))
<div class="alert alert-success">
    <i class="fas fa-circle-check"></i> {{ session('success') }}
</div>
@endif

<div class="card">
    <div class="section-header" style="padding-bottom: 14px; border-bottom: 1px solid rgba(255,255,255,0.07);">
        <span class="section-title">Daftar Standar PUIL</span>
        <a href="{{ url('/puil/create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah PUIL
        </a>
    </div>

    <!-- Search -->
    <div style="padding: 14px 0;">
        <div class="search-box" style="max-width:320px;">
            <i class="fas fa-magnifying-glass" style="color:rgba(255,255,255,0.3); font-size:12px;"></i>
            <input type="text" placeholder="Cari dokumen PUIL...">
        </div>
    </div>

    <div class="table-wrapper">
        <table class="mro-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Judul Dokumen</th>
                    <th>File</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($puils as $index => $puil)
                <tr>
                    <td style="color: rgba(255,255,255,0.4); font-size:12px;">{{ $index + 1 }}</td>
                    <td>
                        <div class="doc-info">
                            <div class="doc-type-badge" style="background:rgba(139,79,247,0.2); color:#8b4ff7; border:1px solid rgba(139,79,247,0.3);">
                                PIL
                            </div>
                            <div>
                                <div class="doc-title">{{ $puil->judul }}</div>
                                @if($puil->deskripsi)
                                <div class="doc-subtitle">{{ Str::limit($puil->deskripsi, 60) }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        <a href="{{ route('file.show', $puil->file) }}" target="_blank" class="file-badge">
                            <i class="fas fa-file-pdf" style="color:#e74c3c;"></i>
                            {{ $puil->file_asli }}
                        </a>
                    </td>
                    <td style="color:rgba(255,255,255,0.4); font-size:12px;">{{ $puil->created_at->format('d M Y') }}</td>
                    <td>
                        <div style="display:flex; gap:6px;">
                            <a href="{{ route('puil.edit', $puil->id) }}" class="btn btn-edit">
                                <i class="fas fa-pen-to-square"></i> Edit
                            </a>
                            <form action="{{ route('puil.destroy', $puil->id) }}" method="POST" style="display:inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus dokumen ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center; padding:40px; color:rgba(255,255,255,0.3);">
                        <i class="fas fa-folder-open" style="font-size:32px; margin-bottom:10px; display:block;"></i>
                        Belum ada dokumen PUIL
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-info">
        Menampilkan {{ $puils->count() }} data
    </div>
</div>

@endsection
