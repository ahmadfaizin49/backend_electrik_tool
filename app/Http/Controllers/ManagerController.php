<?php

namespace App\Http\Controllers;

use App\Models\Manager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ManagerController extends Controller
{
    public function index()
    {
        $managers = Manager::latest()->get();
        return view('manager.index', compact('managers'));
    }

    public function create()
    {
        return view('manager.create');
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
        $filePath = $file->store('manager', 'public');

        Manager::create([
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file'      => $filePath,
            'file_asli' => $fileAsli,
        ]);

        return redirect()->route('manager.index')->with('success', 'Dokumen Manager berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $mgr = Manager::findOrFail($id);
        return view('manager.edit', compact('mgr'));
    }

    public function update(Request $request, $id)
    {
        $mgr = Manager::findOrFail($id);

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
            Storage::disk('public')->delete($mgr->file);
            $file = $request->file('file');
            $data['file']      = $file->store('manager', 'public');
            $data['file_asli'] = $file->getClientOriginalName();
        }

        $mgr->update($data);

        return redirect()->route('manager.index')->with('success', 'Dokumen Manager berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $mgr = Manager::findOrFail($id);
        Storage::disk('public')->delete($mgr->file);
        $mgr->delete();

        return redirect()->route('manager.index')->with('success', 'Dokumen Manager berhasil dihapus.');
    }

    public function apiIndex()
    {
        $managers = Manager::latest()->get()->map(function ($mgr) {
            return [
                'id'        => $mgr->id,
                'judul'     => $mgr->judul,
                'deskripsi' => $mgr->deskripsi,
                'file_url'  => $mgr->file ? asset('storage/' . $mgr->file) : null,
                'file_asli' => $mgr->file_asli,
            ];
        });

        return response()->json(['data' => $managers]);
    }
}
