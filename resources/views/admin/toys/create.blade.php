@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-weight-bold">Tambah Mainan Custom Baru</h5>
                    <a href="{{ route('admin.toys.index') }}" class="btn btn-light btn-sm">Kembali</a>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.toys.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="category_id" class="form-label font-weight-bold">Kategori</label>
                            <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="name" class="form-label font-weight-bold">Nama Mainan</label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name') }}" placeholder="Contoh: Gundam Custom HG">
                            @error('name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="material" class="form-label font-weight-bold">Material</label>
                            <input type="text" name="material" id="material" class="form-control @error('material') is-invalid @enderror" 
                                   value="{{ old('material') }}" placeholder="Contoh: Resin / Plastik / Kayu">
                            @error('material')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="price" class="form-label font-weight-bold">Harga (Rp)</label>
                            <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror" 
                                   value="{{ old('price') }}" placeholder="Contoh: 250000">
                            @error('price')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="image" class="form-label font-weight-bold">Foto Produk</label>
                            <div class="custom-file">
                                <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror">
                                <small class="text-muted">Format: JPG, PNG, JPEG. Maksimal 2MB.</small>
                            </div>
                            @error('image')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label for="description" class="form-label font-weight-bold">Deskripsi Detail</label>
                            <textarea name="description" id="description" rows="4" 
                                      class="form-control @error('description') is-invalid @enderror" 
                                      placeholder="Jelaskan detail mainan secara lengkap...">{{ old('description') }}</textarea>
                            @error('description')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="border-top pt-3">
                            <button type="submit" class="btn btn-success btn-block shadow-sm">
                                <i class="fas fa-save mr-1"></i> Simpan Data & Foto
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection