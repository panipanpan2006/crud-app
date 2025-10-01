<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $items = Dosen::query()
            ->withCount('mataKuliahs') // Menghitung jumlah mata kuliah
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dosen.index', compact('items', 'q'));
    }

    public function create()
    {
        return view('dosen.create');
    }

    public function store(Request $request)
    {
        // Validasi Advanced
        $data = $request->validate([
            'nama' => 'required|string|min:3|max:100|regex:/^[a-zA-Z\s]+$/',
            'email' => [
                'required',
                'email:rfc,dns', // Validasi email format RFC dan DNS
                'unique:dosens,email',
                'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'
            ],
        ], [
            'nama.required' => 'Nama dosen wajib diisi.',
            'nama.min' => 'Nama dosen minimal 3 karakter.',
            'nama.regex' => 'Nama hanya boleh berisi huruf dan spasi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'email.regex' => 'Format email harus valid (contoh: user@domain.com).',
        ]);

        Dosen::create($data);
        
        return redirect()->route('dosen.index')->with('ok', 'Dosen berhasil dibuat.');
    }

    public function edit(Dosen $dosen)
    {
        return view('dosen.edit', compact('dosen'));
    }

    public function update(Request $request, Dosen $dosen)
    {
        // Validasi Advanced
        $data = $request->validate([
            'nama' => 'required|string|min:3|max:100|regex:/^[a-zA-Z\s]+$/',
            'email' => [
                'required',
                'email:rfc,dns',
                'unique:dosens,email,' . $dosen->id,
                'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'
            ],
        ], [
            'nama.required' => 'Nama dosen wajib diisi.',
            'nama.min' => 'Nama dosen minimal 3 karakter.',
            'nama.regex' => 'Nama hanya boleh berisi huruf dan spasi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'email.regex' => 'Format email harus valid (contoh: user@domain.com).',
        ]);

        $dosen->update($data);
        
        return redirect()->route('dosen.index')->with('ok', 'Dosen berhasil diubah.');
    }

    public function destroy(Dosen $dosen)
    {
        $dosen->delete();
        return back()->with('ok', 'Dosen berhasil dihapus.');
    }
}