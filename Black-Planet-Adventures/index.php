<?php // Static company homepage. ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Black Planet Adventures | Home</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header><h1>Black Planet Adventures</h1><p>Your journey beyond Earth begins here.</p></header>
<?php require __DIR__ . '/navigation.php'; ?>
<main class="panel">
  <h2>Explore Mars With Us</h2>
  <p>Black Planet Adventures is a future-focused space tourism company planning unforgettable guided journeys to Mars. Our mission is to make space exploration exciting, safe, and accessible to tomorrow's travelers.</p>
  <a class="button" href="tours.php">Compare Mars Tours</a>
  <p>We're looking for skilled, curious pilots ready to lead the next generation of explorers. Think you have what it takes?</p>
  <a class="button" href="application.php">Apply to Be a Pilot</a>
</main>
<footer>&copy; <?php echo date('Y'); ?> Black Planet Adventures</footer>
</body>
</html>