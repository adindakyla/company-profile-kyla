@extends('layouts.app')

@section('title', 'Detail Artikel')

@section('content')

<style>
    body {
        background: #f6f7fb;
        font-family: 'Inter', sans-serif;
    }

    .hero-img {
        width: 100%;
        max-height: 450px;
        object-fit: cover;
        border-radius: 20px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);
    }

    .badge-modern {
        font-size: 11px;
        padding: 6px 12px;
        border-radius: 999px;
    }

    .article-title {
        font-size: 2.2rem;
        font-weight: 800;
        color: #111827;
        line-height: 1.3;
        letter-spacing: -0.5px;
    }

    .meta-text {
        font-size: 13px;
        color: #6b7280;
    }

    .content-text {
        line-height: 1.9;
        color: #374151;
        font-size: 16px;
    }

    .glass-box {
        background: #ffffff;
        border: 1px solid #eef2f7;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.03);
    }

    .side-card {
        background: linear-gradient(135deg, #7a0c0c, #b31217);
        color: white;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 20px 40px rgba(122, 12, 12, 0.25);
    }

    .side-card p {
        font-size: 13px;
        opacity: 0.9;
        line-height: 1.6;
    }

    .btn-modern {
        border-radius: 30px;
        padding: 10px 18px;
        font-weight: 500;
        transition: 0.3s;
    }

    .btn-modern:hover {
        transform: translateY(-2px);
    }

    .divider {
        height: 1px;
        background: #e5e7eb;
        margin: 25px 0;
    }

    .article-wrapper {
        max-width: 1100px;
        margin: auto;
    }

    .tag-floating {
        position: absolute;
        top: 15px;
        left: 15px;
        z-index: 2;
    }

    .img-wrapper {
        position: relative;
    }
</style>

<div class="container py-5 article-wrapper">

    <div class="row g-5">

        <div class="col-lg-8">

            <div class="img-wrapper mb-4" data-aos="fade-up">

                <img src="{{ asset('images/' . $artikel->image) }}" class="hero-img">

            </div>

            <div class="mb-3" data-aos="fade-up">

                <span class="badge bg-danger badge-modern">
                    {{ $artikel->kategori ?? 'HR Insight' }}
                </span>

                <span class="badge {{ $artikel->status == 'publish' ? 'bg-success' : 'bg-secondary' }} badge-modern">
                    {{ $artikel->status }}
                </span>

            </div>

            <h1 class="article-title mb-3" data-aos="fade-up">
                {{ $artikel->title }}
            </h1>

            <div class="meta-text mb-4" data-aos="fade-up">
                Published by HR & Workforce Intelligence • 5 min read
            </div>

            <div class="divider"></div>

            <div class="content-text mb-5" data-aos="fade-up">
                {{ $artikel->description }}
            </div>

            <div class="glass-box mb-4" data-aos="zoom-in">
                <h5 class="fw-semibold mb-2">Key Insight</h5>
                <p class="mb-0 text-muted">
                    This article provides strategic HR and manpower insights to help organizations improve workforce efficiency and recruitment quality.
                </p>
            </div>

            <div class="d-flex justify-content-between align-items-center" data-aos="fade-up">

                <a href="{{ route('artikel') }}" class="btn btn-outline-dark btn-modern">
                    ← Back
                </a>

                <a href="/contact" class="btn btn-dark btn-modern">
                    Contact HR →
                </a>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="side-card mb-4" data-aos="fade-left">
                <h5 class="fw-bold">HR Insight Hub</h5>
                <p class="mt-2">
                    Stay updated with recruitment trends, workforce strategies, and modern manpower solutions.
                </p>
            </div>

            <div class="glass-box" data-aos="fade-left">
                <h6 class="fw-bold mb-2">Related Focus</h6>

                <ul class="list-unstyled mb-0">
                    <li>• Recruitment Strategy</li>
                    <li>• Workforce Management</li>
                    <li>• Talent Acquisition</li>
                    <li>• HR Digitalization</li>
                </ul>
            </div>

        </div>

    </div>

</div>

@endsection