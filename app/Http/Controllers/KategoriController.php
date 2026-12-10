<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    // Index + filter nama & kode (filter lewat query string ?nama=&kode=)
    public function index(Request $request)
    {
        $kategoris = Kategori::query()
            ->withCount('masterItems')
            ->when($request->nama, fn ($q, $v) => $q->where('nama', 'LIKE', '%'.$v.'%'))
            ->when($request->kode, fn ($q, $v) => $q->where('kode', 'LIKE', '%'.$v.'%'))
            ->orderBy('id')
            ->get();

        return view('kategori.index.index', compact('kategoris'));
    }

    public function show($id)
    {
        $kategori = Kategori::with('masterItems')->findOrFail($id);

        return view('kategori.single', compact('kategori'));
    }

    public function pdf($id)
    {
        $kategori = Kategori::with('masterItems')->findOrFail($id);
        $printedAt = now()->timezone('Asia/Jakarta');

        return Pdf::loadView('kategori.pdf', compact('kategori', 'printedAt'))
            ->setPaper('a4', 'portrait')
            ->download('kategori-'.$kategori->kode.'.pdf');
    }

    public function formView($method, $id = 0)
    {
        $item = $method == 'new' ? new Kategori : Kategori::findOrFail($id);

        return view('kategori.form.index', [
            'item' => $item,
            'method' => $method,
        ]);
    }

    public function getAll()
    {
        $kategoris = Kategori::orderBy('nama')->get(['id', 'kode', 'nama']);

        return response()->json([
            'status' => 200,
            'data' => $kategoris,
        ]);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kode' => [
                'required', 'string', 'max:50',
                Rule::unique('kategoris', 'kode')->ignore($method == 'new' ? null : $id),
            ],
        ]);

        $item = $method == 'new' ? new Kategori : Kategori::findOrFail($id);
        $item->nama = $request->nama;
        $item->kode = $request->kode;
        $item->save();

        return redirect('kategori');
    }

    // Halaman single: nama, kode, dan list item
    public function singleView($id)
    {
        $item = Kategori::with('masterItems')->findOrFail($id);

        return view('kategori.single.index', compact('item'));
    }

    public function delete($id)
    {
        $item = Kategori::findOrFail($id);
        $item->masterItems()->detach();
        $item->delete();

        return redirect('kategori');
    }
}
