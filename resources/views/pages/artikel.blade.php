@extends('layouts.app')

@section('title', 'Artikel')

@section('content')

<style>
    body {
        background: #f6f7fb;
        font-family: 'Inter', sans-serif;
    }

    .article-hero {
        background: linear-gradient(135deg, #7a0c0c, #b31217);
        color: white;
        padding: 90px 0;
        position: relative;
        overflow: hidden;
    }

    .article-hero::after {
        content: "";
        position: absolute;
        width: 600px;
        height: 600px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 50%;
        top: -200px;
        right: -200px;
    }

    .hero-grid {
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        align-items: center;
        gap: 40px;
    }

    .hero-title {
        font-size: 2.6rem;
        font-weight: 800;
        letter-spacing: -0.5px;
    }

    .hero-sub {
        opacity: 0.9;
        max-width: 600px;
        line-height: 1.6;
    }

    .hero-stats {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 20px;
    }

    .stat-box {
        background: rgba(255, 255, 255, 0.12);
        padding: 12px 16px;
        border-radius: 14px;
        backdrop-filter: blur(10px);
        min-width: 90px;
        transition: 0.3s;
    }

    .stat-box:hover {
        transform: translateY(-3px);
        background: rgba(255, 255, 255, 0.18);
    }

    .stat-number {
        font-weight: 800;
        font-size: 16px;
    }

    .stat-label {
        font-size: 11px;
        opacity: 0.85;
    }

    .hero-card {
        display: flex;
        justify-content: center;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(14px);
        padding: 25px;
        border-radius: 18px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        max-width: 280px;
    }

    .glass-card h4 {
        font-weight: 700;
        font-size: 16px;
    }

    .glass-card p {
        font-size: 13px;
        opacity: 0.9;
        line-height: 1.5;
    }

    .container {
        max-width: 1150px;
    }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 20px;
    }

    .article-card {
        background: #ffffff;
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid #f1f1f1;
        transition: all 0.3s ease;
        height: 100%;
    }

    .article-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.08);
    }

    .article-img {
        height: 210px;
        width: 100%;
        object-fit: cover;
        transition: 0.4s ease;
    }

    .article-card:hover .article-img {
        transform: scale(1.05);
    }

    .article-title {
        font-weight: 700;
        font-size: 16px;
        color: #7a0c0c;
        line-height: 1.4;
    }

    .article-desc {
        font-size: 13px;
        color: #6b7280;
        line-height: 1.6;
    }

    .badge-modern {
        font-size: 11px;
        padding: 6px 10px;
        border-radius: 999px;
    }

    .empty {
        padding: 80px 0;
        text-align: center;
    }

    @media (max-width: 900px) {
        .hero-grid {
            grid-template-columns: 1fr;
            text-align: center;
        }

        .hero-stats {
            justify-content: center;
        }
    }
</style>

<div class="article-hero">

    <div class="container hero-grid">

        <div>

            <h1 class="hero-title">
                Manpower & Human Resource Insight
            </h1>

            <p class="hero-sub mt-3">
                Find insights about recruitment, workforce management, staffing agencies,
                and modern HR strategies in the digital era.
            </p>

            <div class="hero-stats">

                <div class="stat-box">
                    <div class="stat-number">100+</div>
                    <div class="stat-label">Articles</div>
                </div>

                <div class="stat-box">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Support</div>
                </div>

                <div class="stat-box">
                    <div class="stat-number">HR</div>
                    <div class="stat-label">Solutions</div>
                </div>

            </div>

        </div>

        <div class="hero-card">

            <div class="glass-card">
                <h4>HR Insights Platform</h4>
                <p>
                    Stay updated with recruitment trends, workforce strategies,
                    and manpower industry innovation.
                </p>
            </div>

        </div>

    </div>

</div>

<div class="container py-5">

    <div class="section-title">Latest Articles</div>

   <div class="row g-4">

    @forelse ($artikels as $artikel)

    <div class="col-md-4">

        <a href="{{ route('artikel.detail', $artikel->id) }}"
           style="text-decoration:none;">

            <div class="article-card">

                <img src="{{ asset('storage/' . $artikel->image) }}"
                     class="article-img"
                     alt="{{ $artikel->title }}">

                <div class="p-4 d-flex flex-column h-100">

                    <div class="mb-2">

                        <span class="badge bg-danger badge-modern">
                            {{ $artikel->categori }}
                        </span>

                        <span class="badge {{ $artikel->status == 'publish' ? 'bg-success' : 'bg-secondary' }} badge-modern">
                            {{ ucfirst($artikel->status) }}
                        </span>

                    </div>

                    <div class="article-title mb-2">
                        {{ $artikel->title }}
                    </div>

                    <div class="article-desc mb-3">
                        {{ Str::limit($artikel->description, 120) }}
                    </div>

                </div>

            </div>

        </a>

    </div>

    @empty

    <div class="col-12 text-center">

        <h5 class="text-muted">
            No articles available yet
        </h5>

    </div>

    @endforelse

</div>

    <div class="d-flex justify-content-center mt-5">
        {{ $artikels->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection