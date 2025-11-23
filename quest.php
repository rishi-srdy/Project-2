<?php include('includes/functions.php'); ?>
<?php
if (!isset($_SESSION['player'])) { header("Location: index.php"); exit(); }

$quests = [
  "A villager needs help finding an amulet. (+5 XP)",
  "Trade with a merchant. (+10 Gold)",
  "Escort a fairy across the river. (+2 XP, +1 Level)",
  "Defeat a lurking shadow-beast. (+10 XP, +5 Gold)"
];
$chosen = $quests[array_rand($quests)];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['accept'])) {
      if (strpos($chosen,'+5 XP') !== false) { $_SESSION['player']['xp'] += 5; }
      if (strpos($chosen,'+10 Gold') !== false) { $_SESSION['player']['gold'] += 10; }
      if (strpos($chosen,'+2 XP') !== false) { $_SESSION['player']['xp'] += 2; }
      if (strpos($chosen,'+1 Level') !== false) { $_SESSION['player']['level'] += 1; }
      if (strpos($chosen,'+10 XP') !== false) { $_SESSION['player']['xp'] += 10; }
      if (strpos($chosen,'+5 Gold') !== false) { $_SESSION['player']['gold'] += 5; }
      level_up();
  }
  header("Location: board.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Quest</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header><h1>Mythical Quest: Labyrinth of Legends</h1></header>

<main class="container">
  <div class="card">
    <h2>Quest Appears!</h2>
    <p><?php echo htmlspecialchars($chosen); ?></p>
    <form method="post" class="center">
      <button name="accept" class="btn-gold">Accept</button>
      <button name="decline" class="btn-outline" type="submit">Decline</button>
    </form>
  </div>
</main>
</body>
</html>