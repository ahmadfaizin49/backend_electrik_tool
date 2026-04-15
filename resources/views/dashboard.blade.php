@extends('layouts.app')

@section('title', 'Dashboard')
@section('topbar-title', 'Admin')

@section('content')

<div class="page-header">
    <h1 class="page-title">Dashboard</h1>
    <div class="breadcrumb">
        <i class="fas fa-house" style="font-size:11px;"></i>
        <a href="{{ url('/dashboard') }}">Dashboard</a>
        <span class="sep">/</span>
    </div>
</div>

<hr class="divider">

@if(session('success'))
<div class="alert alert-success">
    <i class="fas fa-circle-check"></i> {{ session('success') }}
</div>
@endif

<!-- Ringkasan Dokumen -->
<div class="section-header">
    <span class="section-title">Ringkasan Dokumen</span>
</div>

<div style="display:grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 28px;">

    <!-- Card SOP Elektrik -->
    <div class="stat-card blue">
        <div class="stat-icon"><i class="fas fa-file-pen"></i></div>
        <div>
            <div class="stat-number">{{ $sopCount }}</div>
            <div class="stat-label">Dokumen SOP Elektrik</div>
        </div>
    </div>

    <!-- Card Standar PUIL -->
    <div class="stat-card purple">
        <div class="stat-icon"><i class="fas fa-clipboard-list"></i></div>
        <div>
            <div class="stat-number">{{ $puilCount }}</div>
            <div class="stat-label">Dokumen Standar PUIL</div>
        </div>
    </div>

    <!-- Card Instruksi Manager -->
    <div class="stat-card pink">
        <div class="stat-icon"><i class="fas fa-lock"></i></div>
        <div>
            <div class="stat-number">{{ $managerCount }}</div>
            <div class="stat-label">Dokumen Instruksi Manager</div>
        </div>
    </div>

</div>

<!-- Aktivitas Terbaru -->
<div class="card">
    <div class="section-header" style="margin-bottom: 0; padding-bottom: 14px; border-bottom: 1px solid rgba(255,255,255,0.07);">
        <span class="section-title">Dokumen Terbaru</span>
    </div>

    <div class="table-wrapper">
        <table class="mro-table">
            <thead>
                <tr>
                    <th>Dokumen</th>
                    <th>File</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentDocs as $item)
                <tr>
                    <td>
                        <div class="doc-info">
                            <div class="doc-type-badge {{ $item['color'] }}">
                                {{ $item['type'] }}
                            </div>
                            <div>
                                <div class="doc-title">{{ $item['judul'] }}</div>
                                <div class="doc-subtitle">{{ $item['created_at']->format('d M Y, H:i') }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <a href="{{ route('file.show', $item['file']) }}" target="_blank" class="file-badge">
                            <i class="fas fa-file-pdf" style="color:#e74c3c;"></i>
                            {{ $item['file_asli'] }}
                        </a>
                    </td>
                    <td style="color:rgba(255,255,255,0.4); font-size:12px;">
                        {{ $item['created_at']->diffForHumans() }}
                    </td>
                    <td>
                        <div style="display:flex; gap:6px;">
                            <a href="{{ $item['edit_url'] }}" class="btn btn-edit">
                                <i class="fas fa-pen-to-square"></i> Edit
                            </a>
                            <form action="{{ $item['delete_url'] }}" method="POST" style="display:inline;"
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
                    <td colspan="4" style="text-align:center; padding:40px; color:rgba(255,255,255,0.3);">
                        <i class="fas fa-folder-open" style="font-size:32px; margin-bottom:10px; display:block;"></i>
                        Belum ada dokumen
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-info">
        Menampilkan {{ $recentDocs->count() }} dokumen terbaru
    </div>
</div>

@endsection
