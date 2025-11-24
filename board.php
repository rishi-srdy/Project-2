<?php include('includes/functions.php'); ?>
<?php
if (!isset($_SESSION['player'])) { header("Location: index.php"); exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['roll'])) {
    $roll = roll_dice();
    $_SESSION['player']['last_roll'] = $roll;
    $_SESSION['turn']++;

    update_weather();
    $modifier = ($_SESSION['player']['weather'] === 'Storm') ? -1 : 0;
    $move = max(1, $roll + $modifier);
    $_SESSION['player']['position'] += $move;
    $_SESSION['player']['xp'] += rand(1, 5);
    level_up();

    if ($_SESSION['turn'] % 3 === 0) { event_card(); }

    if ($_SESSION['player']['position'] >= 25) {
        header("Location: scoreboard.php");
        exit();
    }
}

function dice_face($n) {
    $map = [1=>'&#x2680;',2=>'&#x2681;',3=>'&#x2682;',4=>'&#x2683;',5=>'&#x2684;',6=>'&#x2685;'];
    return isset($map[$n]) ? $map[$n] : '';
}
$rolled = isset($_SESSION['player']['last_roll']) ? $_SESSION['player']['last_roll'] : null;
$evt_text = isset($_SESSION['player']['last_event']) ? $_SESSION['player']['last_event'] : '';
$type = 'event-generic';
if (stripos($evt_text,'storm') !== false) $type = 'event-storm';
if (stripos($evt_text,'gold') !== false || stripos($evt_text,'coffer') !== false || stripos($evt_text,'treasure') !== false) $type = 'event-treasure';
if (stripos($evt_text,'bless') !== false || stripos($evt_text,'spirit') !== false) $type = 'event-blessing';
if (stripos($evt_text,'beast') !== false || stripos($evt_text,'slay') !== false) $type = 'event-beast';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Board</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header><h1>Mythical Quest: Labyrinth of Legends</h1></header>

<main class="container grid-2">
  <section>
    <div class="instructions compact">
      <p><strong>Goal:</strong> Reach tile 25. Roll the dice to advance. Weather and events may affect your journey.</p>
    </div>

    <div class="board-grid">
      <?php for ($i = 1; $i <= 25; $i++): ?>
        <div class="<?php echo ($i == $_SESSION['player']['position']) ? 'cell active':'cell'; ?>"><?php echo $i; ?></div>
      <?php endfor; ?>
    </div>

    <form method="post" class="center">
      <button type="submit" name="roll" class="btn-gold">🎲 Roll Dice</button>
    </form>

    <?php if (!empty($rolled)): ?>
      <p class="dice-result">You rolled a <span class="dice-face shake"><?php echo dice_face($rolled); ?></span></p>
    <?php endif; ?>

    <?php if (!empty($evt_text)): ?>
      <div class="alert <?php echo $type; ?>"><?php echo htmlspecialchars($evt_text); ?></div>
    <?php endif; ?>
  </section>

  <aside class="stats-box">
    <h3>Globetrotter Stats</h3>
    <p><strong>Level:</strong> <?php echo $_SESSION['player']['level']; ?></p>
    <p><strong>XP:</strong> <?php echo $_SESSION['player']['xp']; ?></p>
    <p><strong>Gold:</strong> <?php echo $_SESSION['player']['gold']; ?></p>
    <p><strong>Tile:</strong> <?php echo $_SESSION['player']['position']; ?> / 25</p>
    <p><strong>Weather:</strong> <?php echo $_SESSION['player']['weather']; ?></p>
  </aside>
</main>
</body>
</html>