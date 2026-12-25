<?php
require_once __DIR__ . '/includes/common.php';
require_once __DIR__ . '/config/db.php';
/* Home العامة: تعرض Plans والمدربين from قاعدة البيانات.
   لو القاعدة لم تُستورد in, تعرض رسالة بدل ما تقع. */

$plans = $trainers = [];
$counts = ['members' => 0, 'trainers' => 0, 'sessions' => 0];
$dbError = false;
try {
    $plans    = db()->query('SELECT * FROM plans WHERE active = 1 ORDER BY price')->fetchAll();
    $trainers = db()->query("SELECT u.name, t.specialty, t.bio
                             FROM users u JOIN trainer_profiles t ON t.user_id = u.id
                             WHERE u.role = 'Trainer' AND u.active = 1 ORDER BY u.name")->fetchAll();
    $counts['members']  = (int)db()->query("SELECT COUNT(*) FROM users WHERE role = 'Member'")->fetchColumn();
    $counts['trainers'] = (int)db()->query("SELECT COUNT(*) FROM users WHERE role = 'Trainer'")->fetchColumn();
    $counts['sessions'] = (int)db()->query("SELECT COUNT(*) FROM sessions WHERE status = 'Completed'")->fetchColumn();
} catch (Throwable $e) {
    $dbError = true;
}
$me = $_SESSION['user'] ?? null;
?><!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= BRAND ?> — Gym Management</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="css/base.css">
<link rel="stylesheet" href="css/site.css">
<link rel="stylesheet" href="css/index.css">
</head>
<body>
<header class="pub-top">
  <a class="pub-brand" dir="ltr" href="index.php"><span class="mark"><i class="fa-solid fa-bolt"></i></span><span class="brand-txt">Pulse<b>Gym</b></span></a>
  <nav class="pub-nav">
    <a class="hide-sm" href="#plans">Plans</a>
    <a class="hide-sm" href="#how">How It Works</a>
    <a class="hide-sm" href="#trainers">Trainers</a>
    <?php if ($me): ?>
      <a class="btn sm" href="<?= h(HOME[$me['role']]) ?>">My Dashboard</a>
    <?php else: ?>
      <a href="login.php">Log in</a>
      <a class="btn sm" href="register.php">Create account</a>
    <?php endif; ?>
  </nav>
</header>

<section class="hero">
  <div class="pub-wrap hero-in">
    <div class="hero-copy">
      <span class="eyebrow"><i class="fa-solid fa-dumbbell"></i> Complete Gym Management System</span>
      <h1>A Gym That Runs Smoothly<br><em>From Membership to Every Session</em></h1>
      <p class="lead">PulseGym brings memberships, sessions, and trainers together. Members book sessions and track payments, trainers manage their schedules, and managers get a clear view of the business.</p>
      <div class="row wrap hero-cta">
        <a class="btn" href="register.php">Get Started <i class="fa-solid fa-arrow-left"></i></a>
        <a class="btn ghost light" href="#plans">View Plans</a>
      </div>
      <div class="hero-nums">
        <div><b><?= (int)$counts['members'] ?></b><span>Registered Members</span></div>
        <div><b><?= (int)$counts['trainers'] ?></b><span>Trainer</span></div>
        <div><b><?= (int)$counts['sessions'] ?></b><span>Completed Sessions</span></div>
      </div>
    </div>

    <div class="hero-card">
      <div class="hc-top"><span class="hc-dot"></span> Member Dashboard</div>
      <div class="hc-row">
        <span class="hc-k">Current Membership</span>
        <span class="hc-v"><span class="badge active"><span class="dot"></span>Active</span> All-Access Plan</span>
      </div>
      <div class="hc-row">
        <span class="hc-k">Next Session</span>
        <span class="hc-v">Tuesday, 10:00 AM · Alex Morgan</span>
      </div>
      <div class="hc-row">
        <span class="hc-k">Sessions This Month</span>
        <span class="hc-v">3 of 4</span>
      </div>
      <div class="hc-bar"><span style="width:75%"></span></div>
      <div class="hc-foot"><i class="fa-solid fa-circle-check"></i> Everything is tracked and linked to its invoice</div>
    </div>
  </div>
</section>

<section class="section" id="plans">
  <div class="pub-wrap">
    <div class="section-head">
      <span class="eyebrow">Plans</span>
      <h2>Choose the plan that fits you</h2>
      <p class="muted">Every plan includes trainer booking. Payments are simulated for this project.</p>
    </div>
    <?php if ($dbError): ?>
      <div class="notice"><i class="fa-solid fa-triangle-exclamation"></i>
        Database not imported yet. In phpMyAdmin, choose Import and upload <code>database.sql</code>.</div>
    <?php endif; ?>
    <div class="plans">
      <?php foreach ($plans as $i => $p): ?>
        <article class="plan<?= $i === 1 ? ' best' : '' ?>">
          <?php if ($i === 1): ?><span class="plan-tag">Most Popular</span><?php endif; ?>
          <h3><?= h($p['name']) ?></h3>
          <div class="plan-price"><?= money($p['price']) ?></div>
          <div class="plan-dur">For <?= (int)$p['duration_days'] ?> days</div>
          <p class="plan-desc"><?= h($p['description']) ?></p>
          <ul class="plan-list">
            <li><i class="fa-solid fa-check"></i> Full gym access</li>
            <?php if ((int)$p['sessions_included'] > 0): ?>
              <li><i class="fa-solid fa-check"></i> <?= (int)$p['sessions_included'] ?> personal training session</li>
            <?php else: ?>
              <li><i class="fa-solid fa-check"></i> No personal training sessions included (you can add them later)</li>
            <?php endif; ?>
            <li><i class="fa-solid fa-check"></i> Track sessions and payments from your account</li>
          </ul>
          <a class="btn block<?= $i === 1 ? '' : ' ghost' ?>" href="register.php">Join Now</a>
        </article>
      <?php endforeach; ?>
      <?php if (!$plans && !$dbError): ?>
        <p class="muted">No plans are available right now.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section alt" id="how">
  <div class="pub-wrap">
    <div class="section-head">
      <span class="eyebrow">Your Journey</span>
      <h2>Four steps from sign-up to your first session</h2>
    </div>
    <div class="steps">
      <div class="step"><span class="n">1</span><h3>Create an account</h3><p>Your name, email, and phone are collected. Passwords are securely hashed.</p></div>
      <div class="step"><span class="n">2</span><h3>Choose a plan and pay</h3><p>Payments are simulated: choose card, cash, or wallet, and an invoice is recorded.</p></div>
      <div class="step"><span class="n">3</span><h3>Book a session</h3><p>Choose a trainer and time. The system prevents booking conflicts.</p></div>
      <div class="step"><span class="n">4</span><h3>Track everything</h3><p>Your dashboard keeps sessions, payments, and trainer notes in one place.</p></div>
    </div>
  </div>
</section>

<section class="section" id="trainers">
  <div class="pub-wrap">
    <div class="section-head">
      <span class="eyebrow">Our Team</span>
      <h2>Meet our trainers</h2>
    </div>
    <div class="coaches">
      <?php foreach ($trainers as $t): ?>
        <article class="coach">
          <div class="coach-av"><?= h(mb_substr($t['name'], 0, 1)) ?></div>
          <h3><?= h($t['name']) ?></h3>
          <div class="coach-tag"><?= h($t['specialty']) ?></div>
          <p class="muted small"><?= h($t['bio']) ?></p>
        </article>
      <?php endforeach; ?>
      <?php if (!$trainers): ?><p class="muted">No trainers have joined yet.</p><?php endif; ?>
    </div>
  </div>
</section>

<footer class="pub-foot">
  <span class="pub-brand" dir="ltr"><span class="mark"><i class="fa-solid fa-bolt"></i></span><span class="brand-txt">Pulse<b>Gym</b></span></span>
  <span class="sp"></span>
  <span>PHP + MySQL project — English LTR interface</span>
  <a href="login.php">Log in</a>
</footer>

<script src="js/core.js"></script>
<script src="js/index.js"></script>
</body>
</html>
