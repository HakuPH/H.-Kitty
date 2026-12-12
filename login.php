
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎀 Log In — Hello Kitty World</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #ffe6f2;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            position: relative;
        }

        /* Full page background image */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image: url('image/dfsxwsx-58ffeaa1-7a97-4497-a3aa-4efc56f1a4f3.jpg');
            background-position: center;
            background-repeat: no-repeat;
            background-size: contain;
            opacity: 0.8;
            z-index: -1;
        }

        .btn-pink {
            background-color: #ff66b2;
            border-color: #ff66b2;
            color: white;
        }

        .btn-pink:hover {
            background-color: #ff4da6;
            border-color: #ff4da6;
            color: white;
        }

        .card-hello {
            border: 3px solid #ff99cc;
            box-shadow: 0 0 25px #ffc2de;
            border-radius: 24px;
            background-color: rgba(255, 255, 255, 0.92);
        }

        .form-control:focus {
            border-color: #ff99cc;
            box-shadow: 0 0 0 0.25rem rgba(255, 102, 178, 0.25);
        }
    </style>
</head>

<body>

    <div class="container py-5 min-vh-100 d-flex align-items-center justify-content-center">

        <div class="row w-100 justify-content-center">

            <div class="col-12 col-md-8 col-lg-6 col-xl-5">

                <div class="card card-hello p-5">

                    <div class="card-body text-center">

                        <h1 class="display-4 mb-4 fw-bold" style="color: #ff66b2;">
                            🎀 Welcome Back 🎀
                        </h1>

                        <img src="image/dfsxwsx-58ffeaa1-7a97-4497-a3aa-4efc56f1a4f3.jpg"
                             alt="Hello Kitty"
                             class="img-fluid my-4"
                             style="max-width: 160px;">

                        <p class="lead text-muted mb-5 fs-4">
                            Enter any username & password to continue ✨
                        </p>

                        <?php if (isset($_GET['msg'])): ?>
                            <div class="alert alert-info py-3 mb-4 fs-5">
                                <?= htmlspecialchars($_GET['msg']) ?>
                            </div>
                        <?php endif; ?>

                        <form action="login_process.php" method="post">

                            <div class="mb-4 text-start">
                                <label for="username" class="form-label fw-bold fs-5" style="color: #ff66b2;">
                                    👤 Username
                                </label>

                                <input type="text"
                                       class="form-control form-control-lg py-3"
                                       id="username"
                                       name="username"
                                       placeholder="Type any username here"
                                       required>
                            </div>

                            <div class="mb-5 text-start">
                                <label for="password" class="form-label fw-bold fs-5" style="color: #ff66b2;">
                                    🔑 Password
                                </label>

                                <input type="password"
                                       class="form-control form-control-lg py-3"
                                       id="password"
                                       name="password"
                                       placeholder="Type any password here"
                                       required>
                            </div>

                            <button type="submit" class="btn btn-pink btn-lg w-100 py-3 fs-3 rounded-pill">
                                🎀 Log In Now 🎀
                            </button>

                        </form>

                        <p class="mt-5 fs-5">
                            <a href="index.html" class="text-decoration-none" style="color: #ff66b2;">
                                🏠 ← Back to Home
                            </a>
                        </p>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>