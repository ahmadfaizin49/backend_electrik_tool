<?php

namespace App\Http\Controllers;

use App\Models\Manager;
use App\Models\Puil;
use App\Models\Sop;

class DashboardController extends Controller
{
    public function index()
    {
        $sopCount     = Sop::count();
        $puilCount    = Puil::count();
        $managerCount = Manager::count();

        // Gabungkan dokumen terbaru dari ketiga tabel
        $recentDocs = collect()
            ->merge(Sop::latest()->take(5)->get()->map(fn($s) => [
                'type'       => 'SOP',
                'color'      => 'badge-red',
                'judul'      => $s->judul,
                'file_asli'  => $s->file_asli,
                'file'       => $s->file,
                'edit_url'   => route('sop.edit', $s->id),
                'delete_url' => route('sop.destroy', $s->id),
                'created_at' => $s->created_at,
            ]))
            ->merge(Puil::latest()->take(5)->get()->map(fn($p) => [
                'type'       => 'PUIL',
                'color'      => 'badge-purple',
                'judul'      => $p->judul,
                'file_asli'  => $p->file_asli,
                'file'       => $p->file,
                'edit_url'   => route('puil.edit', $p->id),
                'delete_url' => route('puil.destroy', $p->id),
                'created_at' => $p->created_at,
            ]))
            ->merge(Manager::latest()->take(5)->get()->map(fn($m) => [
                'type'       => 'MGR',
                'color'      => 'badge-pink',
                'judul'      => $m->judul,
                'file_asli'  => $m->file_asli,
                'file'       => $m->file,
                'edit_url'   => route('manager.edit', $m->id),
                'delete_url' => route('manager.destroy', $m->id),
                'created_at' => $m->created_at,
            ]))
            ->sortByDesc('created_at')
            ->take(10)
            ->values();

        return view('dashboard', compact('sopCount', 'puilCount', 'managerCount', 'recentDocs'));
    }
}
