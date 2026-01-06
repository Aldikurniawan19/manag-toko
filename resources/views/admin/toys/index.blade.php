@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Daftar Mainan Custom (Admin)</h5>
                    <a href="{{ route('admin.toys.create') }}" class="btn btn-light btn-sm font-weight-bold">
                        + Tambah Mainan Baru
                    </a>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover border">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>Kategori</th>
                                    <th>Nama Mainan</th>
                                    <th>Material</th>
                                    <th>Harga</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($toys as $index => $toy)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <span class="badge badge-info text-white">
                                                {{ $toy->category->name }}
                                            </span>
                                        </td>
                                        <td><strong>{{ $toy->name }}</strong></td>
                                        <td>{{ $toy->material }}</td>
                                        <td>Rp {{ number_format($toy->price, 0, ',', '.') }}</td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.toys.edit', $toy->id) }}" class="btn btn-warning btn-sm">
                                                    Edit
                                                </a>
                                                
                                                <form action="{{ route('admin.toys.destroy', $toy->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus mainan ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm ml-1">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Belum ada data mainan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection