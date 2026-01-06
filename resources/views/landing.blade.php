@extends('layouts.app')

@section('content')
<style>
    :root {
        --svg-red: #D90404;
        --svg-black: #0b0b0b;
        --svg-white: #ffffff;
    }

    /* Efek Teks Raksasa di Latar Belakang */
    .giant-bg-text {
        position: absolute;
        top: 15%;
        left: 50%;
        transform: translateX(-50%);
        font-size: 18vw;
        font-weight: 900;
        color: rgba(255, 255, 255, 0.02);
        z-index: 0;
        white-space: nowrap;
        user-select: none;
        pointer-events: none;
    }

    /* Hero Section dengan Efek Miring (Slanted) */
    .hero-wrapper {
        position: relative;
        background-color: var(--svg-black);
        overflow: hidden;
    }

    .hero-section {
        position: relative;
        padding: 120px 0 180px;
        background: radial-gradient(circle at 30% 50%, #2a0000 0%, #0b0b0b 60%);
        clip-path: polygon(0 0, 100% 0, 100% 90%, 0 100%); /* Efek Miring Bawah */
        z-index: 1;
    }

    .hero-title {
        font-size: clamp(3rem, 8vw, 6rem);
        font-weight: 900;
        line-height: 0.9;
        text-transform: uppercase;
        letter-spacing: -2px;
        margin-bottom: 25px;
    }

    .hero-title span {
        color: var(--svg-red);
        display: block;
    }

    .hero-desc {
        font-size: 1.1rem;
        color: #888;
        max-width: 450px;
        margin-bottom: 40px;
        line-height: 1.6;
    }

    /* Animasi Floating Logo SVG */
    .hero-logo-box {
        position: relative;
        perspective: 1000px;
    }

.floating-logo {
    width: 450px; /* Tentukan lebar tetap */
    height: 450px; /* Tentukan tinggi tetap yang sama */
    border-radius: 50%; /* Membuat jadi lingkaran */
    object-fit: cover; /* Agar gambar memenuhi lingkaran */
    border: 8px solid rgba(217, 4, 4, 0.2); /* Bingkai merah transparan */
    box-shadow: 0 0 50px rgba(217, 4, 4, 0.4); /* Efek cahaya (Glow) merah */
    filter: drop-shadow(0 30px 50px rgba(0, 0, 0, 0.5));
    animation: savageFloat 6s ease-in-out infinite;
}

    @keyframes savageFloat {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-25px) rotate(2deg); }
    }

    /* Tombol Savage Style */
    .btn-savage-cta {
        background: var(--svg-white);
        color: var(--svg-black);
        padding: 18px 45px;
        font-weight: 900;
        border-radius: 50px;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: 2px solid var(--svg-white);
        transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: inline-block;
        text-decoration: none;
    }

    .btn-savage-cta:hover {
        background: var(--svg-red);
        border-color: var(--svg-red);
        color: var(--svg-white);
        transform: scale(1.05) rotate(-2deg);
        box-shadow: 0 15px 30px rgba(217, 4, 4, 0.4);
    }

    /* Product Section */
    .latest-drop-section {
        background-color: var(--svg-black);
        padding: 100px 0;
        margin-top: -60px; /* Overlap dengan slant hero */
    }

    .section-header {
        border-bottom: 1px solid #222;
        padding-bottom: 20px;
        margin-bottom: 50px;
    }

    .section-header h2 {
        font-weight: 900;
        text-transform: uppercase;
        font-size: 2.5rem;
        letter-spacing: -1px;
    }

    /* Card Produk Premium */
    .savage-card {
        background: #111;
        border: 1px solid #222;
        border-radius: 0;
        transition: 0.4s;
        height: 100%;
        position: relative;
    }

    .savage-card:hover {
        border-color: var(--svg-red);
        transform: translateY(-10px);
    }

    .card-img-holder {
        height: 350px;
        background: #161616;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 30px;
        overflow: hidden;
    }

    .card-img-holder img {
        max-height: 100%;
        max-width: 100%;
        object-fit: contain;
        transition: 0.5s;
    }

    .savage-card:hover .card-img-holder img {
        transform: scale(1.1) rotate(3deg);
    }

    .card-info {
        padding: 25px;
    }

    .card-category {
        color: var(--svg-red);
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .card-name {
        font-size: 1.25rem;
        font-weight: 800;
        margin: 10px 0;
        color: #fff;
    }

    .card-price {
        font-weight: 600;
        color: #888;
    }

    .btn-view {
        position: absolute;
        bottom: 25px;
        right: 25px;
        width: 45px;
        height: 45px;
        background: #222;
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.3s;
    }

    .savage-card:hover .btn-view {
        background: var(--svg-red);
    }
</style>

<div class="hero-wrapper">
    <div class="giant-bg-text">SVG COLLECTIBLES</div>

    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right" data-aos-duration="1200">
                    <div class="hero-content">
                        <h1 class="hero-title">
                            Savage<span>Collectibles</span>
                        </h1>
                        <p class="hero-desc">
                            Lebih dari sekadar koleksi. Kami menghadirkan presisi seni tingkat tinggi untuk jiwa-jiwa kolektor yang berani.
                        </p>
                        <div class="mt-4">
                            <a href="{{ route('katalog.index') }}" class="btn-savage-cta shadow">
                                Shop Collection
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center mt-5 mt-lg-0" data-aos="zoom-in" data-aos-delay="200">
                    <div class="hero-logo-box">
                        <img src="{{ asset('images/logo_svg.png') }}" alt="SVG LOGO" class="img-fluid floating-logo">
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<section class="latest-drop-section">
    <div class="container">
        <div class="section-header d-flex justify-content-between align-items-end" data-aos="fade-up">
            <div>
                <h2 class="mb-0">Latest Drops</h2>
            </div>
            <a href="{{ route('katalog.index') }}" class="text-white-50 text-decoration-none font-weight-bold">
                VIEW ALL <i class="fas fa-chevron-right ml-2 small"></i>
            </a>
        </div>

        <div class="row">
            @forelse($featuredToys as $index => $toy)
            <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="{{ $index * 150 }}">
                <div class="savage-card">
                    <div class="card-img-holder">
                        @if($toy->image)
                            <img src="{{ asset('storage/toys/' . $toy->image) }}" alt="{{ $toy->name }}">
                        @else
                            <div class="text-white-50">NO IMAGE</div>
                        @endif
                    </div>
                    <div class="card-info">
                        <span class="card-category">{{ $toy->category->name }}</span>
                        <h3 class="card-name">{{ $toy->name }}</h3>
                        <p class="card-price">Rp {{ number_format($toy->price, 0, ',', '.') }}</p>
                    </div>
                    <a href="{{ route('product.show', $toy->id) }}" class="btn-view">
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted lead">Koleksi akan segera hadir.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('SVG Landing Page Ready');
    });
</script>
@endsection