<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function index(): View
    {
        return view('supplier.index', ['data' => Supplier::orderBy('nama_supplier')->paginate(25)]);
    }

    public function create(): View
    {
        return view('supplier.form', ['supplier' => new Supplier]);
    }

    public function store(Request $request): RedirectResponse
    {
        Supplier::create($this->data($request));

        return redirect('/supplier')->with('hasil', 'Supplier ditambahkan.');
    }

    public function edit(Supplier $supplier): View
    {
        return view('supplier.form', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $supplier->update($this->data($request));

        return redirect('/supplier')->with('hasil', 'Supplier disimpan.');
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        $supplier->delete();

        return redirect('/supplier')->with('hasil', "{$supplier->nama_supplier} dihapus.");
    }

    private function data(Request $request): array
    {
        return $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'alamat' => 'nullable|string|max:255',
            'no_hp' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9 ()-]+$/'],
            'catatan' => 'nullable|string|max:2000',
        ]);
    }
}
