<?php include('includes/functions.php'); ?>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['start'])) {
    init_game();
    header("Location: board.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Mythical Quest: Labyrinth of Legends</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header><h1>Mythical Quest: Labyrinth of Legends</h1></header>
<h2 class="subtitle"><strong class="globetrotter">Globetrotter</strong> Edition</h2>

<main class="container">
  <form method="post" class="center">
    <button type="submit" name="start" class="btn-gold">Start Game</button>
  </form>

  <section class="instructions">
    <h3>How to Play</h3>
    <ul>
      <li>Click <strong>Start Game</strong> to begin your adventure.</li>
      <li>On the board, click <strong>🎲 Roll Dice</strong> to move forward across 25 tiles.</li>
      <li>Weather may help or hinder you — storms can slow you down.</li>
      <li>Random quests/events may appear every few turns with rewards.</li>
      <li>Earn <strong>XP</strong> and <strong>Gold</strong>, level up, and reach <strong>tile 25</strong> to win.</li>
    </ul>
  </section>
</main>
</body>
</html>