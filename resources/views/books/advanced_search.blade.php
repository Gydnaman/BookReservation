@extends('layouts.modern')

@php
/** @var \Illuminate\Pagination\LengthAwarePaginator|\App\Models\Book[] $books */
/** @var bool $hasSearch */
@endphp

@section('title', 'Advanced Search - LV Bookstore')

@push('styles')
<style>
    .search-panel {
        padding: 2.5rem;
        margin-bottom: 3rem;
        border-radius: 16px;
    }

    .search-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .form-group label {
        font-size: 0.95rem;
        color: var(--text-main);
        font-weight: 600;
    }

    .form-control {
        width: 100%;
        background: rgba(0, 0, 0, 0.03);
        border: 1px solid var(--card-border);
        color: var(--text-main);
        padding: 0.8rem 1.2rem;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        font-family: 'Outfit', sans-serif;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
    }

    .search-header {
        margin-bottom: 2rem;
        text-align: center;
    }

    .search-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--text-main), var(--primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 1rem;
    }

    .search-header p {
        color: var(--text-muted);
        font-size: 1.1rem;
    }

    .results-heading {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        color: var(--text-main);
        border-bottom: 2px solid var(--card-border);
        padding-bottom: 0.5rem;
    }

    /* Table Styles from Index */
    .book-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1rem;
    }

    .book-table th {
        background: rgba(241, 245, 249, 0.5);
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        border-bottom: 2px solid rgba(203, 213, 225, 0.5);
    }

    .book-table td {
        padding: 1rem;
        border-bottom: 1px solid rgba(226, 232, 240, 0.5);
        vertical-align: middle;
    }

    .book-table tbody tr:nth-child(3n+1) {
        background-color: rgba(255, 255, 255, 0.4);
    }

    .book-table tbody tr:nth-child(3n+2) {
        background-color: rgba(248, 250, 252, 0.4);
    }

    .book-table tbody tr:nth-child(3n) {
        background-color: rgba(241, 245, 249, 0.4);
    }

    .table-cover-img {
        width: 60px;
        height: 80px;
        object-fit: cover;
        border-radius: 4px;
        cursor: pointer;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s;
    }

    .table-cover-img:hover {
        transform: scale(1.05);
    }
</style>
@endpush

@section('content')

<div style="display: flex; gap: 1rem; margin-bottom: 2rem;">
    <a href="{{ url('/') }}" class="btn-outline animate-element" style="display: inline-flex; align-items: center; gap: 0.5rem;">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
        </svg>
        Back to Home
    </a>
    <a href="{{ route('books.index') }}" class="btn-outline animate-element" style="display: inline-flex; align-items: center; gap: 0.5rem;">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Back to Books
    </a>
</div>

<div class="search-header">
    <h1>Advanced Search</h1>
    <p>Find your perfect book by combining multiple search criteria</p>
</div>

<div class="glass-card search-panel">
    <form action="{{ route('books.advanced-search') }}" method="GET">
        <div class="search-grid">
            <div class="form-group">
                <label for="name">Book Title</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ request('name') }}" placeholder="e.g. The Great Gatsby">
            </div>

            <div class="form-group">
                <label for="author">Author</label>
                <input type="text" name="author" id="author" class="form-control" value="{{ request('author') }}" placeholder="e.g. F. Scott Fitzgerald">
            </div>

            <div class="form-group">
                <label for="isbn">ISBN</label>
                <input type="text" name="isbn" id="isbn" class="form-control" value="{{ request('isbn') }}" placeholder="e.g. 978-0743273565">
            </div>
        </div>

        <div style="text-align: right;">
            <a href="{{ route('books.advanced-search') }}" class="btn-outline" style="margin-right: 1rem;">Clear</a>
            <button type="submit" class="btn-primary" style="padding: 0.8rem 2.5rem;">
                <span style="display: flex; align-items: center; gap: 0.5rem;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Search
                </span>
            </button>
        </div>
    </form>
</div>

@if($hasSearch)
<h2 class="results-heading">Search Results ({{ $books->total() }})</h2>

@if($books->total() > 0)
<!-- Reusing the exact same grid partial -->
@include('books.partials.search_results', ['books' => $books])
@else
<div style="text-align: center; padding: 4rem; background: rgba(0,0,0,0.02); border-radius: 16px; border: 1px dashed var(--card-border);">
    <svg width="64" height="64" fill="none" stroke="var(--text-muted)" viewBox="0 0 24 24" style="margin: 0 auto 1.5rem; opacity: 0.5;">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
    </svg>
    <h3 style="color: var(--text-main); font-size: 1.25rem; font-weight: 600; margin-bottom: 0.5rem;">No books found</h3>
    <p style="color: var(--text-muted);">We couldn't find any books matching your criteria. Try adjusting your search filters.</p>
</div>
@endif
@else
<div style="text-align: center; padding: 4rem; background: rgba(79, 70, 229, 0.03); border-radius: 16px; border: 1px dashed rgba(79, 70, 229, 0.2);">
    <svg width="64" height="64" fill="none" stroke="var(--primary)" viewBox="0 0 24 24" style="margin: 0 auto 1.5rem; opacity: 0.8;">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
    </svg>
    <h3 style="color: var(--primary); font-size: 1.25rem; font-weight: 600; margin-bottom: 0.5rem;">Ready to search</h3>
    <p style="color: var(--text-muted);">Enter your search criteria above to find specific books in our collection.</p>
</div>
@endif

<!-- Image Popup Modal -->
<div id="image-modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.85); backdrop-filter: blur(8px);">
    <span class="close-btn" style="position: absolute; top: 25px; right: 35px; color: #334155; font-size: 40px; font-weight: 300; cursor: pointer; transition: 0.3s;">&times;</span>
    <img class="modal-content" id="modal-img" alt="Book Cover Image" style="margin: auto; display: block; max-width: 90%; max-height: 85vh; border-radius: 12px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.2); position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Image popup logic for the partial
        $(document).on('click', '.book-cover-trigger', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var fullImgUrl = $(this).data('full-image');
            $('#modal-img').attr('src', fullImgUrl);
            $('#image-modal').fadeIn(200);
        });

        // Close the image popup
        $('.close-btn, #image-modal').on('click', function() {
            $('#image-modal').fadeOut(200);
        });

        $('#modal-img').on('click', function(e) {
            e.stopPropagation();
        });
    });
</script>
@endpush