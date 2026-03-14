<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'LV Bookstore') }}</title>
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

        /* Navigation */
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

        .nav-links a.link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -4px;
            left: 0;
            background-color: var(--primary);
            transition: width 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .nav-links a.link:hover {
            color: var(--text-main);
        }

        .nav-links a.link:hover::after {
            width: 100%;
        }

        .btn {
            background: linear-gradient(135deg, var(--primary) 0%, #ec4899 100%);
            background-size: 200% auto;
            color: white;
            padding: 0.7rem 1.6rem;
            border-radius: 99px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 1px solid transparent;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            letter-spacing: 0.3px;
        }

        .btn:hover {
            background-position: right center;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(236, 72, 153, 0.35);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid transparent;
            background-image: linear-gradient(var(--bg-color), var(--bg-color)), linear-gradient(135deg, var(--primary), #ec4899);
            background-origin: border-box;
            background-clip: padding-box, border-box;
            color: var(--primary);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .btn-outline:hover {
            background-image: linear-gradient(rgba(0, 0, 0, 0), rgba(0, 0, 0, 0)), linear-gradient(135deg, var(--primary), #ec4899);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(236, 72, 153, 0.25);
        }

        /* Hero Section */
        .hero-split {
            display: flex;
            flex-direction: row;
            /* Explicitly define horizontal split */
            align-items: center;
            justify-content: space-between;
            max-width: 1600px;
            margin: 0 auto;
            padding: 4rem 4%;
            gap: 10rem;
            /* Increased gap to push elements apart */
            width: 100%;
            min-height: calc(100vh - 120px);
        }

        .hero-books {
            flex: 1;
            /* Increased width to bring books closer to text */
            position: relative;
            height: 550px;
            display: flex;
            align-items: center;
            justify-content: center;
            perspective: 1200px;
        }

        .book-showcase {
            position: absolute;
            width: 280px;
            height: 420px;
            border-radius: 12px;
            box-shadow: -15px 25px 40px rgba(0, 0, 0, 0.25);
            transition: all 0.5s cubic-bezier(0.2, 0.8, 0.2, 1);
            transform-style: preserve-3d;
            cursor: pointer;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.3);
            background: #fff;
        }

        .book-showcase img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* 3D Stack Positioning */
        .book-showcase:nth-child(1) {
            transform: translateX(-160px) translateZ(-100px) rotateY(15deg);
            z-index: 1;
            filter: brightness(0.7);
        }

        .book-showcase:nth-child(2) {
            transform: translateX(0) translateZ(0) rotateY(0);
            z-index: 3;
            width: 320px;
            height: 480px;
        }

        .book-showcase:nth-child(3) {
            transform: translateX(160px) translateZ(-100px) rotateY(-15deg);
            z-index: 2;
            filter: brightness(0.7);
        }

        /* Hover Effects */
        .hero-books:hover .book-showcase:nth-child(1) {
            transform: translateX(-220px) translateZ(-50px) rotateY(10deg) scale(1.05);
            filter: brightness(0.9);
        }

        .hero-books:hover .book-showcase:nth-child(2) {
            transform: translateX(0) translateZ(50px) rotateY(0) scale(1.05);
            box-shadow: 0 40px 80px rgba(0, 0, 0, 0.3);
        }

        .hero-books:hover .book-showcase:nth-child(3) {
            transform: translateX(220px) translateZ(-50px) rotateY(-10deg) scale(1.05);
            filter: brightness(0.9);
        }

        .hero-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding-right: 2rem;
        }

        .hero-content h1 {
            font-size: 4.5rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            background: linear-gradient(180deg, #0f172a 0%, #334155 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1.5px;
            text-align: left;
            /* Align text rigidly to the left for the split */
        }

        .hero-content h1 span {
            background: linear-gradient(135deg, #4f46e5 0%, #ec4899 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-content p {
            font-size: 1.25rem;
            color: var(--text-muted);
            margin-bottom: 2.5rem;
            line-height: 1.6;
            font-weight: 300;
            text-align: left;
            /* Align text rigidly to the left for the split */
            max-width: 100%;
        }

        .hero-cta {
            display: flex;
            gap: 1.25rem;
        }

        .hero-cta .btn {
            padding: 0.9rem 2.2rem;
            font-size: 1.1rem;
        }



        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stagger-1 {
            animation: fadeIn 1s cubic-bezier(0.16, 1, 0.3, 1) 0.1s both;
        }

        .stagger-2 {
            animation: fadeIn 1s cubic-bezier(0.16, 1, 0.3, 1) 0.2s both;
        }

        .stagger-3 {
            animation: fadeIn 1s cubic-bezier(0.16, 1, 0.3, 1) 0.3s both;
        }

        @media (max-width: 992px) {
            .hero-split {
                flex-direction: column-reverse;
                text-align: center;
                gap: 2rem;
                padding-top: 4rem;
            }

            .hero-content {
                align-items: center;
            }

            .hero-content h1 {
                font-size: 3.5rem;
            }

            .hero-books {
                width: 100%;
                height: 350px;
            }

            .book-showcase {
                width: 180px;
                height: 270px;
            }

            .book-showcase:nth-child(2) {
                width: 200px;
                height: 300px;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .hero-cta {
                flex-direction: column;
                width: 100%;
                max-width: 300px;
            }

            .hero-cta .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <nav>
        <a href="/" class="logo">LV Bookstore</a>
        <div class="nav-links">
            <a href="{{ route('stores.index') }}" class="link">Bookstores</a>
            <a href="{{ url('/books') }}" class="link">Browse Books</a>
            <a href="{{ route('books.advanced-search') }}" class="link">Advanced Search</a>
            @if (Route::has('login'))
            @auth
            <a href="{{ url('/dashboard') }}" class="btn">Dashboard</a>
            @else
            <a href="{{ route('login') }}" class="btn btn-outline">Log in</a>
            @if (Route::has('register'))
            <a href="{{ route('register') }}" class="btn">Register</a>
            @endif
            @endauth
            @endif
        </div>
    </nav>

    <main class="hero-split">
        <!-- Left Side: 3 Random Book Covers -->
        <div class="hero-books stagger-1">
            @if(isset($randomBooks) && count($randomBooks) >= 3)
            @foreach($randomBooks as $book)
            <a href="{{ route('books.show', $book->id) }}" class="book-showcase" title="{{ $book->name }}">
                <img src="{{ asset($book->image_url) }}" alt="{{ $book->name }}">
            </a>
            @endforeach
            @else
            <!-- Fallback if database is empty or error -> rendered empty boxes -->
            <div class="book-showcase" style="background: var(--card-border);"></div>
            <div class="book-showcase" style="background: var(--card-border);"></div>
            <div class="book-showcase" style="background: var(--card-border);"></div>
            @endif
        </div>

        <!-- Right Side: Text & Actions -->
        <div class="hero-content">
            <h1 class="stagger-1">Discover your next <span>favorite book</span> today.</h1>
            <p class="stagger-2">Immerse yourself in our vast collection of literature, featuring everything from timeless classics to modern masterpieces. Your journey starts here.</p>
            <div class="hero-cta stagger-3">
                <a href="{{ url('/books') }}" class="btn">Explore Books</a>
                <a href="{{ route('books.advanced-search') }}" class="btn btn-outline">Advanced Search</a>
            </div>
        </div>
    </main>
</body>

</html>