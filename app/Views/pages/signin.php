<div class="auth-container">
  <div class="auth-card">
    <h1>Sign In</h1>

    <?php if (isset($error)): ?>
      <div class="message error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="/signin" class="auth-form">
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required placeholder="your.email@rit.edu">
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required placeholder="Enter your password">
      </div>

      <button type="submit" class="btn btn-primary btn-block">Sign In</button>
    </form>

    <div class="auth-footer">
      <p>Don't have an account? <a href="/signup">Sign up here</a></p>
    </div>

    <div class="demo-credentials">
      <h3>Demo Credentials</h3>
      <p><strong>Attendee:</strong> kxmzgr@rit.edu / test123</p>
      <p><strong>Admin:</strong> admin@rit.edu / test123</p>
    </div>
  </div>
</div>
