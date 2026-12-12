
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎀 About Hello Kitty World</title>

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
                linear-gradient(rgba(255, 182, 213, 0.48),
                                rgba(255, 220, 235, 0.62)),
                url('image/330afc105ddaa6db245a23fed00e82d8.jpg')
                center center / cover fixed no-repeat;
        }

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

        .main-container {
            max-width: 950px;
            margin: 55px auto;
            padding: 20px;
        }

        .about-card {
            background: rgba(255,255,255,0.78);
            backdrop-filter: blur(12px);
            border: 3px solid white;
            border-radius: 35px;
            padding: 45px;
            box-shadow: 0 10px 40px rgba(255,80,160,0.25);
        }

        .main-title {
            color: #ff4f9a;
            font-weight: 900;
            text-align: center;
            font-size: clamp(2rem, 5vw, 3.5rem);
            margin-bottom: 25px;
            text-shadow: 2px 2px white;
        }

        .kitty-image {
            width: 190px;
            height: 190px;
            object-fit: cover;
            border-radius: 50%;
            border: 6px solid white;
            box-shadow: 0 5px 20px #ffadd4;
            display: block;
            margin: 25px auto;
        }

        .welcome {
            text-align: center;
            color: #d63384;
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 35px;
        }

        .section-box {
            background: rgba(255,240,247,0.88);
            border: 2px solid #ffc2de;
            border-radius: 22px;
            padding: 25px;
            margin-bottom: 22px;
            transition: 0.3s;
        }

        .section-box:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(255,102,178,0.2);
        }

        .section-box h4 {
            color: #ff4f9a;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .section-box p,
        .section-box li {
            color: #92516f;
            font-size: 17px;
            line-height: 1.8;
        }

        .btn-pink {
            background: linear-gradient(45deg,#ff4f9a,#ff91c5);
            color: white;
            border: none;
            border-radius: 50px;
            font-weight: bold;
            padding: 15px;
            font-size: 20px;
            text-decoration: none;
            display: block;
            text-align: center;
            transition: 0.3s;
        }

        .btn-pink:hover {
            color: white;
            background: #e93687;
            transform: translateY(-4px);
        }

        footer {
            text-align: center;
            color: #a83270;
            background: rgba(255,255,255,0.65);
            padding: 20px;
        }

        @media(max-width:576px) {
            .about-card {
                padding: 25px 18px;
            }

            .main-container {
                margin: 25px auto;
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

    <!-- About Us Content -->
    <div class="main-container">

        <div class="about-card">

            <h1 class="main-title">
                🎀 About Us 🎀
            </h1>

            <img src="image/330afc105ddaa6db245a23fed00e82d8.jpg"
                 alt="Hello Kitty"
                 class="kitty-image">

            <p class="welcome">
                Welcome to Hello Kitty World! 💗✨
            </p>

            <div class="section-box">
                <h4>🌸 Our Story</h4>
                <p>
                     We created this sweet and magical website to bring
                     happiness, creativity, and joy to Hello Kitty fans of
                     all ages! Our little corner of the internet is filled
                     with fun baking quizzes, exciting Hello Kitty movies,
                     adorable surprises, and delightful activities for
                     everyone to enjoy.

                     Whether you love baking sweet treats, watching your
                     favorite Hello Kitty adventures, or simply exploring
                     cute and colorful things, there's always something
                     special waiting for you here!

                     Our goal is to create a cozy, friendly, and
                     heartwarming space where everyone can relax, have fun,
                     express their creativity, and make wonderful memories.
                     So grab your favorite snack, bring your biggest smile,
                     and let the sweetness begin! 🎀💕
                </p>
            </div>

            <div class="section-box">
                <h4>🎮 What We Have</h4>
                <ul>
                    <li>🧁 Baking Quiz — Easy, Medium & Hard levels</li>
                    <li>🎬 Movie Collection — Watch your favorite stories</li>
                    <li>🎀 Cute Design — Made with love!</li>
                </ul>
            </div>

            <div class="section-box">
                <h4>💖 Our Mission</h4>
                <p>
                    Our mission is to make learning fun, sweet, exciting,
                    and accessible to everyone, just like a warm,
                    freshly baked cookie! 🍪✨ We believe that learning
                    should be an enjoyable experience filled with
                    creativity, curiosity, and happiness.

                    Through our fun baking quizzes, entertaining Hello
                    Kitty movies, and adorable activities, we hope to
                    inspire everyone to explore new things, discover
                    their talents, and enjoy every little moment.

                    We want to create a welcoming and friendly community
                    where people of all ages can learn, play, share smiles,
                    and express their creativity without limits.

                    Most importantly, we aim to spread kindness,
                    positivity, and sweetness while making every visit
                    a memorable and delightful experience! 🎀💕
                </p>
            </div>

            <a href="index.html" class="btn-pink">
                🏠 Back to Home
            </a>

        </div>
    </div>

    <footer>
        © 2026 Hello Kitty World | Made with 🎀 and 💖
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
