<?php

namespace App\Http\Controllers;

use App\Models\Pembeli;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PembeliController extends Controller
{
    public function index(): View
    {
        return view('pembeli.index', ['data' => Pembeli::withSum('hutang', 'jumlah_kurang')->orderBy('nama')->paginate(25)]);
    }

    public function create(): View
    {
        return view('pembeli.form', ['pembeli' => new Pembeli]);
    }

    public function store(Request $request): RedirectResponse
    {
        Pembeli::create($this->data($request));

        return redirect('/pembeli')->with('hasil', 'Pembeli ditambahkan.');
    }

    public function edit(Pembeli $pembeli): View
    {
        return view('pembeli.form', compact('pembeli'));
    }

    public function update(Request $request, Pembeli $pembeli): RedirectResponse
    {
        $pembeli->update($this->data($request));

        return redirect('/pembeli')->with('hasil', 'Pembeli disimpan.');
    }

    public function destroy(Pembeli $pembeli): RedirectResponse
    {
        if ($pembeli->hutang()->where('jumlah_kurang', '>', 0)->exists()) {
            return back()->with('gagal', "{$pembeli->nama} masih punya utang, jadi belum bisa dihapus.");
        }
        $pembeli->delete();

        return redirect('/pembeli')->with('hasil', "{$pembeli->nama} dihapus. Nota lama tetap tersimpan.");
    }

    private function data(Request $request): array
    {
        return $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'nullable|string|max:255',
            'no_hp' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9 ()-]+$/'],
        ]);
    }
}
