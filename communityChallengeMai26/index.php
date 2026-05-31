<?php
session_start();
require("functions.php");

if (!isset($_SESSION["randomNumber"])) {
    $_SESSION["randomNumber"] = rand(1, 30);
}

$secretNumberBackend = "";
$attempts = $_SESSION["attempts"] ?? 0;
$secretNumberUser = "";
$hint = "";




$levelMax = 30;
$difficulty = $_SESSION["difficulty-radio"];

$errors = [];
$errors = $_SESSION["errors"] ?? [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $_SESSION["difficulty"] = $_POST["difficulty-radio"];

    if (isset($_POST["userRestart"])) {
        UNSET($_SESSION["randomNumber"]);
        $_SESSION["attempts"] = 0;
        $attempts = 0;
        $hint = "Restart successful";
    } else {
        $secretNumberUser = filter_input(INPUT_POST, "userNumber", FILTER_VALIDATE_INT);
        $secretNumberBackend = $_SESSION["randomNumber"];

        if ($error = validateCheck($secretNumberUser)) {
            $errors[] = $error;
        } else {

            $attempts++;
            $_SESSION["attempts"] = $attempts;

            if ($secretNumberUser < $secretNumberBackend) {
                $hint = "Too low";
            } elseif ($secretNumberUser > $secretNumberBackend) {
                $hint = "Too high";
            } else {
                $hint = "Correct! You have done it in " . $attempts . " attempts." ;
                UNSET($_SESSION["randomNumber"]);
                $_SESSION["attempts"] = 0;
                $attempts = 0;
                $secretNumberUser = "";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="main.css">
    <title>guess the number</title>
</head>
<body>
<div class="game-card" id="game-card">
    <h1>guess the number</h1>
    <form method="post">
        <div class="difficulty">
            <label class="btn-diff btn-easy">
                <input type="radio" name="difficulty-radio" value="$easy" onchange="this.form.submit()" checked>
                easy<br>(1-30)
            </label>
            <label class="btn-diff btn-medium">
                <input type="radio" name="difficulty-radio" value="$medium" onchange="this.form.submit()">
                medium<br>(1-60)
            </label>
            <label class="btn-diff btn-hard">
                <input type="radio" name="difficulty-radio" value="$hard" onchange="this.form.submit()">
                hard<br>(1-100)
            </label>
        </div>
        <div class="game-area">
            <p class="game-area_text">Choose a number between 1 and <?php echo $levelMax; ?>:</p>
            <div class="input-hint">
                <p><?php echo $hint; ?></p>
            </div>
            <div class="input-row">
                    <input class="input-number" name="userNumber" type="number" min="1" max="30" placeholder="" value="<?= $secretNumberUser ?>"/>
                    <button class="btn-check-number" type="submit" value="submit">check</button>
            </div>
            <p class="attempts">Attempts: <?php echo $attempts; ?></p>
        </div>
        <div class="restart">
            <button class="btn-restart" type="submit" name="userRestart" value="restart">
            <span class="icon-restart">↺</span> restart
            </button>
        </div>
    </form>
</div>


</body>
</html>