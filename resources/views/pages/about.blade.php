@extends('layouts.app')

@section('title', 'About')

@section('content')

<style>
    body {
        background: #f8fafc;
        font-family: 'Poppins', sans-serif;
    }

    /* ================= HERO ================= */
    .about-hero {
        background: url("{{ asset('images/about.png') }}") center/cover no-repeat;
        min-height: 75vh;
        position: relative;
    }

    .about-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg,
                rgba(220, 38, 38, 0.75),
                rgba(2, 6, 23, 0.85));
    }



    .hero-content {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        color: white;
    }

    /* ================= SECTION ================= */
    .section-title {
        font-weight: 900;
        font-size: 2.2rem;
        color: #0f172a;
    }

    .section-sub {
        color: #6b7280;
        line-height: 1.8;
    }

    /* ================= CARD ================= */
    .card-soft {
        background: #fff;
        border-radius: 20px;
        padding: 30px;
        border: 1px solid #eef2f7;
        transition: 0.3s;
    }

    .card-soft:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 60px rgba(220, 38, 38, 0.08);
    }

    /* ================= VALUE ================= */
    .value-box {
        background: linear-gradient(135deg, #dc2626, #7f1d1d);
        color: #fff;
        border-radius: 20px;
        padding: 25px;
        height: 100%;
        transition: 0.4s;
    }

    .value-box:hover {
        transform: translateY(-10px) scale(1.03);
        box-shadow: 0 25px 60px rgba(220, 38, 38, 0.3);
    }

    .value-icon {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 10px;
    }

    /* ================= TIMELINE ================= */
    .timeline {
        border-left: 3px solid #dc2626;
        padding-left: 20px;
    }

    .timeline-item {
        margin-bottom: 25px;
        position: relative;
    }

    .timeline-item::before {
        content: '';
        width: 12px;
        height: 12px;
        background: #dc2626;
        position: absolute;
        left: -27px;
        top: 5px;
        border-radius: 50%;
    }

    /* ================= FLOAT ================= */
    .floaty {
        animation: float 4s ease-in-out infinite;
    }

    @keyframes float {
        0% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-10px);
        }

        100% {
            transform: translateY(0);
        }
    }
</style>

<div class="about-hero">
    <div class="hero-content">
    </div>
</div>

<div class="container py-5">

    <div class="row mb-5 align-items-center">
        <div class="col-md-6">
            <h2 class="section-title">Our Story</h2>
            <p class="section-sub mt-3">
                Founded in 2016, Kysol Indonesia was built with a vision to simplify business operations in Indonesia.
                We support companies from startup to enterprise level with integrated solutions.
            </p>

            <p class="section-sub">
                We eliminate complexity by offering one-stop services covering business development, HR, legal,
                IT, manpower, and compliance support.
            </p>
        </div>

        <div class="col-md-6">
            <div class="card-soft floaty">
                <h5 class="fw-bold">What We Do</h5>
                <ul class="text-muted mt-3 mb-0">
                    <li>Business Development</li>
                    <li>HR & Recruitment</li>
                    <li>Legal & Compliance</li>
                    <li>IT & Digital Support</li>
                    <li>Project & Event Management</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-md-6">
            <h2 class="section-title">Our Journey</h2>

            <div class="timeline mt-4">

                <div class="timeline-item">
                    <h6 class="fw-bold">2016 - Founded</h6>
                    <p class="text-muted">Started as a small consulting service provider.</p>
                </div>

                <div class="timeline-item">
                    <h6 class="fw-bold">2019 - Expansion</h6>
                    <p class="text-muted">Expanded services to HR, legal, and IT support.</p>
                </div>

                <div class="timeline-item">
                    <h6 class="fw-bold">2023 - Digital Transformation</h6>
                    <p class="text-muted">Became a full integrated business solution company.</p>
                </div>

            </div>
        </div>

        <div class="col-md-6">
            <div class="card-soft">
                <h2 class="section-title">Vision & Mission</h2>

                <h6 class="mt-3 fw-bold">Vision</h6>
                <p class="text-muted">
                    To become the most trusted strategic partner for business transformation in Indonesia.
                </p>

                <h6 class="fw-bold">Mission</h6>
                <p class="text-muted">
                    Deliver intelligent, integrated, and result-driven business solutions.
                </p>
            </div>
        </div>
    </div>

    <h2 class="section-title text-center mb-4">ISolutions Value</h2>

    <div class="row g-4">

        <div class="col-md-3">
            <div class="value-box">
                <div class="value-icon">I</div>
                <h6 class="fw-bold">Integrity</h6>
                <p class="small text-white-50">Strong moral principle and honesty.</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="value-box">
                <div class="value-icon">N</div>
                <h6 class="fw-bold">Innovative</h6>
                <p class="small text-white-50">Creative thinking for better solutions.</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="value-box">
                <div class="value-icon">I</div>
                <h6 class="fw-bold">Intimacy</h6>
                <p class="small text-white-50">Strong relationship with clients.</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="value-box">
                <div class="value-icon">I</div>
                <h6 class="fw-bold">Inspire</h6>
                <p class="small text-white-50">Be a good example for others.</p>
            </div>
        </div>

    </div>

</div>

@endsection