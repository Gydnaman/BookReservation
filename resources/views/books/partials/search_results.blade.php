@if(count($books) > 0)
<table class="book-table" id="books-table">
    <thead>
        <tr>
            <th>Cover Image</th>
            <th class="sortable" data-col="title" data-type="string">Title <span class="sort-icon">↕</span></th>
            <th class="sortable" data-col="author" data-type="string">Author <span class="sort-icon">↕</span></th>
            <th class="sortable" data-col="isbn" data-type="string">ISBN <span class="sort-icon">↕</span></th>
            <th class="sortable" data-col="price" data-type="number">Price <span class="sort-icon">↕</span></th>
        </tr>
    </thead>
    <tbody>
        @foreach($books as $book)
        <tr>
            <td data-col="cover">
                @if($book->image_url)
                <img src="{{ asset($book->image_url) }}" alt="{{ $book->name }}" class="table-cover-img">
                @else
                <div style="width:60px;height:80px;background:#eee;display:flex;align-items:center;justify-content:center;color:#999;font-size:10px;text-align:center;">No Image</div>
                @endif
            </td>
            <td data-col="title">
                <a href="{{ route('books.show', $book->id ?? $book->isbn) }}" style="color: var(--primary, #4f46e5); text-decoration: none; font-weight: bold;">
                    {{ $book->name }}
                </a>
            </td>
            <td data-col="author">{{ $book->author }}</td>
            <td data-col="isbn">{{ $book->isbn }}</td>
            <td data-col="price">${{ number_format($book->price, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
</table>

<div class="pagination-footer glass-card">
    <div class="pagination-info" style="color: #64748b; font-size: 0.95rem;">
        Showing page <strong>{{ $books->currentPage() }}</strong> of <strong>{{ $books->lastPage() }}</strong>
        <span style="color: #94a3b8; margin-left: 0.25rem;">(Total: <strong>{{ $books->total() }}</strong> books)</span>
    </div>
    <div class="pagination-links">
        {{ $books->withQueryString()->links('pagination::bootstrap-4') }}
    </div>
</div>

<style>
    /* Outer Consolidated Footer Card */
    .pagination-footer {
        display: flex;
        flex-wrap: wrap;
        /* Allows wrapping on very tiny screens but stays inline mostly */
        justify-content: space-between;
        align-items: center;
        margin-top: 1.5rem;
        padding: 0.75rem 1.5rem;
        background: var(--card-bg);
        border: 1px solid var(--card-border);
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        gap: 1rem;
    }

    /* Transparent inner list */
    .pagination {
        display: flex !important;
        flex-wrap: nowrap !important;
        align-items: center;
        list-style: none;
        padding: 0 !important;
        margin: 0 !important;
        gap: 0.25rem;
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
    }

    /* Reset Bootstrap margin/border/radius leaks */
    .pagination .page-item {
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        background: transparent !important;
    }

    .pagination .page-item:first-child .page-link,
    .pagination .page-item:last-child .page-link {
        border-radius: 8px !important;
        margin: 0 !important;
    }

    .pagination .page-link {
        display: flex !important;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 10px;
        margin: 0 !important;
        border-radius: 8px !important;
        background: transparent !important;
        border: none !important;
        color: var(--text-muted);
        text-decoration: none;
        font-weight: 500;
        transition: all 0.2s;
        box-shadow: none !important;
    }

    /* Active State (Current Page) */
    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, var(--primary) 0%, #d946ef 100%) !important;
        color: white !important;
        box-shadow: 0 4px 10px rgba(79, 70, 229, 0.3) !important;
    }

    /* Hover State */
    .pagination .page-link:hover:not(.active) {
        background: rgba(241, 245, 249, 1) !important;
        color: var(--primary) !important;
    }

    /* Disabled State (At bounds) */
    .pagination .page-item.disabled .page-link {
        opacity: 0.4;
        cursor: not-allowed;
        background: transparent !important;
        color: var(--text-muted) !important;
    }
</style>
@else
<div style="padding: 2rem; text-align: center; color: #64748b;">
    <p>No books found matching your search.</p>
</div>
@endif