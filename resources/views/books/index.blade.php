@extends('layouts.modern')

@section('title', 'Browse Books - LV Bookstore')

@push('styles')
<style>
  /* Base Layout */
  .book-browser-container {
    display: flex;
    gap: 2rem;
    align-items: flex-start;
  }

  aside.search-sidebar {
    width: 300px;
    flex-shrink: 0;
    padding: 1.5rem;
  }

  article.book-content {
    flex: 1;
    padding: 2rem;
    overflow-x: auto;
  }

  /* Search Panel */
  .form-group {
    margin-bottom: 1rem;
  }

  .form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: bold;
  }

  .form-control {
    width: 100%;
    padding: 0.8rem;
    border-radius: 8px;
    border: 1px solid var(--card-border);
    background: var(--glass-bg);
    font-family: inherit;
  }

  .btn-search {
    width: 100%;
    padding: 0.8rem;
    background: linear-gradient(135deg, var(--primary, #4f46e5) 0%, #d946ef 100%);
    background-size: 200% auto;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(79, 70, 229, 0.2);
  }

  .btn-search:hover {
    background-position: right center;
    box-shadow: 0 6px 20px rgba(79, 70, 229, 0.35);
    transform: translateY(-1px);
  }

  /* Table Styles */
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
    cursor: pointer;
    position: relative;
    user-select: none;
  }

  .book-table th:hover {
    background: rgba(226, 232, 240, 0.7);
  }

  .book-table th::after {
    content: '';
    position: absolute;
    right: 8px;
    color: #94a3b8;
  }

  .book-table td {
    padding: 1rem;
    border-bottom: 1px solid rgba(226, 232, 240, 0.5);
    vertical-align: middle;
  }

  /* 3-Color Zebra Striping */
  .book-table tbody tr:nth-child(3n+1) {
    background-color: rgba(255, 255, 255, 0.4);
  }

  .book-table tbody tr:nth-child(3n+2) {
    background-color: rgba(248, 250, 252, 0.4);
  }

  .book-table tbody tr:nth-child(3n) {
    background-color: rgba(241, 245, 249, 0.4);
  }

  /* Cover Image in Table */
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

  /* Modal */
  #image-modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.8);
    backdrop-filter: blur(5px);
  }

  .modal-content {
    margin: auto;
    display: block;
    width: auto;
    height: auto;
    max-width: 90vw;
    max-height: 85vh;
    margin-top: 5vh;
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
    object-fit: contain;
  }

  .modal-header {
    position: absolute;
    top: 20px;
    right: 30px;
  }

  .close-btn {
    color: white;
    font-size: 35px;
    font-weight: bold;
    cursor: pointer;
    text-decoration: none;
    padding: 10px;
    background: rgba(0, 0, 0, 0.5);
    border-radius: 50%;
    width: 50px;
    height: 50px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }

  .close-btn:hover {
    background: rgba(255, 0, 0, 0.8);
  }
</style>
@endpush

@section('content')
<div class="book-browser-container">
  <aside class="search-sidebar glass-card">
    <a href="{{ url('/') }}" class="btn-outline animate-element" style="display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 2rem; width: 100%; justify-content: center;">
      <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
      </svg>
      Back to Home
    </a>
    <h2>Search Library</h2>
    <p style="color: #64748b; margin-bottom: 1.5rem; font-size: 0.9rem;">Find exactly what you're looking for.</p>

    <div class="form-group">
      <label for="search-input">Keyword (Title, Author, ISBN)</label>
      <input type="text" id="search-input" class="form-control" placeholder="Search...">
    </div>
    <button id="search-btn" class="btn-search">Search Books</button>
  </aside>

  <article class="book-content glass-card">
    <h2>Book Catalog</h2>
    <div id="results-area">
      <div id="search-results-container">
        @include('books.partials.search_results', ['books' => $books])
      </div>
    </div>
  </article>
</div>

<!-- Image Popup Modal -->
<div id="image-modal">
  <div class="modal-header">
    <a href="#" id="close-modal-link" class="close-btn">&times;</a>
  </div>
  <img class="modal-content" id="modal-img" alt="Book Cover Image">
</div>
@endsection

@push('scripts')
<script>
  $(document).ready(function() {

    // Live Search on typing (with debounce)
    let searchTimeout = null;
    $('#search-input').on('keyup', function(e) {
      if (e.keyCode === 13) {
        clearTimeout(searchTimeout);
        performSearch();
      } else {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(performSearch, 500);
      }
    });

    // AJAX Search on Button Click
    $('#search-btn').on('click', function(e) {
      e.preventDefault();
      performSearch();
    });

    function performSearch() {
      var query = $('#search-input').val();
      $('#search-results-container').css('opacity', '0.5');

      $.ajax({
        url: "{{ route('books.search') }}",
        type: "GET",
        data: {
          q: query
        },
        success: function(response) {
          $('#search-results-container').html(response).css('opacity', '1');
          // Reset sort icons on new search load
          $('.sortable').data('dir', '').find('.sort-icon').text('↕');
        },
        error: function(xhr) {
          console.error("Error occurred while searching", xhr.responseText);
          $('#search-results-container').css('opacity', '1');
        }
      });
    }

    // AJAX Pagination Intercept
    $(document).on('click', '.pagination a', function(e) {
      e.preventDefault();
      var url = $(this).attr('href');
      var query = $('#search-input').val();

      // Append current search query to pagination URL if it isn't empty
      if (query) {
        url += (url.indexOf('?') !== -1 ? '&' : '?') + 'q=' + encodeURIComponent(query);
      }

      $('#search-results-container').css('opacity', '0.5');

      $.ajax({
        url: url,
        type: "GET",
        success: function(response) {
          $('#search-results-container').html(response).css('opacity', '1');
        },
        error: function(xhr) {
          console.error("Pagination load failed", xhr.responseText);
          $('#search-results-container').css('opacity', '1');
        }
      });
    });

    // Client-Side Table Sorting using jQuery
    $(document).on('click', 'th.sortable', function() {
      var table = $(this).closest('table');
      var tbody = table.find('tbody');
      var rows = tbody.find('tr').toArray();
      var column = $(this).data('col');
      var type = $(this).data('type'); // 'string' or 'number'

      // Determine current sort direction, default to asc
      var direction = $(this).data('dir') === 'asc' ? 'desc' : 'asc';

      // Reset direction on all headers
      table.find('th').data('dir', '').find('.sort-icon').html('↕');

      // Set direction on current header
      $(this).data('dir', direction);
      $(this).find('.sort-icon').html(direction === 'asc' ? '↑' : '↓');

      rows.sort(function(a, b) {
        var valA = $(a).find('td[data-col="' + column + '"]').text().trim();
        var valB = $(b).find('td[data-col="' + column + '"]').text().trim();

        if (type === 'number') {
          valA = parseFloat(valA.replace(/[^0-9.-]+/g, ""));
          valB = parseFloat(valB.replace(/[^0-9.-]+/g, ""));
          if (isNaN(valA)) valA = 0;
          if (isNaN(valB)) valB = 0;
        } else {
          valA = valA.toLowerCase();
          valB = valB.toLowerCase();
        }

        if (valA < valB) return direction === 'asc' ? -1 : 1;
        if (valA > valB) return direction === 'asc' ? 1 : -1;
        return 0;
      });

      // Re-append sorted rows to tbody
      $.each(rows, function(index, row) {
        tbody.append(row);
      });

      // 3-color Zebra CSS continues to work transparently because it is based on DOM order.
    });

    // Image Popup Modal
    $(document).on('click', '.table-cover-img', function(e) {
      e.preventDefault();
      var fullImgUrl = $(this).attr('src');
      $('#modal-img').attr('src', fullImgUrl);
      $('#image-modal').fadeIn(300);
    });

    // Close modal using link
    $('#close-modal-link').on('click', function(e) {
      e.preventDefault();
      $('#image-modal').fadeOut(300);
    });

    // Close modal when clicking outside image
    $('#image-modal').on('click', function(e) {
      if (e.target.id === 'image-modal') {
        $(this).fadeOut(300);
      }
    });
  });
</script>
@endpush