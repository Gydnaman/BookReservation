@extends('layouts.modern')

@section('title', 'Request Reservation - LV Bookstore')

@push('styles')
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<style>
    .form-container {
        max-width: 650px;
        margin: 2rem auto 4rem;
        padding: 3rem;
    }

    .form-header {
        text-align: center;
        margin-bottom: 2.5rem;
    }

    .form-header h1 {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .form-header p {
        color: var(--text-muted);
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--text-main);
    }

    .form-control {
        width: 100%;
        background: rgba(0, 0, 0, 0.03);
        border: 1px solid var(--card-border);
        color: var(--text-main);
        padding: 0.9rem 1.2rem;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        font-family: 'Outfit', sans-serif;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(108, 99, 255, 0.2);
    }

    .form-text {
        display: block;
        font-size: 0.85rem;
        color: var(--text-muted);
        margin-top: 0.5rem;
    }

    .alert-danger {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.3);
        color: #f87171;
        padding: 1.5rem;
        border-radius: 12px;
        margin-bottom: 2rem;
    }

    .alert-danger ul {
        margin-top: 0.5rem;
        margin-left: 1.5rem;
    }

    /* jQuery UI overrides for light theme */
    .ui-widget-content {
        background: #ffffff;
        color: #0f172a;
        border: 1px solid var(--card-border);
        border-radius: 12px;
        padding: 0.5rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .ui-widget-header {
        background: transparent;
        border: none;
        border-bottom: 1px solid var(--card-border);
        color: #0f172a;
    }

    .ui-state-default,
    .ui-widget-content .ui-state-default {
        background: transparent;
        border: 1px solid transparent;
        color: #334155;
        text-align: center;
        border-radius: 6px;
    }

    .ui-state-hover,
    .ui-widget-content .ui-state-hover {
        background: rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(0, 0, 0, 0.1);
        color: #0f172a;
    }

    .ui-state-active,
    .ui-widget-content .ui-state-active {
        background: var(--primary);
        color: white;
        border: 1px solid var(--primary-hover);
    }

    .animate-in {
        animation: fadeIn 0.4s ease-out forwards;
    }
</style>
@endpush

@section('content')

@if(request('book_id'))
<a href="{{ route('books.show', request('book_id')) }}" class="btn-outline animate-in" style="margin-bottom: 1rem; display: inline-flex; align-items: center; gap: 0.5rem;">
    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
    </svg>
    Back to Book
</a>
@endif

<div class="glass-card form-container animate-in" style="animation-delay: 0.1s; opacity: 0;">
    <div class="form-header">
        <h1>Request Reservation</h1>
        <p>Fill out the form below to reserve your book for pickup</p>
    </div>

    @if ($errors->any())
    <div class="alert-danger">
        <strong>Whoops! Please review your input:</strong>
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('reserve.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="e.g. John Doe" value="{{ old('name') }}">
            <span class="form-text">At least 6 alphanumeric characters.</span>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="text" name="phone" id="phone" class="form-control" placeholder="e.g. 98765432" value="{{ old('phone') }}">
                <span class="form-text">Exactly 8 numbers.</span>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="e.g. john@example.com" value="{{ old('email') }}">
            </div>
        </div>

        <div class="form-group">
            <label for="item_name">Book Title</label>
            <input type="text" name="item_name" id="item_name" class="form-control" placeholder="The title of the book you want to reserve" value="{{ request('item_name') ?? old('item_name') }}">
            <span class="form-text">At least 6 characters.</span>
        </div>

        <div class="form-group" style="margin-bottom: 2.5rem;">
            <label for="pickup_date">Pickup Date</label>
            <div style="position: relative;">
                <input type="text" name="pickup_date" id="pickup_date" class="form-control" placeholder="Select a date for pickup" value="{{ old('pickup_date') }}">
                <svg style="position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none;" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
        </div>

        <button type="submit" class="btn-primary" style="width: 100%; height: 50px; font-size: 1.1rem;">
            Confirm Reservation
        </button>
    </form>
</div>

@endsection

@push('scripts')
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script>
    $(function() {
        $("#pickup_date").datepicker({
            dateFormat: 'yy-mm-dd',
            minDate: 0
        });
    });
</script>
@endpush