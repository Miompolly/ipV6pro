<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign In — IPv6Pro</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="<?= APP_URL ?>/css/auth.css?v=<?= filemtime(APP_ROOT . '/public/css/auth.css') ?>">
</head>
<body>
<div class="auth-bg"><div class="blob b1"></div><div class="blob b2"></div><div class="grid-overlay"></div></div>
<div class="auth-wrap">
  <a href="/" class="auth-brand"><i class="fas fa-network-wired"></i> IPv6<span>Pro</span></a>
  <div class="auth-card glass">
    <h1>Welcome Back</h1>
    <p class="auth-sub">Sign in to your network control center</p>
    <?php if (!empty($error)): ?>
    <div class="alert alert-error"><i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="<?= APP_URL ?>/login" class="auth-form">
      <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= $csrf ?>">
      <div class="field">
        <label>Email Address</label>
        <div class="input-wrap"><i class="fas fa-envelope"></i><input type="email" name="email" placeholder="admin@ipv6pro.local" required autofocus></div>
      </div>
      <div class="field">
        <label>Password</label>
        <div class="input-wrap"><i class="fas fa-lock"></i><input type="password" name="password" placeholder="••••••••" required></div>
      </div>
      <button type="submit" class="btn-auth"><i class="fas fa-sign-in-alt"></i> Sign In</button>
    </form>
    <p class="auth-switch">Don't have an account? <a href="<?= APP_URL ?>/register">Create one</a></p>
    <div class="demo-creds"><i class="fas fa-info-circle"></i> Demo: admin@ipv6pro.local / password</div>
  </div>
</div>
</body>
</html>
