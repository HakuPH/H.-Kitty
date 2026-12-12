
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎬 Hello Kitty Movies</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            background:
                linear-gradient(rgba(255,182,213,0.45),
                                rgba(255,220,235,0.62)),
                url('image/OIP (1).webp')
                center center / cover fixed no-repeat;
        }

        /* Navigation */
        .navbar {
            background: rgba(255,255,255,0.78);
            backdrop-filter: blur(12px);
            padding: 18px 5%;
            border-bottom: 2px solid #ffadd4;
        }

        .navbar-brand {
            color: #ff4f9a !important;
            font-size: 25px;
            font-weight: bold;
        }

        .nav-link {
            color: #d63384 !important;
            font-weight: bold;
            margin-left: 15px;
        }

        /* Main container */
        .main-container {
            max-width: 1100px;
            margin: 50px auto;
            padding: 20px;
        }

        .movie-wrapper {
            background: rgba(255,255,255,0.76);
            backdrop-filter: blur(12px);
            border: 3px solid white;
            border-radius: 35px;
            padding: 45px;
            box-shadow: 0 10px 40px rgba(255,80,160,0.25);
        }

        .main-title {
            color: #ff4f9a;
            font-weight: 900;
            font-size: clamp(2rem, 5vw, 3.5rem);
            text-align: center;
            text-shadow: 2px 2px white;
        }

        .subtitle {
            text-align: center;
            color: #a83270;
            font-size: 19px;
            margin: 20px 0 40px;
        }

        /* Movie cards */
        .movie-card {
            background: rgba(255,240,247,0.90);
            border: 2px solid #ffc2de;
            border-radius: 23px;
            padding: 25px;
            height: 100%;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(255,102,178,0.12);
        }

        .movie-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(255,79,154,0.25);
            border-color: #ff66b2;
        }

        .movie-icon {
            font-size: 45px;
            margin-bottom: 12px;
        }

        .movie-card h5 {
            color: #e93687;
            font-weight: bold;
            line-height: 1.5;
        }

        .movie-card p {
            color: #92516f;
            line-height: 1.7;
        }

        .movie-date {
            font-size: 14px;
            color: #c05c8e !important;
        }

        /* Buttons */
        .btn-pink {
            background: linear-gradient(45deg,#ff4f9a,#ff91c5);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 12px 23px;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }

        .btn-pink:hover {
            background: #e93687;
            color: white;
            transform: translateY(-3px);
        }

        .back-button {
            font-size: 19px;
            padding: 15px 40px;
        }

        footer {
            text-align: center;
            color: #a83270;
            background: rgba(255,255,255,0.65);
            padding: 20px;
        }

        @media(max-width:576px) {
            .movie-wrapper {
                padding: 25px 17px;
            }

            .main-container {
                margin: 20px auto;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.html">
                🎀 Hello Kitty World
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.html">🏠 Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">📖 About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="movies.php">🎬 Movies</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">✨ Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Movies Section -->
    <div class="main-container">

        <div class="movie-wrapper">

            <h1 class="main-title">
                🎬 Hello Kitty Movies 🎀
            </h1>

            <p class="subtitle">
                🍿 Grab your popcorn and enjoy our sweetest movie collection! 💗
            </p>

            <div class="row g-4">

                <div class="col-12 col-md-6">
                    <div class="movie-card">
                        <div class="movie-icon">👑</div>
                        <h5>Hello Kitty: Cinderella</h5>
                        <p class="movie-date">📅 1989 · ⏱️ 30 min</p>
                        <p>Hello Kitty stars as Cinderella in this adorable fairy tale adaptation!</p>
                        <a href="https://www.youtube.com/results?search_query=Hello+Kitty+Cinderella+full+movie"
                           target="_blank" rel="noopener noreferrer"
                           class="btn-pink">▶ Watch on YouTube</a>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="movie-card">
                        <div class="movie-icon">🌟</div>
                        <h5>Hello Kitty: Thumb Princess</h5>
                        <p class="movie-date">📅 1990 · ⏱️ 28 min</p>
                        <p>A tiny but brave princess goes on a big adventure!</p>
                        <a href="https://www.youtube.com/results?search_query=Hello+Kitty+Thumb+Princess+full+movie"
                           target="_blank" rel="noopener noreferrer"
                           class="btn-pink">▶ Watch on YouTube</a>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="movie-card">
                        <div class="movie-icon">🌲</div>
                        <h5>The Magic Forest Princess</h5>
                        <p class="movie-date">📅 1991 · ⏱️ 30 min</p>
                        <p>Hello Kitty visits a magical forest filled with wonder!</p>
                        <a href="https://www.youtube.com/results?search_query=Hello+Kitty+Magic+Forest+Princess"
                           target="_blank" rel="noopener noreferrer"
                           class="btn-pink">▶ Watch on YouTube</a>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="movie-card">
                        <div class="movie-icon">🍎</div>
                        <h5>Hello Kitty in Snow White</h5>
                        <p class="movie-date">📅 1993 · ⏱️ 25 min</p>
                        <p>Hello Kitty as Snow White — a timeless tale of kindness!</p>
                        <a href="https://www.youtube.com/results?search_query=Hello+Kitty+Snow+White+full+movie"
                           target="_blank" rel="noopener noreferrer"
                           class="btn-pink">▶ Watch on YouTube</a>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="movie-card">
                        <div class="movie-icon">🏝️</div>
                        <h5>The Adventures of Hello Kitty & Friends</h5>
                        <p class="movie-date">📅 2008 · 📺 TV Series</p>
                        <p>Join Kitty and friends on fun daily adventures!</p>
                        <a href="https://www.youtube.com/results?search_query=The+Adventures+of+Hello+Kitty+and+Friends"
                           target="_blank" rel="noopener noreferrer"
                           class="btn-pink">▶ Watch on YouTube</a>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="movie-card">
                        <div class="movie-icon">✨</div>
                        <h5>Hello Kitty: Super Style!</h5>
                        <p class="movie-date">📅 2022 · 📺 Animated Series</p>
                        <p>Brand new adventures with Hello Kitty and her magical bow!</p>
                        <a href="https://www.youtube.com/results?search_query=Hello+Kitty+Super+Style"
                           target="_blank" rel="noopener noreferrer"
                           class="btn-pink">▶ Watch on YouTube</a>
                    </div>
                </div>

            </div>

            <!-- Back Home -->
            <div class="text-center mt-5">
                <a href="index.html" class="btn-pink back-button">
                    🏠 Back to Home
                </a>
            </div>

        </div>
    </div>

    <footer>
        © 2026 Hello Kitty World | Made with 🎀 and 💖
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
