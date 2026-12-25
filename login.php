<?php
require_once __DIR__ . '/includes/common.php';
$me = $_SESSION['user'] ?? null;
if ($me) { header('Location: ' . HOME[$me['role']]); exit; }
$demo = [
    ['member@gym.com',  'Member',  'Book sessions and manage your membership'],
    ['trainer@gym.com', 'Trainer', 'View your schedule and log completed sessions'],
    ['manager@gym.com', 'Manager', 'Manage plans, members, and reports'],
];
?><!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Log in | <?= BRAND ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="css/base.css">
<link rel="stylesheet" href="css/site.css">
<link rel="stylesheet" href="css/login.css">
</head>
<body>
<div class="auth-wrap">
  <aside class="auth-side">
    <a class="pub-brand" dir="ltr" href="index.php"><span class="mark"><i class="fa-solid fa-bolt"></i></span><span class="brand-txt">Pulse<b>Gym</b></span></a>
    <h1>Welcome back<br><em>to your gym</em></h1>
    <ul>
      <li><i class="fa-solid fa-check"></i> Member: membership, session booking, and payments</li>
      <li><i class="fa-solid fa-check"></i> Trainer: schedule and session completion</li>
      <li><i class="fa-solid fa-check"></i> Manager: plans, members, and reports</li>
    </ul>
  </aside>

  <div class="auth-card-wrap">
    <div class="auth-card">
      <h2>Log in</h2>
      <p class="muted small">Log in with your email and password to open your dashboard.</p>

      <form id="loginForm" novalidate>
        <div class="field">
          <label for="email">Email Address</label>
          <input id="email" name="email" type="email" autocomplete="username" placeholder="you@gym.com" required dir="ltr">
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input id="password" name="password" type="password" autocomplete="current-password" placeholder="••••••" required dir="ltr">
        </div>
        <p class="err" id="loginErr" hidden></p>
        <button class="btn block" type="submit" id="loginBtn"><i class="fa-solid fa-right-to-bracket"></i> Log in</button>
      </form>

      <p class="small muted" style="margin-top:.9rem">New to PulseGym? <a href="register.php">Create a new account</a></p>

      <div class="demo-box">
        <b class="small">Demo accounts — password <code>123456</code></b>
        <ul class="demo-list">
          <?php foreach ($demo as [$email, $role, $what]): ?>
            <li>
              <button type="button" class="demo-pick" data-email="<?= h($email) ?>"><code dir="ltr"><?= h($email) ?></code></button>
              <span><?= h($role) ?> — <?= h($what) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</div>
<script src="js/core.js"></script>
<script src="js/login.js"></script>
</body>
</html>
