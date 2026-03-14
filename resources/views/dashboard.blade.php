<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - {{ config('app.name', 'LV Bookstore') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --bg-color: #f8fafc;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --card-bg: rgba(255, 255, 255, 0.7);
            --card-border: rgba(203, 213, 225, 0.6);
            --glass-bg: rgba(255, 255, 255, 0.85);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            background-image: linear-gradient(135deg, #f0f9ff 0%, #e0e7ff 40%, #fae8ff 100%);
            background-attachment: fixed;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 6%;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            background: var(--glass-bg);
            border-bottom: 1px solid var(--card-border);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-size: 1.75rem;
            font-weight: 800;
            background: linear-gradient(135deg, #0f172a, #4f46e5);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
            align-items: center;
        }

        .nav-links a.link {
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 400;
            transition: all 0.3s ease;
            font-size: 1.05rem;
            position: relative;
        }

        .nav-links a.link:hover {
            color: var(--text-main);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid transparent;
            background-image: linear-gradient(var(--bg-color), var(--bg-color)), linear-gradient(135deg, var(--primary), #d946ef);
            background-origin: border-box;
            background-clip: padding-box, border-box;
            color: var(--primary);
            padding: 0.7rem 1.6rem;
            border-radius: 99px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .btn-outline:hover {
            background-image: linear-gradient(rgba(0, 0, 0, 0), rgba(0, 0, 0, 0)), linear-gradient(135deg, var(--primary), #d946ef);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.25);
        }

        .dashboard-container {
            flex: 1;
            padding: 4rem 6%;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
            animation: fadeIn 0.6s ease-out;
        }

        .welcome-header {
            margin-bottom: 3rem;
        }

        .welcome-header h1 {
            font-size: 2.5rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .welcome-header h1 span {
            color: var(--primary);
        }

        .welcome-header p {
            color: var(--text-muted);
            font-size: 1.1rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1.5rem;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            background: rgba(0, 0, 0, 0.02);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background: rgba(79, 70, 229, 0.1);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
        }

        .stat-info h3 {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .stat-info p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .dashboard-content {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 2.5rem;
        }

        .dashboard-content h2 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid var(--card-border);
            padding-bottom: 1rem;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 0;
            color: var(--text-muted);
        }

        .empty-state button {
            margin-top: 1.5rem;
            background: linear-gradient(135deg, var(--primary) 0%, #d946ef 100%);
            background-size: 200% auto;
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 99px;
            font-weight: 600;
            font-family: 'Outfit', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
        }

        .empty-state button:hover {
            background-position: right center;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.45);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Reservations List Styles */
        .reservations-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .reservation-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.2rem 1.5rem;
            background: rgba(255, 255, 255, 0.5);
            border: 1px solid var(--card-border);
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .reservation-item:hover {
            background: rgba(255, 255, 255, 0.8);
            transform: translateX(4px);
        }

        .reservation-details {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }

        .reservation-title {
            font-weight: 600;
            font-size: 1.1rem;
            color: var(--text-main);
        }

        .reservation-meta {
            font-size: 0.9rem;
            color: var(--text-muted);
            display: flex;
            gap: 1rem;
        }

        .status-badge {
            background: rgba(79, 70, 229, 0.1);
            color: var(--primary);
            padding: 0.4rem 1rem;
            border-radius: 99px;
            font-weight: 600;
            font-size: 0.85rem;
        }
    </style>
</head>

<body>

    <nav>
        <a href="/" class="logo">LV Bookstore</a>
        <div class="nav-links">
            <a href="{{ url('/books') }}" class="link">Browse Books</a>
            <a href="{{ url('/books/search') }}" class="link">Search</a>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn-outline">Log Out</button>
            </form>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="welcome-header">
            <h1>Welcome back, <span>{{ Auth::user()->name }}</span>!</h1>
            <p>Here's what's happening with your bookstore account today.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📚</div>
                <div class="stat-info">
                    <h3>{{ $reservations->count() }}</h3>
                    <p>Active Reservations</p>
                </div>
            </div>
            <a href="#my-reviews" class="stat-card" style="text-decoration: none; color: inherit;">
                <div class="stat-icon">⭐</div>
                <div class="stat-info">
                    <h3>{{ $reviews_count }}</h3>
                    <p>Books Reviewed</p>
                </div>
            </a>

        </div>

        <div class="dashboard-content">
            <h2>Recent Reservations</h2>

            @if($reservations->isEmpty())
            <div class="empty-state">
                <p>You haven't reserved any books yet.</p>
                <a href="{{ url('/books') }}"><button>Browse Books</button></a>
            </div>
            @else
            <div class="reservations-list">
                @foreach($reservations as $reserve)
                <div class="reservation-item">
                    <div class="reservation-details">
                        <div class="reservation-title">{{ $reserve->item_name }}</div>
                        <div class="reservation-meta">
                            <span><strong>Pick-up Date:</strong> {{ \Carbon\Carbon::parse($reserve->pickup_date)->format('M d, Y') }}</span>
                            <span><strong>Phone:</strong> {{ $reserve->phone }}</span>
                        </div>
                    </div>
                    <div class="status-badge">Reserved</div>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <div class="dashboard-content" style="margin-top: 2rem;" id="my-reviews">
            <h2>My Recent Reviews</h2>

            @if($reviews_count === 0)
            <div class="empty-state">
                <p>You haven't reviewed any books yet.</p>
                <a href="{{ url('/books') }}"><button>Browse Books</button></a>
            </div>
            @else
            <div class="reservations-list">
                @foreach(Auth::user()->reviews()->with('book')->latest()->get() as $review)
                <div class="reservation-item" style="align-items: flex-start; flex-direction: column; gap: 0.8rem;">
                    <div style="display: flex; justify-content: space-between; width: 100%; align-items: center;">
                        <div class="reservation-title">
                            <a href="{{ route('books.show', $review->book_id) }}" style="text-decoration: none; color: var(--primary);">{{ $review->book->name }}</a>
                        </div>
                        <div class="review-stars" style="color: #fbbf24; font-size: 1.1rem; letter-spacing: 2px;">
                            {!! str_repeat('★', $review->rating) !!}{!! str_repeat('☆', 5 - $review->rating) !!}
                        </div>
                    </div>
                    @if($review->comment)
                    <p style="color: var(--text-muted); line-height: 1.5; font-size: 1rem; margin: 0; font-style: italic;">"{{ $review->comment }}"</p>
                    @endif
                    <div class="reservation-meta" style="margin-top: 0.5rem;">
                        <span><strong>Reviewed on:</strong> {{ $review->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

</body>

</html>