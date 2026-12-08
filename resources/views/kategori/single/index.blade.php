@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-group mb-2">
                    <a href="{{ url('kategori') }}" class="btn btn-secondary">Kembali ke Daftar Kategori</a>
                    <a class="btn btn-danger" href="{{ url('kategori/' . $kategori->id . '/pdf') }}">
                        Download PDF
                    </a>
                </div>
                <div class="card">
                    <div class="card-header">Kategori</div>
                    <div class="card-body">
                        <table class="mb-3">
                            <tr>
                                <th>Kode</th>
                                <td>&nbsp;:&nbsp;</td>
                                <td>{{ $item->kode }}</td>
                            </tr>
                            <tr>
                                <th>Nama</th>
                                <td>&nbsp;:&nbsp;</td>
                                <td>{{ $item->nama }}</td>
                            </tr>
                        </table>

                        <h5>Item dalam kategori ini</h5>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>Jenis</th>
                                    <th>Harga Beli</th>
                                    <th>Harga Jual</th>
                                    <th>Supplier</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($item->masterItems as $m)
                                    <tr>
                                        <td>{{ $m->kode }}</td>
                                        <td>{{ $m->nama }}</td>
                                        <td>{{ $m->jenis }}</td>
                                        <td>{{ $m->harga_beli }}</td>
                                        <td>{{ round($m->harga_beli + $m->harga_beli * $m->laba / 100) }}</td>
                                        <td>{{ $m->supplier }}</td>
                                        <td><a href="{{ url('master-items/view/' . $m->kode) }}"
                                                class="btn btn-primary btn-sm">View</a></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Belum ada item</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection