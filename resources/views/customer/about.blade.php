@extends('layouts.app')

@section('content')
<style>
    /* --- About Us Savage Theme --- */
    body {
        background-color: #0b0b0b;
        color: #ffffff;
    }

    .about-hero {
        position: relative;
        padding: 150px 0 100px;
        background: linear-gradient(135deg, #0b0b0b 0%, #1a0000 100%);
        clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
        border-bottom: 5px solid var(--svg-red);
    }

    .giant-bg-text-about {
        position: absolute;
        top: 10%;
        left: -5%;
        font-size: 25vw;
        font-weight: 900;
        color: rgba(255, 255, 255, 0.02);
        z-index: 0;
        text-transform: uppercase;
        pointer-events: none;
    }

    .about-title {
        font-size: 5rem;
        font-weight: 900;
        text-transform: uppercase;
        line-height: 0.9;
        margin-bottom: 30px;
        letter-spacing: -3px;
    }

    .about-title span {
        color: var(--svg-red);
    }

    .content-section {
        padding: 100px 0;
    }

    .philosophy-card {
        background: #111;
        padding: 40px;
        border-left: 5px solid var(--svg-red);
        height: 100%;
        transition: 0.3s;
    }

    .philosophy-card:hover {
        background: #161616;
        transform: translateX(10px);
    }

    .stat-number {
        font-size: 3.5rem;
        font-weight: 900;
        color: var(--svg-red);
        display: block;
        line-height: 1;
    }

    .stat-label {
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 2px;
        font-size: 0.8rem;
        color: #555;
    }

    .process-step {
        position: relative;
        padding-left: 40px;
        margin-bottom: 40px;
        border-left: 1px solid #333;
    }

    .process-step::before {
        content: '';
        position: absolute;
        left: -5px;
        top: 0;
        width: 10px;
        height: 10px;
        background: var(--svg-red);
        border-radius: 50%;
    }
</style>

<div class="giant-bg-text-about">STORY</div>

<section class="about-hero">
    <div class="container position-relative" style="z-index: 1;">
        <div class="row">
            <div class="col-lg-8" data-aos="fade-right">
                <h6 class="text-danger font-weight-bold mb-3">// MANIFESTO</h6>
                <h1 class="about-title">WE ARE <br><span>SAVAGE.</span></h1>
                <p class="lead text-white-50 mt-4">
                    SVG Collectibles bukan sekadar toko mainan. Kami adalah pergerakan seni yang melawan arus mass-production. 
                    Setiap karya yang keluar dari workshop kami membawa jiwa, presisi, dan keberanian.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="content-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-up">
                <h2 class="font-weight-black text-uppercase mb-4">Filosofi Savage</h2>
                <div class="philosophy-card">
                    <p class="mb-0">
                        Nama <strong>Savage</strong> lahir dari keinginan untuk menciptakan sesuatu yang mentah, berani, namun dieksekusi dengan keanggunan kaligrafi modern. 
                        Bagi kami, mainan adalah media ekspresi paling jujur. Kami menggabungkan teknik <em>hand-crafting</em> tradisional dengan estetika urban kontemporer.
                    </p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="row">
                    <div class="col-6 mb-4" data-aos="zoom-in" data-aos-delay="100">
                        <span class="stat-number">100%</span>
                        <span class="stat-label">Handcrafted</span>
                    </div>
                    <div class="col-6 mb-4" data-aos="zoom-in" data-aos-delay="200">
                        <span class="stat-number">500+</span>
                        <span class="stat-label">Custom Made</span>
                    </div>
                    <div class="col-6" data-aos="zoom-in" data-aos-delay="300">
                        <span class="stat-number">24/7</span>
                        <span class="stat-label">Creative Soul</span>
                    </div>
                    <div class="col-6" data-aos="zoom-in" data-aos-delay="400">
                        <span class="stat-number">PRM</span>
                        <span class="stat-label">Quality Material</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="content-section" style="background: #080808;">
    <div class="container">
        <div class="row justify-content-center text-center mb-5" data-aos="fade-up">
            <div class="col-lg-8">
                <h2 class="font-weight-black text-uppercase">The Savage Process</h2>
                <p class="text-muted">Bagaimana kami mewujudkan imajinasi Anda menjadi nyata.</p>
            </div>
        </div>
        <div class="row mt-5">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="process-step">
                    <h5 class="font-weight-bold text-white">01. Conceptualizing</h5>
                    <p class="small text-white-50">Kami mendengarkan ide Anda, mempelajari karakter, dan membuat sketsa artistik yang unik.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="process-step">
                    <h5 class="font-weight-bold text-white">02. Precision Crafting</h5>
                    <p class="small text-white-50">Menggunakan material pilihan, kami membangun detail demi detail dengan ketelitian milimeter.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="process-step">
                    <h5 class="font-weight-bold text-white">03. Savage Finishing</h5>
                    <p class="small text-white-50">Pemberian warna dan tekstur akhir yang memberikan karakter "hidup" pada setiap koleksi.</p>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-5" data-aos="zoom-in">
            <a href="{{ route('katalog.index') }}" class="btn btn-outline-danger btn-lg rounded-0 px-5 font-weight-bold text-uppercase">
                Mulai Custom Sekarang
            </a>
        </div>
    </div>
</section>
@endsection