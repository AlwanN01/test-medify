<?php

namespace App\Http\Controllers;

use App\Exports\MasterItemsExport;
use App\Models\Kategori;
use App\Models\MasterItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;   // <-- tambahkan baris ini
use Maatwebsite\Excel\Facades\Excel;

class MasterItemsController extends Controller
{
    public function index()
    {
        return view('master_items.index.index');
    }

    // public function export()
    // {
    //     return Excel::download(new MasterItemsExport, 'master-items-'.date('Ymd_His').'.xlsx');
    // }\
    public function singlePdf($kode)
    {
        $item = MasterItem::with('kategoris')->where('kode', $kode)->firstOrFail();
        $hargaJual = round($item->harga_beli + $item->harga_beli * $item->laba / 100);
        $printedAt = now()->timezone('Asia/Jakarta');

        return Pdf::loadView('master_items.single.pdf', compact('item', 'hargaJual', 'printedAt'))
            ->setPaper('a4', 'portrait')
            ->download('master-item-'.$item->kode.'.pdf');
    }

    public function export()
    {
        $items = MasterItem::with('kategoris')->orderBy('id')->get();
        $html = view('master_items.export', compact('items'))->render();

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="master-items-'.date('Ymd_His').'.xls"',
        ]);
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;
        $hargamin = $request->hargamin;
        $hargamax = $request->hargamax;

        $data_search = MasterItem::query();

        if (! empty($kode)) {
            $data_search = $data_search->where('kode', $kode);
        }
        if (! empty($nama)) {
            $data_search = $data_search->where('nama', 'LIKE', '%'.$nama.'%');
        }
        // if (!empty($hargamin)) $data_search = $data_search->where('harga_beli', '>=', $hargamin)->where('harga_beli', '<=', $hargamax);
        if ($request->filled('hargamin')) {
            $data_search->where('harga_beli', '>=', $request->hargamin);
        }
        if ($request->filled('hargamax')) {
            $data_search->where('harga_beli', '<=', $request->hargamax);
        }
        // $data_search = $data_search->select('kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier')->orderBy('id')->get();
        $data_search = $data_search
            ->with('kategoris:id,nama')
            ->select('id', 'kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier')
            ->orderBy('id')
            ->get()
            ->map(function ($item) {
                return [
                    'kode' => $item->kode,
                    'nama' => $item->nama,
                    'jenis' => $item->jenis,
                    'harga_beli' => $item->harga_beli,
                    'laba' => $item->laba,
                    'supplier' => $item->supplier,
                    'kategori' => $item->kategoris->pluck('nama')->join(', '),
                ];
            });

        return json_encode([
            'status' => 200,
            'data' => $data_search,
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = [];
            $selectedKategori = [];
        } else {
            // $item = MasterItem::findOrFail($id);
            $item = MasterItem::with('kategoris')->findOrFail($id); // eager loading
            $selectedKategori = $item->kategoris->pluck('id')->toArray();
        }
        $data['item'] = $item;
        $data['method'] = $method;
        $data['kategoris'] = Kategori::orderBy('nama')->get();
        $data['selectedKategori'] = $selectedKategori;

        return view('master_items.form.index', $data);
    }

    public function singleView($kode)
    {
        $data['data'] = MasterItem::with('kategoris')->where('kode', $kode)->first();

        return view('master_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        $request->validate([
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        if ($method == 'new') {
            $data_item = new MasterItem;
            $kode = MasterItem::count('id');
            $kode = $kode + 1;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);
            sleep(3);
        } else {
            $data_item = MasterItem::find($id);
            $kode = $data_item->kode;
        }

        $data_item->nama = $request->nama;
        $data_item->harga_beli = $request->harga_beli;
        $data_item->laba = $request->laba;
        $data_item->kode = $kode;
        $data_item->supplier = $request->supplier;
        $data_item->jenis = $request->jenis;
        if ($request->hasFile('foto')) {
            if ($data_item->foto) {
                Storage::disk('public')->delete($data_item->foto);
            }
            $data_item->foto = $request->file('foto')->store('master-items', 'public');
        }
        $data_item->save();
        $data_item->kategoris()->sync($request->input('kategori_ids', []));

        return redirect('master-items');
    }

    public function delete($id)
    {
        MasterItem::find($id)->delete();

        return redirect('master-items');
    }

    public function updateRandomData()
    {
        $data = MasterItem::get();
        foreach ($data as $item) {
            $kode = $item->id;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

            $item->harga_beli = rand(100, 1000000);
            $item->laba = rand(10, 99);
            $item->kode = $kode;
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }
    }

    private function getRandomSupplier()
    {
        $array = ['Tokopaedi', 'Bukulapuk', 'TokoBagas', 'E Commurz', 'Blublu'];
        $random = rand(0, 4);

        return $array[$random];
    }

    private function getRandomJenis()
    {
        $array = ['Obat', 'Alkes', 'Matkes', 'Umum', 'ATK'];
        $random = rand(0, 4);

        return $array[$random];
    }

    public function downloadExcel(Request $request)
    {
        $filters = [
            'kode' => $request->get('kode'),
            'nama' => $request->get('nama'),
            'kategori' => $request->get('kategori'),
            'hargamin' => $request->get('hargamin'),
            'hargamax' => $request->get('hargamax'),
        ];

        $filename = 'Data Items '.date('Y-m-d').'.xlsx';

        return Excel::download(new MasterItemsExport($filters), $filename);
    }
}
