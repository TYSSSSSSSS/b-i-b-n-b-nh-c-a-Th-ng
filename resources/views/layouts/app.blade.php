<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Auto - Premium Cars</title>
    <!-- Modern Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS for layout, but overridden with custom styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --primary-bg: #0a0a0a;
            --secondary-bg: #141414;
            --accent-color: #d4af37; /* Premium Gold */
            --text-main: #f0f0f0;
            --text-muted: #9e9e9e;
            --glass-bg: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
        }
        
        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--primary-bg);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar */
        .navbar {
            background: rgba(10, 10, 10, 0.8) !important;
            backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--glass-border);
            padding: 1.2rem 0;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--text-main) !important;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        .navbar-brand span {
            color: var(--accent-color);
        }
        .nav-link {
            color: var(--text-main) !important;
            font-weight: 500;
            transition: all 0.3s ease;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1px;
            margin-left: 1rem;
        }
        .nav-link:hover {
            color: var(--accent-color) !important;
        }

        /* Custom Buttons */
        .btn-premium {
            background-color: var(--accent-color);
            color: #000;
            font-weight: 600;
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 4px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
        }
        .btn-premium:hover {
            background-color: #f3c93f;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
            color: #000;
        }
        .btn-outline-premium {
            background-color: transparent;
            color: var(--accent-color);
            border: 1px solid var(--accent-color);
            font-weight: 600;
            padding: 0.6rem 1.5rem;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        .btn-outline-premium:hover {
            background-color: var(--accent-color);
            color: #000;
        }

        /* Hero Section for Index */
        .hero-section {
            padding: 6rem 0 3rem;
            text-align: center;
            background: linear-gradient(to bottom, var(--secondary-bg), var(--primary-bg));
            border-bottom: 1px solid var(--glass-border);
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, #fff, #9e9e9e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        main {
            flex-grow: 1;
        }

        /* Footer */
        footer {
            background-color: var(--secondary-bg);
            border-top: 1px solid var(--glass-border);
            padding: 2rem 0;
            margin-top: auto;
            text-align: center;
            color: var(--text-muted);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                Elite<span>Auto</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
                <span class="fa fa-bars text-white"></span>
            </button>
            <div class="collapse navbar-collapse" id="navContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cars.index') }}">Showroom</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-premium ms-lg-3 mt-3 mt-lg-0" href="{{ route('cars.create') }}">
                            <i class="fa fa-plus me-2"></i>List Car
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer>
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} Elite Auto. All luxury standards reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
