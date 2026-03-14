@extends('layouts.modern')

@section('title', 'Book Reserves - LV Bookstore')

@push('styles')
<style>
    .reserves-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .reserves-header h1 {
        font-size: 2rem;
        font-weight: 600;
    }

    .glass-table-container {
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid var(--card-border);
        background: var(--card-bg);
        backdrop-filter: blur(10px);
    }

    .glass-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .glass-table th {
        background: rgba(0, 0, 0, 0.03);
        color: var(--text-muted);
        font-weight: 600;
        padding: 1.2rem 1.5rem;
        border-bottom: 1px solid var(--card-border);
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 1px;
    }

    .glass-table td {
        padding: 1.2rem 1.5rem;
        border-bottom: 1px solid var(--card-border);
        vertical-align: middle;
    }

    /* 3-color alternating Zebra Stripes using CSS3 :nth-child() */
    .glass-table tbody tr:nth-child(3n+1) {
        background-color: #ffffff;
    }

    .glass-table tbody tr:nth-child(3n+2) {
        background-color: #f8fafc;
        /* light gray/blue */
    }

    .glass-table tbody tr:nth-child(3n) {
        background-color: #f1f5f9;
        /* slightly darker slate */
    }

    .glass-table tbody tr:hover {
        background-color: rgba(79, 70, 229, 0.05);
        /* hover effect over the zebra */
    }

    .glass-table tbody tr:last-child td {
        border-bottom: none;
    }

    .badge-date {
        background: rgba(108, 99, 255, 0.15);
        color: #a5b4fc;
        padding: 0.4rem 0.8rem;
        border-radius: 99px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-block;
        border: 1px solid rgba(108, 99, 255, 0.3);
    }

    .animate-in {
        animation: fadeIn 0.4s ease-out forwards;
    }
</style>
@endpush

@section('content')

@if(Session::get('success'))
<div style="background: rgba(34, 197, 94, 0.08); border: 1px solid rgba(34, 197, 94, 0.35); border-radius: 16px; padding: 1.5rem 2rem; margin-bottom: 2rem; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;" class="animate-in">
    <div style="display: flex; align-items: center; gap: 0.75rem;">
        <svg style="width: 24px; height: 24px; color: #4ade80; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <span style="color: #4ade80; font-weight: 600;">{{ Session::get('success') }}</span>
    </div>
    <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
        <a href="{{ route('books.index') }}" class="btn-outline" style="font-size: 0.9rem; padding: 0.5rem 1.25rem; display: inline-flex; align-items: center; gap: 0.4rem;">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
            </svg>
            Browse Books
        </a>
        <a href="{{ route('reserve.index') }}" class="btn-primary" style="font-size: 0.9rem; padding: 0.5rem 1.25rem; display: inline-flex; align-items: center; gap: 0.4rem;">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
            </svg>
            View Reservations
        </a>
    </div>
</div>
@endif

<div class="reserves-header animate-in">
    <h1>Your Reservations</h1>
    <a class="btn-primary" href="{{ route('reserve.create') }}">Create New Reservation</a>
</div>

<div class="glass-table-container animate-in" style="animation-delay: 0.1s; opacity: 0;">
    @if(count($reserves) > 0)
    <div style="overflow-x: auto;">
        <table class="glass-table">
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Book Requested</th>
                    <th style="width: 150px;">Pickup Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reserves as $reserve)
                <tr>
                    <td style="color: var(--text-muted);">#{{ str_pad($reserve->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td style="font-weight: 600;">{{ $reserve->name }}</td>
                    <td>
                        <div style="display: flex; flex-direction: column; gap: 0.2rem;">
                            <span>{{ $reserve->phone }}</span>
                            <span style="font-size: 0.85rem; color: var(--text-muted);">{{ $reserve->email }}</span>
                        </div>
                    </td>
                    <td style="font-weight: 500; color: #e2e8f0;">{{ $reserve->item_name }}</td>
                    <td><span class="badge-date">{{ $reserve->pickup_date }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div style="padding: 4rem 2rem; text-align: center;">
        <svg style="width: 64px; height: 64px; color: var(--text-muted); margin: 0 auto 1.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
        </svg>
        <h3 style="font-size: 1.5rem; margin-bottom: 0.5rem;">No reservations found</h3>
        <p style="color: var(--text-muted); margin-bottom: 1.5rem;">You don't have any active book reservations yet.</p>
        <a class="btn-outline" href="{{ route('books.index') }}">Browse Books</a>
    </div>
    @endif
</div>

@endsection