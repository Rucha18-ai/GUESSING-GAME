<!DOCTYPE html>
<html>
<head>
    <title>5f702c06 - Guessing Game</title>
</head>
<body>
    <h1>Welcome to my Guessing Game</h1>
    <?php
    $correct = 72;

    if (!isset($_GET['guess'])) {
        echo "<p>Missing guess parameter</p>";
    } else if (strlen($_GET['guess']) < 1) {
        echo "<p>Your guess is too short</p>";
    } else if (!is_numeric($_GET['guess'])) {
        echo "<p>Your guess is not a number</p>";
    } else {
        $guess = $_GET['guess'] + 0;

        if ($guess < $correct) {
            echo "<p>Your guess is too low</p>";
        } else if ($guess > $correct) {
            echo "<p>Your guess is too high</p>";
        } else {
            echo "<p>Congratulations - You are right</p>";
        }
    }
    ?>
</body>
</html>
