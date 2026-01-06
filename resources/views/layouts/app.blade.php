@extends('layouts.app')

@section('content')
    <style>
        /* --- HERO SAVAGE (NIKE STYLE) --- */
        .hero-savage {
            position: relative;
            height: 90vh;
            background: #0b0b0b;
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        .giant-bg-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 25vw;
            font-weight: 900;
            color: rgba(255, 255, 255, 0.02);
            z-index: 1;
            white-space: nowrap;
            pointer-events: none;
            letter-spacing: -10px;
        }

        .hero-content {
            position: relative;
            z-index: 10;
            width: 100%;
        }

        .hero-label {
            font-weight: 900;
            font-size: 5.5rem;
            line-height: 0.85;
            text-transform: uppercase;
            margin-bottom: 30px;
            letter-spacing: -3px;
        }

        .floating-logo {
            max-height: 500px;
            width: auto;
            filter: drop-shadow(0 0 50px rgba(217, 4, 4, 0.3));
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-30px);
            }
        }

        /* --- LATEST DROPS SECTION --- */
        .section-dark {
            background-color: #000;
            padding: 100px 0;
        }

        .card-savage {
            background: #111;
            border: 1px solid #222;
            transition: 0.4s;
            position: relative;
            overflow: hidden;
        }

        .card-savage:hover {
            transform: translateY(-10px);
            border-color: var(--svg-red);
        }

        .card-img-wrapper {
            height: 300px;
            overflow: hidden;
            background: #080808;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-img-wrapper img {
            width: 80%;
            transition: 0.5s;
        }

        .card-savage:hover .card-img-wrapper img {
            transform: scale(1.1) rotate(-3deg);
        }

        .card-info {
            padding: 25px;
        }

        .card-category {
            color: var(--svg-red);
            font-weight: 800;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .card-name {
            font-weight: 900;
            font-size: 1.2rem;
            margin: 5px 0;
            text-transform: uppercase;
        }

        .card-price {
            color: #777;
            font-weight: 600;
        }

        .btn-view {
            position: absolute;
            bottom: 20px;
            right: 20px;
            width: 45px;
            height: 45px;
            background: var(--svg-red);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: 0.3s;
            text-decoration: none;
        }

        .btn-view:hover {
            background: #fff;
            color: #000;
        }
    </style>

    <section class="hero-savage">
        <div class="giant-bg-text">SAVAGE</div>
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <h1 class="hero-label">JUST DO<br><span class="text-danger">SAVAGE.</span></h1>
                    <p class="text-muted mb-4 lead">Manifestasi seni dalam koleksi premium yang dikerjakan dengan presisi
                        tanpa kompromi.</p>
                    <a href="{{ route('katalog.index') }}"
                        class="btn btn-danger rounded-0 px-5 py-3 fw-bold shadow-lg">EXPLORE COLLECTION</a>
                </div>
                <div class="col-lg-6 text-center" data-aos="zoom-in">
                    <img src="{{ asset('images/logo_svg.png') }}" class="img-fluid floating-logo" alt="SVG LOGO">
                </div>
            </div>
        </div>
    </section>

    <section class="section-dark">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-5" data-aos="fade-up">
                <div>
                    <h6 class="text-danger fw-bold mb-2">// NEW ARRIVALS</h6>
                    <h2 class="fw-black text-uppercase m-0" style="font-size: 2.5rem;">Latest Drops</h2>
                </div>
                <a href="{{ route('katalog.index') }}"
                    class="text-white fw-bold text-decoration-none border-bottom border-danger pb-1">VIEW ALL</a>
            </div>

            <div class="row">
                @forelse($featuredToys as $toy)
                    <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up">
                        <div class="card card-savage h-100">
                            <div class="card-img-wrapper">
                                @if ($toy->image)
                                    <img src="{{ asset('storage/toys/' . $toy->image) }}" alt="{{ $toy->name }}">
                                @else
                                    <i class="fas fa-box fa-4x text-muted opacity-25"></i>
                                @endif
                            </div>
                            <div class="card-info">
                                <span class="card-category">{{ $toy->category->name }}</span>
                                <h3 class="card-name">{{ $toy->name }}</h3>
                                <p class="card-price">Rp {{ number_format($toy->price, 0, ',', '.') }}</p>
                            </div>

                            {{-- PERBAIKAN: Menggunakan rute katalog.show sesuai web.php terbaru --}}
                            <a href="{{ route('katalog.show', $toy->id) }}" class="btn-view">
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted lead">Koleksi terbaru akan segera hadir.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
