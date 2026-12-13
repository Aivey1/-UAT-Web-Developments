<?php
// Use the same relative links in htdocs and in a project subfolder.
$active = basename($_SERVER['SCRIPT_NAME']);
if ($active === 'results.php') $active = 'application.php';
$links = ['index.php'=>'Home', 'tours.php'=>'Tours', 'countdown.php'=>'Countdown',
          'application.php'=>'Pilot Application', 'faq.php'=>'FAQ', 'login.php'=>'Employee Login'];
?>
<nav aria-label="Main navigation">
  <?php foreach ($links as $url => $title): ?>
    <a href="<?= $url ?>" <?= $active === $url ? 'aria-current="page"' : '' ?>><?= $title ?></a>
  <?php endforeach; ?>
</nav>
