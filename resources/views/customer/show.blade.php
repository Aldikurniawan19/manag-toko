@extends('layouts.app')

@section('content')
<style>
    /* --- Savage Noir Detail Theme --- */
    body {
        background-color: #0b0b0b;
        color: #ffffff;
    }

    /* Teks Raksasa Statis di Latar Belakang */
    .giant-bg-text-detail {
        position: fixed;
        top: 10%;
        right: -5%;
        font-size: 20vw;
        font-weight: 900;
        color: rgba(255, 255, 255, 0.02);
        z-index: -1;
        text-transform: uppercase;
        pointer-events: none;
    }

    /* Container Detail */
    .detail-wrapper {
        padding: 100px 0;
    }

    /* Styling Gambar Produk */
    .product-image-container {
        position: relative;
        background: radial-gradient(circle at center, #1a1a1a 0%, #0b0b0b 100%);
        padding: 50px;
        border: 1px solid #222;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 500px;
    }

    .product-image-container img {
        max-width: 100%;
        max-height: 550px;
        object-fit: contain;
        filter: drop-shadow(0 20px 40px rgba(0,0,0,0.8));
        transition: transform 0.5s ease;
    }

    .product-image-container:hover img {
        transform: scale(1.05) translateY(-10px);
    }

    /* Badge Kategori */
    .category-tag {
        color: var(--svg-red);
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 3px;
        font-size: 0.9rem;
        display: block;
        margin-bottom: 10px;
    }

    /* Judul & Harga */
    .product-title {
        font-size: 4rem;
        font-weight: 900;
        line-height: 0.9;
        text-transform: uppercase;
        margin-bottom: 20px;
        letter-spacing: -2px;
    }

    .product-price {
        font-size: 2.5rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 40px;
        display: flex;
        align-items: center;
    }

    .product-price::before {
        content: '';
        width: 50px;
        height: 4px;
        background: var(--svg-red);
        display: inline-block;
        margin-right: 20px;
    }

    /* Deskripsi & Spek */
    .info-label {
        color: #555;
        text-transform: uppercase;
        font-weight: 800;
        font-size: 0.75rem;
        letter-spacing: 2px;
        margin-bottom: 10px;
        display: block;
    }

    .info-content {
        color: #aaa;
        line-height: 1.8;
        margin-bottom: 30px;
        font-size: 1.1rem;
    }

    /* Tombol CTA Savage */
    .btn-action-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-top: 50px;
    }

    .btn-savage-wa {
        background: var(--svg-red);
        color: #fff;
        border: none;
        padding: 20px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: 0.3s;
        text-align: center;
        text-decoration: none;
    }

    .btn-savage-wa:hover {
        background: #fff;
        color: #000;
        transform: translateY(-5px);
    }

    .btn-savage-tokped {
        background: transparent;
        color: #fff;
        border: 2px solid #333;
        padding: 20px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: 0.3s;
        text-align: center;
        text-decoration: none;
    }

    .btn-savage-tokped:hover {
        border-color: #fff;
        transform: translateY(-5px);
    }

    .btn-savage-tokped img {
        filter: brightness(0) invert(1);
        margin-right: 10px;
    }

    /* Breadcrumbs Noir */
    .breadcrumb-noir {
        background: transparent;
        padding: 0;
        margin-bottom: 40px;
    }
    .breadcrumb-noir a {
        color: #555;
        text-transform: uppercase;
        font-weight: 700;
        font-size: 0.7rem;
        letter-spacing: 1px;
        text-decoration: none;
    }
    .breadcrumb-noir .active { color: var(--svg-red); }

    @media (max-width: 991px) {
        .product-title { font-size: 2.5rem; }
        .product-image-container { min-height: 350px; margin-bottom: 40px; }
        .btn-action-group { grid-template-columns: 1fr; }
    }
</style>

<div class="giant-bg-text-detail">SAVAGE</div>

<div class="container detail-wrapper">
    <nav aria-label="breadcrumb" data-aos="fade-down">
        <ol class="breadcrumb breadcrumb-noir">
            <li class="breadcrumb-item"><a href="{{ route('landing') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('katalog.index') }}">Collection</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $toy->name }}</li>
        </ol>
    </nav>

    <div class="row align-items-center">
        <div class="col-lg-6" data-aos="zoom-in" data-aos-duration="1000">
            <div class="product-image-container shadow-lg">
                @if($toy->image)
                    <img src="{{ asset('storage/toys/' . $toy->image) }}" alt="{{ $toy->name }}">
                @else
                    <div class="text-muted">IMAGE NOT FOUND</div>
                @endif
            </div>
        </div>

        <div class="col-lg-6 pl-lg-5" data-aos="fade-left" data-aos-duration="1000">
            <div class="product-info-box">
                <span class="category-tag">{{ $toy->category->name }}</span>
                <h1 class="product-title">{{ $toy->name }}</h1>
                <div class="product-price">
                    Rp {{ number_format($toy->price, 0, ',', '.') }}
                </div>

                <div class="row mb-4">
                    <div class="col-6">
                        <span class="info-label">Material</span>
                        <div class="info-content font-weight-bold text-white">{{ $toy->material }}</div>
                    </div>
                    <div class="col-6">
                        <span class="info-label">Condition</span>
                        <div class="info-content font-weight-bold text-white">Brand New / Custom</div>
                    </div>
                </div>

                <span class="info-label">Product Description</span>
                <p class="info-content">
                    {{ $toy->description ?? 'No description available for this savage collectible.' }}
                </p>

                <div class="btn-action-group">
                    <a href="https://wa.me/628123456789?text=Halo Admin, saya tertarik untuk custom/beli produk: {{ $toy->name }}" 
                       target="_blank" class="btn-savage-wa shadow">
                        <i class="fab fa-whatsapp me-2"></i> Konsultasi Custom
                    </a>
                    <a href="https://tk.tokopedia.com/ZS5MGdamh/" target="_blank" class="btn-savage-tokped">
                        <img src="https://assets.tokopedia.net/assets-footer/images/favicon.png" width="18"> Marketplace
                    </a>
                </div>
                <p class="mt-4 small text-muted">
                    <i class="fas fa-info-circle text-danger me-2"></i> 
                    Setiap produk adalah handmade dan memerlukan waktu pengerjaan khusus.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection