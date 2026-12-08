@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-group mb-2">
                    <a href="{{ url('kategori') }}" class="btn btn-secondary">Kembali ke Daftar Kategori</a>
                </div>
                <div class="card">
                    <div class="card-header">{{ $method == 'new' ? 'Buat Kategori Baru' : 'Edit Kategori' }}</div>
                    <div class="card-body">
                        <form method="POST">
                            @csrf
                            <div class="form-group">
                                <label>Kode</label>
                                <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror"
                                    required value="{{ old('kode', $item->kode) }}">
                                @error('kode')
                                <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-group">
                                <label>Nama</label>
                                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                                    required value="{{ old('nama', $item->nama) }}">
                                @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <button class="btn btn-primary mt-3">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection