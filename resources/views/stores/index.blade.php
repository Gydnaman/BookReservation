@extends('layouts.modern')

@php
/** @var \Illuminate\Database\Eloquent\Collection|\App\Models\Contact[] $stores */
/** @var array $photos */
@endphp

@section('title', 'Bookstores Location - LV Bookstore')

@push('styles')
<style>
    .store-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .store-header h1 {
        font-size: 2.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, #0f172a, #4f46e5);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 0.5rem;
    }

    .store-header p {
        color: var(--text-muted);
        font-size: 1.1rem;
    }

    .stores-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 2.5rem;
    }

    .store-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .store-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }

    .store-banner {
        width: 100%;
        height: 200px;
        position: relative;
        overflow: hidden;
        border-radius: 20px 20px 0 0;
    }

    .store-banner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .store-card:hover .store-banner img {
        transform: scale(1.08);
    }

    .store-details {
        padding: 2rem;
        display: flex;
        flex-direction: column;
        flex: 1;
        gap: 1rem;
        background: var(--glass-bg);
        border-radius: 0 0 20px 20px;
    }

    .store-name {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
    }

    .store-info-item {
        display: flex;
        align-items: flex-start;
        gap: 0.8rem;
        color: #475569;
        font-size: 0.95rem;
        line-height: 1.5;
    }

    .store-info-item svg {
        flex-shrink: 0;
        width: 20px;
        height: 20px;
        color: var(--primary);
        margin-top: 2px;
    }

    .store-actions {
        margin-top: auto;
        padding-top: 1.5rem;
    }

    .store-actions .btn-outline {
        width: 100%;
    }
</style>
@endpush

@section('content')
<div class="store-header" style="position: relative;">
    <div style="position: absolute; left: 0; top: 0;">
        <a href="{{ url('/') }}" class="btn-outline animate-element" style="display: inline-flex; align-items: center; gap: 0.5rem;">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            Back to Home
        </a>
    </div>

    <h1>Bookstores Location</h1>
    <p>Visit us at any of our physical bookstores across the city.</p>
</div>

<div class="stores-grid">
    @foreach($stores as $store)
    <div class="glass-card store-card">

        <div class="store-banner">
            <img src="{{ asset('Images/photos/' . ($photos[$loop->index % count($photos)] ?? 'bookstore.jpg')) }}" alt="{{ $store->store_name }}">
        </div>

        <div class="store-details">
            <h2 class="store-name">{{ $store->store_name }}</h2>

            <div class="store-info-item">
                <!-- Location Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                </svg>
                <span>{{ $store->store_address }}</span>
            </div>

            <div class="store-info-item">
                <!-- Phone Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.896-1.596-5.496-4.196-7.092-7.092l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                </svg>
                <span>{{ $store->tel_no }}</span>
            </div>

            @if($store->email)
            <div class="store-info-item">
                <!-- Email Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                </svg>
                <span>{{ $store->email }}</span>
            </div>
            @endif

        </div>

    </div>
    @endforeach
</div>
@endsection