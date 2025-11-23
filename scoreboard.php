<?php include('includes/functions.php'); ?>
<?php if (!isset($_SESSION['player'])) { header("Location: index.php"); exit(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Scoreboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header><h1>Mythical Quest: Labyrinth of Legends</h1></header>

<main class="container">
  <div class="victory-message">
    🏆 <strong>Congratulations, Adventurer!</strong><br>
    You’ve conquered the <em>Labyrinth of Legends</em> — the <strong>Globetrotter’s Challenge!</strong>
  </div>

  <table class="score">
    <tr><th>Player</th><th>Level</th><th>XP</th><th>Gold</th><th>Final Tile</th></tr>
    <tr>
      <td><?php echo $_SESSION['player']['name']; ?></td>
      <td><?php echo $_SESSION['player']['level']; ?></td>
      <td><?php echo $_SESSION['player']['xp']; ?></td>
      <td><?php echo $_SESSION['player']['gold']; ?></td>
      <td><?php echo max(25, $_SESSION['player']['position']); ?></td>
    </tr>
  </table>

  <form method="post" action="index.php" class="center">
    <button class="btn-gold">Play Again</button>
  </form>
</main>
</body>
</html>