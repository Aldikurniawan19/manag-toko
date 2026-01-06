@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-weight-bold">Edit Mainan: {{ $toy->name }}</h5>
                    <a href="{{ route('admin.toys.index') }}" class="btn btn-dark btn-sm">Kembali</a>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.toys.update', $toy->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label for="category_id" class="form-label font-weight-bold">Kategori</label>
                            <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" 
                                        {{ (old('category_id') ?? $toy->category_id) == $category->id ? 'selected' : '' }}>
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
                                   value="{{ old('name') ?? $toy->name }}">
                            @error('name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="material" class="form-label font-weight-bold">Material</label>
                            <input type="text" name="material" id="material" class="form-control @error('material') is-invalid @enderror" 
                                   value="{{ old('material') ?? $toy->material }}">
                            @error('material')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="price" class="form-label font-weight-bold">Harga (Rp)</label>
                            <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror" 
                                   value="{{ old('price') ?? $toy->price }}">
                            @error('price')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="image" class="form-label font-weight-bold">Foto Produk</label>
                            
                            @if($toy->image)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/toys/' . $toy->image) }}" alt="Foto Lama" class="img-thumbnail" style="width: 150px;">
                                    <p class="small text-muted">Foto saat ini</p>
                                </div>
                            @endif

                            <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror">
                            <small class="text-muted">Pilih file baru jika ingin mengganti foto. Maks 2MB.</small>
                            @error('image')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label for="description" class="form-label font-weight-bold">Deskripsi Detail</label>
                            <textarea name="description" id="description" rows="4" 
                                      class="form-control @error('description') is-invalid @enderror">{{ old('description') ?? $toy->description }}</textarea>
                            @error('description')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="border-top pt-3">
                            <button type="submit" class="btn btn-primary btn-block shadow-sm">
                                <i class="fas fa-sync-alt mr-1"></i> Perbarui Data & Foto
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection