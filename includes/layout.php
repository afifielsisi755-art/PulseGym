<?php
/* PulseGym — the dashboard shell: role guard, sidebar, top bar, per-page CSS and JS */
require_once __DIR__ . '/common.php';

/**
 * Guard + open the page.
 * $role is one role or a list of roles; anyone else is sent to the login page.
 */
function page_start($role, string $title, string $icon): void {
    $u = $_SESSION['user'] ?? null;
    $roles = (array)$role;
    if (!$u || !in_array($u['role'], $roles, true)) {
        header('Location: login.php');
        exit;
    }
    $file    = basename($_SERVER['SCRIPT_NAME']);
    $slug    = basename($file, '.php');
    $navRole = $u['role'];
    $first   = explode(' ', trim($u['name']))[0];
    $title   = str_replace('{n}', $first, $title);
    $GLOBALS['__slug'] = $slug;
    $GLOBALS['__user'] = $u;
    ?><!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= h($title) ?> | <?= BRAND ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="css/base.css">
<link rel="stylesheet" href="css/dashboard.css">
<link rel="stylesheet" href="css/<?= h($slug) ?>.css">
</head>
<body class="app">
<div class="shell" id="sh">
  <aside class="side" id="side">
    <a class="side-logo" dir="ltr" href="<?= h(HOME[$navRole]) ?>"><span class="mark"><i class="fa-solid fa-bolt"></i></span><span class="brand-txt">Pulse<b>Gym</b></span></a>
    <nav class="side-nav">
      <?php foreach (NAV[$navRole] as [$label, $href, $ic]): ?>
        <a href="<?= h($href) ?>" class="<?= $href === $file ? 'on' : '' ?>"><i class="fa-solid <?= h($ic) ?>"></i><span><?= h($label) ?></span></a>
      <?php endforeach; ?>
    </nav>
    <div class="side-foot">
      <a href="index.php"><i class="fa-solid fa-globe"></i><span>Home</span></a>
      <a href="#" data-logout><i class="fa-solid fa-right-from-bracket"></i><span>Log out</span></a>
    </div>
  </aside>
  <div class="main">
    <header class="top">
      <button class="ib" id="menuBtn" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
      <div class="search"><i class="fa-solid fa-magnifying-glass"></i><input id="gsearch" placeholder="Search this page…" aria-label="Search"></div>
      <div class="sp"></div>
      <div class="dd">
        <div class="av" id="avBtn" tabindex="0" role="button"><?= h(mb_substr($first, 0, 1)) ?></div>
        <div class="menu" id="avMenu">
          <b><?= h($u['name']) ?></b><p class="muted"><?= h(ROLE_LABEL[$navRole]) ?></p>
          <a href="#" data-logout><i class="fa-solid fa-right-from-bracket"></i> Log out</a>
        </div>
      </div>
    </header>
    <main class="content">
      <div class="page-head">
        <span class="page-ico"><i class="fa-solid <?= h($icon) ?>"></i></span>
        <h1><?= h($title) ?></h1>
      </div>
      <div id="pg">
<?php }

function page_end(): void {
    $slug = $GLOBALS['__slug'];
    $u    = $GLOBALS['__user'];
    ?>
      </div><!-- /#pg -->
    </main>
  </div><!-- /.main -->
</div><!-- /.shell -->
<script>window.ME = <?= json_encode(['id' => (int)$u['id'], 'name' => $u['name'], 'role' => $u['role']], JSON_UNESCAPED_UNICODE) ?>;</script>
<script src="js/core.js"></script>
<script src="js/shared.js"></script>
<script src="js/<?= h($slug) ?>.js"></script>
</body>
</html>
<?php }
