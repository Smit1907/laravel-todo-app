@extends('layouts.app')

@section('content')

<style>
.hero {
    text-align: center;
    padding: 80px 20px;
}

.hero-title {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 15px;
}

.hero-sub {
    font-size: 1.2rem;
    color: gray;
    margin-bottom: 30px;
}

.dark-mode .hero-sub {
    color: #bbb;
}

/* Buttons */
.hero-btn {
    padding: 12px 25px;
    font-size: 16px;
}

/* Card effect */
.hero-box {
    max-width: 600px;
    margin: auto;
    border-radius: 20px;
}
</style>

<div class="hero">

    <div class="glass hero-box p-5 shadow">

        <div class="hero-title">
            🚀 Manage Your Tasks Smarter
        </div>

        <div class="hero-sub">
            Simple. Fast. Beautiful Todo system built for productivity.
        </div>

        @guest

            <a href="/login" class="btn btn-premium hero-btn me-2">
                🔐 Login
            </a>

            <a href="/register" class="btn btn-outline-primary hero-btn">
                ✨ Get Started
            </a>

        @endguest

        @auth

            <a href="/todos" class="btn btn-premium hero-btn">
                📋 Go to Dashboard
            </a>

        @endauth

    </div>

</div>

@endsection