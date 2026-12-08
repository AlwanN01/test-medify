@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-group mb-2">
                    <a href="{{ url('kategori/form/new') }}" class="btn btn-secondary">+ Kategori Baru</a>
                </div>
                <div class="card">
                    <div class="card-header">Daftar Kategori</div>
                    <div class="card-body">
                        <form method="GET" action="{{ url('kategori') }}" class="row mb-3">
                            <div class="col-5">
                                <label>Kode</label>
                                <input type="text" name="kode" class="form-control" value="{{ request('kode') }}">
                            </div>
                            <div class="col-5">
                                <label>Nama</label>
                                <input type="text" name="nama" class="form-control" value="{{ request('nama') }}">
                            </div>
                            <div class="col-2 d-flex align-items-end">
                                <button class="btn btn-primary me-1">Filter</button>
                                <a href="{{ url('kategori') }}" class="btn btn-outline-secondary">Reset</a>
                            </div>
                        </form>

                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>Jumlah Item</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kategoris as $k)
                                    <tr>
                                        <td>{{ $k->kode }}</td>
                                        <td>{{ $k->nama }}</td>
                                        <td>{{ $k->master_items_count }}</td>
                                        <td>
                                            <a href="{{ url('kategori/view/' . $k->id) }}"
                                                class="btn btn-primary btn-sm">View</a>
                                            <a href="{{ url('kategori/form/edit/' . $k->id) }}"
                                                class="btn btn-info btn-sm">Edit</a>
                                            <a href="{{ url('kategori/delete/' . $k->id) }}" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Hapus kategori ini?');">Delete</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Tidak ada data</td>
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