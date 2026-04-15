<?php

namespace App\Http\Controllers;

use App\Models\Sop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SopController extends Controller
{
    public function index()
    {
        $sops = Sop::latest()->get();
        return view('sop.index', compact('sops'));
    }

    public function create()
    {
        return view('sop.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'   => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file'    => 'required|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $file     = $request->file('file');
        $fileAsli = $file->getClientOriginalName();
        $filePath = $file->store('sop', 'public');

        Sop::create([
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file'      => $filePath,
            'file_asli' => $fileAsli,
        ]);

        return redirect()->route('sop.index')->with('success', 'Dokumen SOP berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $sop = Sop::findOrFail($id);
        return view('sop.edit', compact('sop'));
    }

    public function update(Request $request, $id)
    {
        $sop = Sop::findOrFail($id);

        $request->validate([
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file'      => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $data = [
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
        ];

        if ($request->hasFile('file')) {
            // Hapus file lama
            Storage::disk('public')->delete($sop->file);

            $file = $request->file('file');
            $data['file']      = $file->store('sop', 'public');
            $data['file_asli'] = $file->getClientOriginalName();
        }

        $sop->update($data);

        return redirect()->route('sop.index')->with('success', 'Dokumen SOP berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $sop = Sop::findOrFail($id);
        Storage::disk('public')->delete($sop->file);
        $sop->delete();

        return redirect()->route('sop.index')->with('success', 'Dokumen SOP berhasil dihapus.');
    }

    public function apiIndex()
    {
        $sops = Sop::latest()->get()->map(function ($sop) {
            return [
                'id'        => $sop->id,
                'judul'     => $sop->judul,
                'deskripsi' => $sop->deskripsi,
                'file_url'  => $sop->file ? asset('storage/' . $sop->file) : null,
                'file_asli' => $sop->file_asli,
            ];
        });

        return response()->json(['data' => $sops]);
    }
}
