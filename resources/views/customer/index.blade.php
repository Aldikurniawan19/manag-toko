@extends('layouts.app')

@section('content')
<style>
    /* --- Savage Noir Theme --- */
    body {
        background-color: #0b0b0b; /* Hitam pekat */
        color: #ffffff;
    }

    /* Giant Background Text */
    .giant-bg-text {
        position: fixed;
        top: 20%;
        left: 50%;
        transform: translateX(-50%);
        font-size: 15vw;
        font-weight: 900;
        color: rgba(255, 255, 255, 0.02);
        z-index: -1;
        white-space: nowrap;
        user-select: none;
        text-transform: uppercase;
    }

    /* --- Filter Section --- */
    .filter-wrapper {
        padding: 80px 0 50px;
        position: relative;
    }

    .filter-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 0; /* Savage style: siku tajam */
        padding: 30px;
    }

    .form-control, .form-select {
        background: #111 !important;
        border: 1px solid #333 !important;
        color: #fff !important;
        border-radius: 0;
        padding: 12px 15px;
    }

    .form-control:focus {
        border-color: var(--svg-red) !important;
        box-shadow: none;
    }

    .btn-filter {
        background: var(--svg-red);
        color: white;
        font-weight: 800;
        text-transform: uppercase;
        border: none;
        border-radius: 0;
        transition: 0.3s;
    }

    .btn-filter:hover {
        background: #fff;
        color: #000;
    }

    /* --- Savage Product Cards --- */
    .savage-card {
        background: #111;
        border: 1px solid #222;
        border-radius: 0;
        transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        height: 100%;
        overflow: hidden;
    }

    .savage-card:hover {
        border-color: var(--svg-red);
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(217, 4, 4, 0.2);
    }

    .card-img-holder {
        height: 280px;
        background: #161616;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }

    .card-img-holder img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: 0.5s;
    }

    .savage-card:hover .card-img-holder img {
        transform: scale(1.1) rotate(2deg);
        filter: brightness(0.7);
    }

    .card-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: var(--svg-red);
        color: white;
        font-size: 0.7rem;
        font-weight: 800;
        padding: 5px 12px;
        text-transform: uppercase;
        z-index: 2;
    }

    .card-info {
        padding: 25px;
    }

    .card-name {
        font-size: 1.4rem;
        font-weight: 900;
        text-transform: uppercase;
        margin-bottom: 5px;
        color: #fff;
    }

    .card-price {
        color: var(--svg-red);
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 15px;
    }

    .card-meta {
        font-size: 0.8rem;
        color: #666;
        line-height: 1.6;
    }

    .btn-savage-detail {
        display: inline-block;
        margin-top: 20px;
        color: #fff;
        text-decoration: none;
        font-weight: 800;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        border-bottom: 2px solid var(--svg-red);
        transition: 0.3s;
    }

    .btn-savage-detail:hover {
        color: var(--svg-red);
        letter-spacing: 4px;
    }

    /* --- Empty State --- */
    .empty-state {
        padding: 100px 0;
        text-align: center;
        border: 2px dashed #333;
    }
</style>

<div class="giant-bg-text">COLLECTION</div>

<div class="container">
    <div class="filter-wrapper">
        <div class="row justify-content-center">
            <div class="col-lg-10" data-aos="fade-down">
                <div class="text-center mb-5">
                    <h6 class="text-danger font-weight-bold">// EXPLORE OUR CRAFT</h6>
                    <h1 class="display-4 font-weight-black text-uppercase">Katalog Produk</h1>
                </div>

                <div class="filter-card shadow-lg">
                    <form action="{{ route('katalog.index') }}" method="GET">
                        <div class="row g-3">
                            <div class="col-md-5">
                                <label class="small font-weight-bold text-uppercase text-muted mb-2">Cari Nama Produk</label>
                                <input type="text" name="search" class="form-control" 
                                       placeholder="Ketik nama mainan..." value="{{ request('search') }}">
                            </div>
                            
                            <div class="col-md-4">
                                <label class="small font-weight-bold text-uppercase text-muted mb-2">Kategori</label>
                                <select name="category" class="form-control">
                                    <option value="">Semua Kategori</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 d-grid">
                                <label class="mb-2 d-none d-md-block">&nbsp;</label>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-filter grow">
                                        <i class="fas fa-search me-2"></i> Filter
                                    </button>
                                    @if(request('search') || request('category'))
                                        <a href="{{ route('katalog.index') }}" class="btn btn-outline-light rounded-0 border-secondary">
                                            <i class="fas fa-undo"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row pb-5">
        @forelse ($toys as $index => $toy)
            <div class="col-md-6 col-lg-4 mb-5" data-aos="fade-up" data-aos-delay="{{ ($index % 3) * 100 }}">
                <div class="savage-card">
                    <div class="card-img-holder">
                        <span class="card-badge">{{ $toy->category->name }}</span>
                        @if($toy->image)
                            <img src="{{ asset('storage/toys/' . $toy->image) }}" alt="{{ $toy->name }}">
                        @else
                            <div class="text-white-50 d-flex flex-column align-items-center">
                                <i class="fas fa-image fa-4x mb-2 opacity-25"></i>
                                <span class="small uppercase font-weight-bold">No Image</span>
                            </div>
                        @endif
                    </div>
                    
                    <div class="card-info">
                        <h3 class="card-name">{{ $toy->name }}</h3>
                        <p class="card-price">Rp {{ number_format($toy->price, 0, ',', '.') }}</p>
                        
                        <p class="card-meta">
                            <strong>Material:</strong> {{ $toy->material }}<br>
                            {{ Str::limit($toy->description, 70) }}
                        </p>

                        <a href="{{ route('product.show', $toy->id) }}" class="btn-savage-detail">
                            View Details <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12" data-aos="zoom-in">
                <div class="empty-state">
                    <i class="fas fa-search fa-4x mb-4 text-muted opacity-25"></i>
                    <h3 class="text-uppercase font-weight-black">Produk Tidak Ditemukan</h3>
                    <p class="text-muted">Coba gunakan kata kunci lain atau ubah filter kategori Anda.</p>
                    <a href="{{ route('katalog.index') }}" class="btn btn-outline-danger mt-3 rounded-0 px-4">Reset Pencarian</a>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection