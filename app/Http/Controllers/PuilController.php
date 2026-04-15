<?php

namespace App\Http\Controllers;

use App\Models\Puil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PuilController extends Controller
{
    public function index()
    {
        $puils = Puil::latest()->get();
        return view('puil.index', compact('puils'));
    }

    public function create()
    {
        return view('puil.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file'      => 'required|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $file     = $request->file('file');
        $fileAsli = $file->getClientOriginalName();
        $filePath = $file->store('puil', 'public');

        Puil::create([
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file'      => $filePath,
            'file_asli' => $fileAsli,
        ]);

        return redirect()->route('puil.index')->with('success', 'Dokumen PUIL berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $puil = Puil::findOrFail($id);
        return view('puil.edit', compact('puil'));
    }

    public function update(Request $request, $id)
    {
        $puil = Puil::findOrFail($id);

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
            Storage::disk('public')->delete($puil->file);
            $file = $request->file('file');
            $data['file']      = $file->store('puil', 'public');
            $data['file_asli'] = $file->getClientOriginalName();
        }

        $puil->update($data);

        return redirect()->route('puil.index')->with('success', 'Dokumen PUIL berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $puil = Puil::findOrFail($id);
        Storage::disk('public')->delete($puil->file);
        $puil->delete();

        return redirect()->route('puil.index')->with('success', 'Dokumen PUIL berhasil dihapus.');
    }

    public function apiIndex()
    {
        $puils = Puil::latest()->get()->map(function ($puil) {
            return [
                'id'        => $puil->id,
                'judul'     => $puil->judul,
                'deskripsi' => $puil->deskripsi,
                'file_url'  => $puil->file ? asset('storage/' . $puil->file) : null,
                'file_asli' => $puil->file_asli,
            ];
        });

        return response()->json(['data' => $puils]);
    }
}
