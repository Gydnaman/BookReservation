@extends('layouts.modern')

@section('title', $book->name . ' - LV Bookstore')

@push('styles')
<style>
        .book-detail-container {
                display: grid;
                grid-template-columns: 1fr 2fr;
                gap: 3rem;
                margin-top: 2rem;
        }

        @media (max-width: 900px) {
                .book-detail-container {
                        grid-template-columns: 1fr;
                }
        }

        .book-cover-large {
                width: 100%;
                border-radius: 16px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
                border: 1px solid var(--card-border);
        }

        .price-box {
                background: rgba(79, 70, 229, 0.1);
                border: 1px solid rgba(79, 70, 229, 0.2);
                border-radius: 16px;
                padding: 1.5rem;
                margin-top: 2rem;
                font-family: inherit;
        }

        .price-label {
                font-size: 0.95rem;
                color: var(--text-muted);
                text-transform: uppercase;
                letter-spacing: 1px;
        }

        .price-value {
                font-size: 2.5rem;
                font-weight: 800;
                color: var(--primary);
                margin: 0.5rem 0;
        }

        .detail-table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 2rem;
        }

        .detail-table th,
        .detail-table td {
                padding: 1rem 0;
                border-bottom: 1px solid var(--card-border);
                text-align: left;
        }

        .detail-table th {
                color: var(--text-muted);
                font-weight: 500;
                width: 30%;
        }

        .detail-table td {
                font-weight: 600;
        }

        .action-buttons {
                display: flex;
                gap: 1rem;
                margin-top: 2rem;
        }

        .gallery-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
                gap: 1rem;
                margin-top: 2rem;
        }

        .gallery-img {
                width: 100%;
                aspect-ratio: 1;
                object-fit: cover;
                border-radius: 8px;
                cursor: pointer;
                border: 2px solid transparent;
                transition: all 0.2s;
        }

        .gallery-img:hover {
                border-color: var(--primary);
                transform: scale(1.05);
        }

        /* Used for fade in animation */
        .animate-element {
                animation: fadeIn 0.4s ease-out forwards;
                opacity: 0;
        }

        .delay-1 {
                animation-delay: 0.1s;
        }

        .delay-2 {
                animation-delay: 0.2s;
        }

        .delay-3 {
                animation-delay: 0.3s;
        }

        /* Review Section */
        .reviews-section {
                margin-top: 4rem;
                animation: fadeIn 0.4s ease-out forwards;
                opacity: 0;
                animation-delay: 0.4s;
        }

        .review-form {
                background: rgba(255, 255, 255, 0.4);
                border: 1px solid var(--card-border);
                border-radius: 16px;
                padding: 2rem;
                margin-bottom: 3rem;
        }

        .star-rating {
                display: flex;
                flex-direction: row-reverse;
                justify-content: flex-end;
                gap: 0.5rem;
        }

        .star-rating input {
                display: none;
        }

        .star-rating label {
                font-size: 2rem;
                color: #cbd5e1;
                cursor: pointer;
                transition: color 0.2s;
        }

        .star-rating input:checked~label,
        .star-rating label:hover,
        .star-rating label:hover~label {
                color: #fbbf24;
        }

        .review-card {
                background: var(--card-bg);
                border: 1px solid var(--card-border);
                border-radius: 12px;
                padding: 1.5rem;
                margin-bottom: 1rem;
                display: flex;
                flex-direction: column;
                gap: 0.5rem;
        }

        .review-meta {
                display: flex;
                justify-content: space-between;
                align-items: center;
        }

        .reviewer-name {
                font-weight: 600;
                color: var(--text-main);
        }

        .review-date {
                font-size: 0.85rem;
                color: var(--text-muted);
        }

        .review-stars {
                color: #fbbf24;
                font-size: 1.1rem;
        }
</style>
@endpush

@section('content')

@if(session()->get('success'))
<div style="background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); color: #4ade80; padding: 1rem 1.5rem; border-radius: 12px; margin-bottom: 2rem;" class="animate-element">
        {{ session()->get('success') }}
</div>
@endif

<a href="{{ route('books.index') }}" class="btn-outline animate-element" style="margin-bottom: 2rem; display: inline-flex; align-items: center; gap: 0.5rem;">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Back to Books
</a>

<div class="book-detail-container">
        <!-- Left Column: Image -->
        <div class="animate-element delay-1">
                @if($book->image_url)
                <img src="{{ asset($book->image_url) }}" alt="{{ $book->name }}" class="book-cover-large">
                @else
                <div class="book-cover-large" style="aspect-ratio: 2/3; background: rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center; color: var(--text-muted); flex-direction: column; gap: 1rem;">
                        <svg width="64" height="64" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                        <span>No Image Available</span>
                </div>
                @endif
        </div>

        <!-- Right Column: Details -->
        <div class="glass-card animate-element delay-2" style="padding: 3rem;">
                <h1 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 0.5rem; line-height: 1.2;">{{ $book->name }}</h1>
                <p style="font-size: 1.2rem; color: var(--text-muted);">by {{ $book->author }}</p>

                <div class="price-box">
                        <div class="price-label">Price</div>
                        <div class="price-value" id="newPrice_label">HKD ${{ number_format($book->price, 2) }}</div>

                        <div style="display: flex; gap: 1rem; align-items: center; margin-top: 1rem;">
                                <label for="currency_convert2" style="color: var(--text-muted); font-size: 0.9rem;">Exchange Rate (Ref):</label>
                                <input type="hidden" id="HK_price" value="{{ $book->price }}">
                                <select id="currency_convert2" onchange="currency_translate2()" style="background: rgba(0,0,0,0.3); color: white; border: 1px solid var(--card-border); padding: 0.4rem 0.8rem; border-radius: 8px; font-family: inherit; font-size: 0.9rem;">
                                        <option value="no" selected="selected">Select Currency</option>
                                        <option label="HKD" value="1.00000000HKD">HKD</option>
                                        <option label="USD" value="0.12840000USD">USD</option>
                                        <option label="RMB" value="0.89920002RMB">RMB</option>
                                        <option label="TWD" value="3.90300012TWD">TWD</option>
                                        <option label="JPY" value="13.17300034JPY">JPY</option>
                                        <option label="CAD" value="0.12909999CAD">CAD</option>
                                        <option label="EUR" value="0.08190000EUR">EUR</option>
                                </select>
                        </div>
                </div>

                <table class="detail-table">
                        <tbody>
                                <tr>
                                        <th>Publisher</th>
                                        <td>{{ $book->publisher }}</td>
                                </tr>
                                <tr>
                                        <th>ISBN</th>
                                        <td style="font-family: monospace; font-size: 1.1rem;">{{ $book->isbn }}</td>
                                </tr>
                                <tr>
                                        <th>Language</th>
                                        <td>{{ $book->language }}</td>
                                </tr>
                                <tr>
                                        <th>Pages</th>
                                        <td>{{ $book->pages }}</td>
                                </tr>
                                <tr>
                                        <th>Edition</th>
                                        <td>{{ $book->edition }}</td>
                                </tr>
                                <tr>
                                        <th>Binding</th>
                                        <td>{{ $book->binding }}</td>
                                </tr>
                        </tbody>
                </table>

                @if($book->description)
                <div style="margin-top: 2.5rem;">
                        <h3 style="margin-bottom: 1rem; color: var(--text-muted);">Description</h3>
                        <p style="line-height: 1.7; font-weight: 300;">{{ $book->description }}</p>
                </div>
                @endif

                <div class="action-buttons">
                        <a href="{{ route('reserve.create') }}?book_id={{ $book->id }}&item_name={{ urlencode($book->name) }}" class="btn-primary" style="flex: 1; text-align: center; font-size: 1.1rem;">Reserve this Book</a>
                </div>
        </div>
</div>

<div class="reviews-section">
        <h2 style="margin-bottom: 1.5rem; font-size: 2rem;">Community Reviews</h2>

        @auth
        <div class="review-form">
                <h3 style="margin-bottom: 1rem;">Leave a Review</h3>
                <form action="{{ route('books.review.store', $book) }}" method="POST">
                        @csrf
                        <div style="margin-bottom: 1rem;">
                                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted); font-weight: 500;">Rating</label>
                                <div class="star-rating">
                                        <input type="radio" id="star5" name="rating" value="5" required />
                                        <label for="star5" title="5 stars">★</label>
                                        <input type="radio" id="star4" name="rating" value="4" />
                                        <label for="star4" title="4 stars">★</label>
                                        <input type="radio" id="star3" name="rating" value="3" />
                                        <label for="star3" title="3 stars">★</label>
                                        <input type="radio" id="star2" name="rating" value="2" />
                                        <label for="star2" title="2 stars">★</label>
                                        <input type="radio" id="star1" name="rating" value="1" />
                                        <label for="star1" title="1 star">★</label>
                                </div>
                        </div>
                        <div style="margin-bottom: 1.5rem;">
                                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted); font-weight: 500;">Comment (Optional)</label>
                                <textarea name="comment" rows="4" style="width: 100%; border-radius: 8px; border: 1px solid var(--card-border); padding: 0.8rem; font-family: inherit; background: rgba(255,255,255,0.8);" placeholder="What did you think of the book?"></textarea>
                        </div>
                        <button type="submit" class="btn-primary" style="padding: 0.7rem 1.8rem; font-size: 1rem;">Submit Review</button>
                </form>
        </div>
        @else
        <div class="review-form" style="text-align: center; padding: 3rem;">
                <p style="color: var(--text-muted); margin-bottom: 1rem; font-size: 1.1rem;">Please log in to leave a review.</p>
                <a href="{{ route('login') }}" class="btn-primary" style="display: inline-block;">Log In</a>
        </div>
        @endauth

        <div class="reviews-list">
                @forelse($book->reviews()->latest()->get() as $review)
                <div class="review-card">
                        <div class="review-meta">
                                <div class="reviewer-name">{{ $review->user->name }}</div>
                                <div class="review-date">{{ $review->created_at->diffForHumans() }}</div>
                        </div>
                        <div class="review-stars">
                                {!! str_repeat('★', $review->rating) !!}{!! str_repeat('☆', 5 - $review->rating) !!}
                        </div>
                        @if($review->comment)
                        <p style="margin-top: 0.5rem; line-height: 1.5;">{{ $review->comment }}</p>
                        @endif
                </div>
                @empty
                <div style="text-align: center; padding: 2rem; background: var(--card-bg); border-radius: 12px; border: 1px dashed var(--card-border);">
                        <p style="color: var(--text-muted); font-style: italic;">No reviews yet. Be the first to review this book!</p>
                </div>
                @endforelse
        </div>
</div>

@endsection

@push('scripts')
<script>
        function currency_translate2() {
                var currencySelect = document.getElementById('currency_convert2');

                if (currencySelect.value !== "no") {
                        var currency_value = currencySelect.value;
                        var code = currency_value.substring(currency_value.length - 3, currency_value.length);
                        var rate = parseFloat(currency_value.substring(0, currency_value.length - 3));

                        var HK_price = parseFloat(document.getElementById('HK_price').value);
                        var final_price = rate * HK_price;

                        document.getElementById('newPrice_label').innerHTML = code + ' $' + final_price.toFixed(2);
                }
        }
</script>
@endpush