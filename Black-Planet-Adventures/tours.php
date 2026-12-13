<?php
// Retrieve real tour records from MySQL; never substitute fabricated results.
$rows = []; $error = false;
try {
  require_once __DIR__ . '/database.php';
  $db = connectDatabase();
  $rows = $db->query('SELECT name, duration_days, seats FROM tours ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) { $error = true; }
function esc($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
// Encode database records as JSON for client-side filtering.
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Mars Tours</title><link rel="stylesheet" href="style.css"><script src="tours.js" defer></script></head><body>
<header><h1>Black Planet Adventures</h1><p>Fictional Mars tour planner</p></header>
<?php require __DIR__ . '/navigation.php'; ?>
<main class="panel"><h2>Available Mars Tours</h2>
<?php if ($error): ?><p role="alert">Database unavailable. Please check the server configuration.</p><?php else: ?>
<label for="seats">Minimum available seats</label><input id="seats" type="number" min="0" value="0">
<p id="count" aria-live="polite"><?= count($rows) ?> tours</p>
<table><thead><tr><th>Tour</th><th>Days</th><th>Seats</th></tr></thead><tbody id="tourRows">
<?php foreach ($rows as $row): ?><tr><td><?= esc($row['name']) ?></td><td><?= esc($row['duration_days']) ?></td><td><?= esc($row['seats']) ?></td></tr><?php endforeach; ?>
</tbody></table>
<script type="application/json" id="tourData"><?= json_encode($rows, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<?php endif; ?></main><footer>Black Planet Adventures</footer></body></html>