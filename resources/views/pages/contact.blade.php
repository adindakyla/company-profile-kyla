@extends('layouts.app')

@section('title', 'Contact')

@section('content')

<style>
    body {
        background: #f5f7fb;
        font-family: 'Inter', sans-serif;
    }

    .hero-contact {
        padding: 80px 0 50px;
    }

    .hero-box {
        background: linear-gradient(135deg, #7a0c0c, #b91c1c);
        color: white;
        border-radius: 24px;
        padding: 50px;
        position: relative;
        overflow: hidden;
    }

    .hero-box::after {
        content: "";
        position: absolute;
        width: 500px;
        height: 500px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 50%;
        top: -200px;
        right: -200px;
    }

    .hero-title {
        font-size: 2.4rem;
        font-weight: 800;
        letter-spacing: -0.5px;
    }

    .hero-sub {
        opacity: 0.9;
        max-width: 600px;
        margin-top: 10px;
        line-height: 1.6;
    }

    .grid {
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        gap: 24px;
        margin-top: 30px;
    }

    .card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    .title {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 18px;
        color: #111827;
    }

    .info-tile {
        padding: 14px;
        border-radius: 14px;
        background: #f9fafb;
        margin-bottom: 12px;
        transition: 0.25s;
    }

    .info-tile:hover {
        transform: translateY(-3px);
        background: #fff;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
    }

    .label {
        font-size: 11px;
        color: #9ca3af;
    }

    .value {
        font-size: 14px;
        font-weight: 600;
        color: #1f2937;
        margin-top: 4px;
    }

    .input {
        width: 100%;
        padding: 12px 14px;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        background: #f9fafb;
        outline: none;
        transition: 0.2s;
        font-size: 14px;
    }

    .input:focus {
        border-color: #b91c1c;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(185, 28, 28, 0.08);
    }

    .group {
        margin-bottom: 14px;
    }

    label {
        font-size: 12px;
        color: #6b7280;
        margin-bottom: 6px;
        display: block;
    }

    textarea {
        resize: none;
    }

    .btn {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 12px;
        background: linear-gradient(135deg, #7a0c0c, #b91c1c);
        color: white;
        font-weight: 700;
        cursor: pointer;
        transition: 0.25s;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 30px rgba(185, 28, 28, 0.25);
    }

    /* MAP */
    .map {
        margin-top: 24px;
        border-radius: 20px;
        overflow: hidden;
    }

    iframe {
        width: 100%;
        height: 320px;
        border: none;
    }

    @media (max-width: 900px) {
        .grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="container hero-contact">

    <div class="hero-box">

        <h1 class="hero-title">Let’s Connect with Our HR Team</h1>

        <p class="hero-sub">
            We help companies and professionals with recruitment, manpower solutions,
            and workforce management. Reach out anytime — we’re ready to support you.
        </p>

    </div>

    <!-- GRID -->
    <div class="grid">

        <!-- LEFT INFO -->
        <div class="card">

            <div class="title">Contact Information</div>

            <div class="info-tile">
                <div class="label">Email</div>
                <div class="value">support@hrsolutions.id</div>
            </div>

            <div class="info-tile">
                <div class="label">Call Center</div>
                <div class="value">+62 800 123 456</div>
            </div>

            <div class="info-tile">
                <div class="label">Head Office</div>
                <div class="value">Jakarta, Indonesia</div>
            </div>

            <div class="info-tile">
                <div class="label">Support</div>
                <div class="value">24/7 Active HR Support</div>
            </div>

        </div>

        <div class="card">

            <div class="title">Send Message</div>

            <form>

                <div class="group">
                    <label>Full Name</label>
                    <input class="input" type="text" placeholder="Your name">
                </div>

                <div class="group">
                    <label>Email</label>
                    <input class="input" type="email" placeholder="Your email">
                </div>

                <div class="group">
                    <label>Message</label>
                    <textarea class="input" rows="5" placeholder="Write your message..."></textarea>
                </div>

                <button class="btn">Send Message</button>

            </form>

        </div>

    </div>

    <div class="map card mt-4">
        <div class="title">Office Location</div>
        <iframe src="https://www.google.com/maps?q=Jakarta&output=embed"></iframe>
    </div>

</div>

@endsection