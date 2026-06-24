@extends('layouts.app')

@section('title', 'Home')

@section('content')

<style>
    body {
        background: #f8fafc;
        font-family: 'Poppins', sans-serif;
    }

    .hero-banner {
        background: url("{{ asset('images/home.png') }}") center/cover no-repeat;
        position: relative;
    }

    .hero-overlay {
        background: linear-gradient(135deg, rgba(220, 38, 38, 0.88), rgba(2, 6, 23, 0.9));
        padding: 140px 0;
    }

    .hero-title {
        font-size: 3.4rem;
        font-weight: 900;
        color: #fff;
        line-height: 1.15;
    }

    .hero-title span {
        color: #fecaca;
    }

    .hero-desc {
        color: rgba(255, 255, 255, 0.75);
        max-width: 520px;
    }


    .btn-modern {
        background: #fff;
        color: #dc2626;
        padding: 12px 30px;
        border-radius: 999px;
        font-weight: 600;
        transition: 0.3s ease;
        border: none;
    }

    .btn-modern:hover {
        transform: translateY(-3px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        background: #fef2f2;
    }

    .section-title {
        font-size: 2.2rem;
        font-weight: 800;
        color: #0f172a;
    }

    .service-card {
        background: #fff;
        border-radius: 22px;
        padding: 30px;
        border: 1px solid #eef2f7;
        transition: all 0.3s ease;
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .service-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.08);
    }

    .service-card {
        background: #fff;
        border-radius: 22px;
        padding: 20px;
        border: 1px solid #eef2f7;
        transition: 0.3s ease;
        height: 100%;
        overflow: hidden;
    }

    .service-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.08);
    }

    .service-image {
        width: 100%;
        height: 220px;
        border-radius: 18px;
        overflow: hidden;
        margin-bottom: 18px;
    }

    .service-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: 0.4s ease;
    }

    .service-card:hover .service-image img {
        transform: scale(1.07);
    }

    .service-card h5 {
        font-weight: 700;
        color: #0f172a;
    }

    .service-card p {
        color: #6b7280;
        line-height: 1.6;
    }

    .about-box {
        background: #f1f5f9;
        padding: 25px;
        border-radius: 18px;
        border: 1px solid #e2e8f0;
    }

    .stats {
        background: #fff;
        padding: 35px;
        border-radius: 18px;
        border: 1px solid #eef2f7;
        transition: 0.3s ease;
    }

    .stats:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
    }

    .counter {
        font-size: 2.6rem;
        font-weight: 900;
        color: #dc2626;
    }

    .cta-box {
        background: linear-gradient(135deg, #dc2626, #7f1d1d);
        border-radius: 28px;
        padding: 70px;
        color: #fff;
        box-shadow: 0 30px 70px rgba(220, 38, 38, 0.3);
    }
</style>

<div class="hero-banner">
    <div class="hero-overlay">

        <div class="container">
            <div class="row align-items-center">

                <div class="col-md-7">
                    <h1 class="hero-title">
                        Your <span>Strategic Digital</span> Business Partner
                    </h1>

                    <p class="hero-desc mt-3 mb-4">
                        We help companies grow faster through modern consulting, workforce solutions, and digital transformation.
                    </p>

                    <a href="#" class="btn btn-modern">
                        Get Started →
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>

<div class="container py-5">

    <div class="text-center mb-5">
        <h2 class="section-title">Our Professional Services</h2>
        <p class="text-muted mt-2" style="max-width:700px; margin:auto;">
            Integrated business solutions designed to help companies scale, optimize, and succeed in competitive markets.
        </p>
    </div>

   <div class="row g-4 mb-5">

    @foreach($services as $service)

        <div class="col-md-4">
            <div class="service-card">

                <div class="service-image">
                    <img src="{{ asset('storage/' . $service->image) }}"
                         alt="{{ $service->title }}">
                </div>

                <h5 class="fw-bold">
                    {{ $service->title }}
                </h5>

                <p class="text-muted">
                    {{ $service->description }}
                </p>

            </div>
        </div>

    @endforeach

</div>
    <div class="row align-items-center mb-5">

        <div class="col-md-6">
            <h3 class="fw-bold mb-3">About Our Company</h3>
            <p class="text-muted" style="line-height:1.8;">
                We are a professional consulting company providing integrated solutions in HR, IT, manpower,
                and business development to support companies in Indonesia.
            </p>
        </div>

        <div class="col-md-6">
            <div class="about-box">
                <h6 class="fw-bold mb-3">What We Deliver</h6>
                <ul class="text-muted mb-0">
                    <li>✔ Strategic Consulting</li>
                    <li>✔ Workforce Solutions</li>
                    <li>✔ Operational Efficiency</li>
                    <li>✔ Project Management</li>
                </ul>
            </div>
        </div>

    </div>

    <div class="row g-4 text-center mb-5">

        <div class="col-md-4">
            <div class="stats">
                <div class="counter" data-target="200">0</div>
                <p class="text-muted">Clients</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stats">
                <div class="counter" data-target="12">0</div>
                <p class="text-muted">Services</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stats">
                <div class="counter" data-target="99">0</div>
                <p class="text-muted">Satisfaction %</p>
            </div>
        </div>

    </div>

    <div class="container py-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold">Our Team</h2>
        <p class="text-muted">
            Meet the professionals behind our success
        </p>
    </div>

  <div class="row g-4">

    @foreach($teams as $team)

        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-4">

                <img src="{{ asset('storage/' . $team->image) }}"
                     class="rounded-circle mx-auto mb-3"
                     width="120"
                     height="120"
                     style="object-fit: cover;">

                <h5 class="fw-bold mb-1">
                    {{ $team->name }}
                </h5>

                <p class="text-muted mb-2">
                    {{ $team->title }}
                </p>

                <p class="text-muted small">
                    {{ $team->description }}
                </p>

            </div>
        </div>

    @endforeach

</div>
</div>
    <div class="cta-box text-center">
        <h3 class="fw-bold mb-2">Let’s Build Something Great Together</h3>
        <p class="mb-4 text-white-50">
            We help businesses grow, scale, and transform in the digital era.
        </p>
        <a href="#" class="btn btn-light px-4 py-2 rounded-pill fw-semibold">
            Contact Us
        </a>
    </div>

</div>

<script>
    const counters = document.querySelectorAll('.counter');

    counters.forEach(counter => {
        counter.innerText = '0';

        const update = () => {
            const target = +counter.getAttribute('data-target');
            const current = +counter.innerText;
            const increment = target / 100;

            if (current < target) {
                counter.innerText = Math.ceil(current + increment);
                setTimeout(update, 20);
            } else {
                counter.innerText = target + '+';
            }
        };

        update();
    });
</script>

@endsection