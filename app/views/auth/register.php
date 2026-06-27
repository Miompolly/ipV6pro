<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register — IPv6Pro</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="<?= APP_URL ?>/css/auth.css?v=<?= filemtime(APP_ROOT . '/public/css/auth.css') ?>">
</head>
<body>
<div class="auth-bg"><div class="blob b1"></div><div class="blob b2"></div><div class="grid-overlay"></div></div>
<div class="auth-wrap">
  <a href="/" class="auth-brand"><i class="fas fa-network-wired"></i> IPv6<span>Pro</span></a>
  <div class="auth-card glass">
    <h1>Create Account</h1>
    <p class="auth-sub">Join the network intelligence platform</p>
    <?php if (!empty($error)): ?>
    <div class="alert alert-error"><i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="<?= APP_URL ?>/register" class="auth-form">
      <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= $csrf ?>">
      <div class="field">
        <label>Full Name</label>
        <div class="input-wrap"><i class="fas fa-user"></i><input type="text" name="name" placeholder="John Doe" required autofocus></div>
      </div>
      <div class="field">
        <label>Email Address</label>
        <div class="input-wrap"><i class="fas fa-envelope"></i><input type="email" name="email" placeholder="you@example.com" required></div>
      </div>
      <div class="field">
        <label>Password</label>
        <div class="input-wrap"><i class="fas fa-lock"></i><input type="password" name="password" placeholder="Min 8 characters" required minlength="8"></div>
      </div>
      <button type="submit" class="btn-auth"><i class="fas fa-user-plus"></i> Create Account</button>
    </form>
    <p class="auth-switch">Already have an account? <a href="<?= APP_URL ?>/login">Sign in</a></p>
  </div>
</div>
</body>
</html>
