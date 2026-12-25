<?php
require_once __DIR__ . '/includes/common.php';
$me = $_SESSION['user'] ?? null;
if ($me) { header('Location: ' . HOME[$me['role']]); exit; }
?><!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create account | <?= BRAND ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="css/base.css">
<link rel="stylesheet" href="css/site.css">
<link rel="stylesheet" href="css/register.css">
</head>
<body>
<div class="auth-wrap">
  <aside class="auth-side">
    <a class="pub-brand" dir="ltr" href="index.php"><span class="mark"><i class="fa-solid fa-bolt"></i></span><span class="brand-txt">Pulse<b>Gym</b></span></a>
    <h1>One quick step<br><em>Then you’re ready to train</em></h1>
    <ul>
      <li><i class="fa-solid fa-check"></i> Free account. Choose a membership later.</li>
      <li><i class="fa-solid fa-check"></i> Passwords are securely stored with password_hash</li>
      <li><i class="fa-solid fa-check"></i> Choose a plan and make a simulated payment after signing up</li>
    </ul>
  </aside>

  <div class="auth-card-wrap">
    <div class="auth-card">
      <h2>Create account</h2>
      <p class="muted small">Just your basic details. Choose a plan next.</p>

      <form id="regForm" novalidate>
        <div class="field">
          <label for="name">Full Name</label>
          <input id="name" name="name" type="text" autocomplete="name" placeholder="Mariam Sayed" required>
        </div>
        <div class="form-row">
          <div class="field">
            <label for="email">Email Address</label>
            <input id="email" name="email" type="email" autocomplete="email" placeholder="you@gym.com" required dir="ltr">
          </div>
          <div class="field">
            <label for="phone">Phone Number</label>
            <input id="phone" name="phone" type="tel" inputmode="numeric" placeholder="01012345678" required dir="ltr">
          </div>
        </div>
        <div class="form-row">
          <div class="field">
            <label for="gender">Type</label>
            <select id="gender" name="gender">
              <option value="Female">Female</option>
              <option value="Male">Male</option>
            </select>
          </div>
          <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="new-password" placeholder="At least 6 characters" required dir="ltr">
          </div>
        </div>
        <p class="err" id="regErr" hidden></p>
        <button class="btn block" type="submit" id="regBtn"><i class="fa-solid fa-user-plus"></i> Create account</button>
      </form>

      <p class="small muted" style="margin-top:.9rem">Already have an account? <a href="login.php">Log in</a></p>
    </div>
  </div>
</div>
<script src="js/core.js"></script>
<script src="js/register.js"></script>
</body>
</html>
