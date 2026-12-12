
<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

$allQuestions = [
    "easy" => [
        "name" => "🌸 Easy Level",
        "description" => "Simple questions for beginner chefs!",
        "questions" => [
            ["q" => "What do we need to bake a cake?", "options" => ["Flour 🥣", "Stones 🪨", "Leaves 🍃"], "correct" => 0],
            ["q" => "What color is sugar?", "options" => ["Blue 💙", "White ⬜", "Black 🖤"], "correct" => 1],
            ["q" => "What do you use to bake?", "options" => ["Oven 🔥", "Fridge ❄️", "TV 📺"], "correct" => 0],
            ["q" => "Cookies taste best when they are:", "options" => ["Warm & fresh 🍪", "Cold & hard 🧊", "Soggy 💧"], "correct" => 0],
        ]
    ],
    "medium" => [
        "name" => "🌻 Medium Level",
        "description" => "Good job! You're getting better!",
        "questions" => [
            ["q" => "What makes bread rise?", "options" => ["Yeast 🍞", "Salt 🧂", "Oil 🛢️"], "correct" => 0],
            ["q" => "How long should you preheat an oven?", "options" => ["5 min ⏱️", "10-15 min ⏳", "2 hrs 🐢"], "correct" => 1],
            ["q" => "Which is a natural sweetener?", "options" => ["Honey 🍯", "Vinegar 🫗", "Lemon 🍋"], "correct" => 0],
            ["q" => "Creaming butter & sugar means:", "options" => ["Mix until fluffy 🥣", "Melt them 🔥", "Chill them ❄️"], "correct" => 0],
        ]
    ],
    "hard" => [
        "name" => "🌹 Hard Level",
        "description" => "Master baker challenge!",
        "questions" => [
            ["q" => "Best temp for sponge cake?", "options" => ["150°C ❄️", "175°C 🌡️", "250°C 🔥"], "correct" => 1],
            ["q" => "Too much flour makes cake:", "options" => ["Dry & dense 🧱", "Fluffy ☁️", "Wet 💧"], "correct" => 0],
            ["q" => "Baking powder creates:", "options" => ["Air bubbles 💨", "Sweetness 🍬", "Dark color 🖤"], "correct" => 0],
            ["q" => "Eggs mix best at:", "options" => ["Cold 🧊", "Room temp 🌤️", "Hot ☀️"], "correct" => 1],
        ]
    ]
];

$level = $_GET["level"] ?? "easy";

if (!isset($allQuestions[$level])) {
    $level = "easy";
}

$questions = $allQuestions[$level]["questions"];
$totalQ = count($questions);

$currentIndex = isset($_POST["q"]) ? (int)$_POST["q"] : 0;
$score = isset($_POST["score"]) ? (int)$_POST["score"] : 0;

$currentIndex = max(0, min($currentIndex, $totalQ - 1));
$score = max(0, min($score, $totalQ));

$message = "";
$showResult = false;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["answer"])) {

    $selected = (int)$_POST["answer"];

    if (
        $currentIndex >= 0 &&
        $currentIndex < $totalQ &&
        isset($questions[$currentIndex]["options"][$selected])
    ) {

        $correct = $questions[$currentIndex]["correct"];

        if ($selected === $correct) {
            $score++;
            $message = "correct";
        } else {
            $message = "wrong";
        }

        $currentIndex++;

        if ($currentIndex >= $totalQ) {
            $showResult = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>🧁 Hello Kitty Baking Quiz</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    min-height: 100vh;
    font-family: 'Trebuchet MS', Arial, sans-serif;

    background:
        linear-gradient(
            rgba(255, 210, 235, 0.35),
            rgba(255, 210, 235, 0.35)
        ),
        url("image/cute.jpg");

    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;

    display: flex;
    align-items: center;
    justify-content: center;
    padding: 30px 15px;
}

/* Main quiz card */

.card-hello {
    width: 100%;
    max-width: 520px;

    background: rgba(255, 255, 255, 0.96);

    border: 5px solid #ff99cc;
    border-radius: 30px;

    box-shadow:
        0 8px 30px rgba(255, 80, 160, 0.35);

    overflow: hidden;
}

/* Header */

.quiz-header {
    background: linear-gradient(
        135deg,
        #ffb6d9,
        #ff80bf,
        #ffb6d9
    );

    padding: 25px 15px;
    border-radius: 20px;
    color: white;
}

.quiz-header h1 {
    font-size: 30px;
    font-weight: bold;
    text-shadow: 2px 2px 4px #d94d94;
}


.decoration {
    font-size: 28px;
    margin-bottom: 8px;
}



.btn-level {
    border: none;
    border-radius: 15px;
    padding: 10px 18px;
    font-weight: bold;
    transition: 0.3s;
}

.btn-level:hover {
    transform: translateY(-4px);
}

.btn-easy {
    background: #a8e6a3;
    color: #245c24;
}

.btn-medium {
    background: #ffe680;
    color: #735900;
}

.btn-hard {
    background: #ff8585;
    color: white;
}

.btn-level.active {
    outline: 3px solid #ff99cc;
    outline-offset: 2px;
}

/* Level information */

.level-info {
    background: #fff0f7;
    border: 2px dashed #ff99cc;
    border-radius: 18px;
    padding: 15px;
}

.level-info h5 {
    color: #ff4da6;
    font-weight: bold;
}

/* Question area */

.question-box {
    background: #fff5fa;
    border: 2px solid #ffc2df;
    border-radius: 20px;
    padding: 22px;
}

.question-text {
    color: #d63384;
    font-size: 18px;
    font-weight: bold;
    text-align: left;
}



.btn-option {
    display: block;
    width: 100%;
    background: white;
    border: 2px solid #ffadd2;
    border-radius: 14px;
    padding: 13px;
    margin-bottom: 12px;
    text-align: left;
    font-weight: bold;
    color: #664055;
    transition: 0.3s;
}

.btn-option:hover {
    background: #ffe0ef;
    border-color: #ff66b2;
    color: #d63384;
    transform: scale(1.02);
}



.progress {
    height: 14px;
    background: #ffe0ef;
    border-radius: 20px;
}

.progress-bar {
    background: linear-gradient(
        90deg,
        #ff80bf,
        #ff3399
    );
    border-radius: 20px;
}



.btn-pink {
    background: #ff66b2;
    border: none;
    color: white;
    border-radius: 15px;
    padding: 12px;
    font-weight: bold;
}

.btn-pink:hover {
    background: #e83e91;
    color: white;
}



.result-box {
    background: #fff0f7;
    border: 3px dashed #ff99cc;
    border-radius: 20px;
    padding: 25px;
}

.score {
    font-size: 55px;
    font-weight: bold;
    color: #ff4da6;
}



.logout {
    color: #ff4da6;
    font-weight: bold;
    text-decoration: none;
}

.logout:hover {
    color: #d63384;
}



@media(max-width: 576px) {

    body {
        background-attachment: scroll;
        padding: 15px 10px;
    }

    .card-hello {
        border-radius: 22px;
    }

    .quiz-header h1 {
        font-size: 24px;
    }

    .btn-level {
        padding: 9px 12px;
        font-size: 14px;
    }

    .question-box {
        padding: 15px;
    }

    .score {
        font-size: 45px;
    }
}


/* =================================
   🎀 ANIMATED QUIZ RESULT
================================= */

.result-box {
    position: relative;
    overflow: hidden;
    background: #fff0f7;
    border: 3px dashed #ff99cc;
    border-radius: 20px;
    padding: 25px;
    animation: resultAppear 0.8s ease-out;
    transform-origin: center;
}

@keyframes resultAppear {
    0% {
        opacity: 0;
        transform: scale(0.5) translateY(40px);
    }

    70% {
        opacity: 1;
        transform: scale(1.08) translateY(-5px);
    }

    100% {
        transform: scale(1) translateY(0);
    }
}

/* Trophy bounce */

.trophy-animation {
    display: inline-block;
    font-size: 65px;
    animation: trophyBounce 1.2s infinite ease-in-out;
}

@keyframes trophyBounce {
    0%, 100% {
        transform: translateY(0) rotate(-5deg);
    }

    50% {
        transform: translateY(-15px) rotate(5deg);
    }
}

/* Score pop */

.score {
    font-size: 55px;
    font-weight: bold;
    color: #ff4da6;
    animation: scorePop 1s ease-out;
}

@keyframes scorePop {
    0% {
        opacity: 0;
        transform: scale(0);
    }

    70% {
        transform: scale(1.3);
    }

    100% {
        opacity: 1;
        transform: scale(1);
    }
}

/* Floating hearts */

.floating-heart {
    position: absolute;
    bottom: -10px;
    font-size: 25px;
    pointer-events: none;
    animation: floatHeart 3s ease-in-out infinite;
    z-index: 0;
}

.heart-one {
    left: 10%;
    animation-delay: 0s;
}

.heart-two {
    left: 80%;
    animation-delay: 1s;
}

.heart-three {
    left: 45%;
    animation-delay: 0.5s;
}

@keyframes floatHeart {
    0% {
        opacity: 0;
        transform: translateY(0) scale(0.5);
    }

    30% {
        opacity: 1;
    }

    100% {
        opacity: 0;
        transform: translateY(-220px) scale(1.4);
    }
}

/* Glowing heading */

.result-box h3 {
    animation: headingGlow 2s infinite alternate;
}

@keyframes headingGlow {
    from {
        text-shadow: 0 0 3px #ffb6d9;
    }

    to {
        text-shadow: 0 0 15px #ff66b2;
    }
}

/* Result buttons */

.btn-pink {
    transition: all 0.3s ease;
}

.btn-pink:hover {
    background: #e83e91;
    color: white;
    transform: translateY(-3px) scale(1.03);
    box-shadow: 0 5px 15px rgba(255, 80, 160, 0.4);
}

/* Accessibility */

@media (prefers-reduced-motion: reduce) {
    .result-box,
    .trophy-animation,
    .score,
    .floating-heart,
    .result-box h3 {
        animation: none !important;
    }
}


</style>
</head>

<body>

<div class="container">

<div class="card card-hello mx-auto p-3">

<div class="card-body text-center">

<!-- HEADER -->

<div class="quiz-header mb-4">

<div class="decoration">🎀 🧁 🍓 🎀</div>

<h1>🧁 Hello Kitty Baking Quiz</h1>

<p class="mb-0">
Welcome, Chef <?= htmlspecialchars($_SESSION["user"], ENT_QUOTES, 'UTF-8') ?>! 💗
</p>

</div>

<!-- DIFFICULTY BUTTONS -->

<h6 class="fw-bold mb-3" style="color:#d63384;">
✨ CHOOSE YOUR LEVEL ✨
</h6>

<div class="d-flex justify-content-center gap-2 mb-4 flex-wrap">

<a href="games.php?level=easy"
class="btn btn-level btn-easy <?= $level === 'easy' ? 'active' : '' ?>">
🌸 Easy
</a>

<a href="games.php?level=medium"
class="btn btn-level btn-medium <?= $level === 'medium' ? 'active' : '' ?>">
🌻 Medium
</a>

<a href="games.php?level=hard"
class="btn btn-level btn-hard <?= $level === 'hard' ? 'active' : '' ?>">
🌹 Hard
</a>

</div>



<div class="level-info mb-4">

<h5><?= htmlspecialchars($allQuestions[$level]["name"]) ?></h5>

<p class="small text-muted mb-0">
<?= htmlspecialchars($allQuestions[$level]["description"]) ?>
</p>

</div>

<hr style="border-color:#ffc2df;">


<?php if ($showResult): ?>

<div class="result-box mt-4">

    <!-- FLOATING HEARTS -->

    <div class="floating-heart heart-one">💖</div>
    <div class="floating-heart heart-two">💕</div>
    <div class="floating-heart heart-three">✨</div>

    <!-- ANIMATED TROPHY -->

    <div class="trophy-animation">
        🏆🎀🧁
    </div>



    <h3 class="fw-bold mt-3" style="color:#ff4da6;">
        Quiz Complete!
    </h3>

    <p class="text-muted">
        Congratulations, Chef! You finished the baking quiz! 💗
    </p>



    <p class="score">
        <?= $score ?> / <?= $totalQ ?>
    </p>



    <?php if ($score === $totalQ): ?>

        <div class="alert alert-success">
            🌟 Perfect Score! You're a star baker! 🎀✨
            <br>
            You answered every question correctly!
        </div>

    <?php elseif ($score >= $totalQ * 0.75): ?>

        <div class="alert alert-info">
            👏 Great job! You know your baking!
            <br>
            You're becoming an amazing little chef! 🧁✨
        </div>

    <?php elseif ($score >= $totalQ * 0.5): ?>

        <div class="alert alert-light border">
            😊 Good work! Keep practicing!
            <br>
            Every great baker starts somewhere! 💪🎀
        </div>

    <?php else: ?>

        <div class="alert alert-warning">
            🌱 Don't give up!
            <br>
            Keep learning, practicing, and spreading sweetness! 💖
        </div>

    <?php endif; ?>



    <p style="color:#d63384; font-weight:bold;">
        💕 Thank you for playing, Little Chef! 💕
    </p>

</div>



<div class="d-grid gap-2 mt-4">

    <a href="games.php?level=<?= urlencode($level) ?>"
       class="btn btn-pink">
        🔄 Play Again
    </a>

    <a href="games.php"
       class="btn btn-outline-danger">
        📋 Change Level
    </a>

</div>


<?php else: ?>



<p class="small text-muted">
Question <?= $currentIndex + 1 ?>
of <?= $totalQ ?>
| Score: <?= $score ?> ⭐
</p>

<div class="progress mb-4">

<div class="progress-bar"
style="width: <?= ($currentIndex / $totalQ) * 100 ?>%">
</div>

</div>

<?php if ($message === "correct"): ?>

<div class="alert alert-success">
✅ Correct! Great job! 🎉
</div>

<?php elseif ($message === "wrong"): ?>

<div class="alert alert-danger">
❌ Oops! The correct answer is:
<?= htmlspecialchars(
    $questions[$currentIndex - 1]["options"][
        $questions[$currentIndex - 1]["correct"]
    ],
    ENT_QUOTES,
    'UTF-8'
) ?>
</div>

<?php endif; ?>



<div class="question-box">

<div style="font-size:30px;" class="mb-3">
🍰 🥄 🍓
</div>

<p class="question-text">
❓ <?= htmlspecialchars($questions[$currentIndex]["q"], ENT_QUOTES, 'UTF-8') ?>
</p>

<form method="post">

<input type="hidden" name="q"
value="<?= $currentIndex ?>">

<input type="hidden" name="score"
value="<?= $score ?>">

<?php foreach ($questions[$currentIndex]["options"] as $i => $option): ?>

<button type="submit"
name="answer"
value="<?= $i ?>"
class="btn btn-option">

<?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>

</button>

<?php endforeach; ?>

</form>

</div>

<?php endif; ?>



<div class="mt-4">

<p style="color:#ff80bf;">
💕 Happy Baking, Little Chef! 💕
</p>

<a href="logout.php" class="logout">
🚪 Logout
</a>

</div>


</body>
</html>
