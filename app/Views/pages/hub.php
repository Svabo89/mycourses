<section class="hero">
  <h1>Welcome to EventSync Hub</h1>
  <p class="hero-subtitle">Your central hub for RIT events and campus activities</p>

  <?php if (!isset($user) || !$user): ?>
    <div class="hero-actions">
      <a href="/signin" class="btn btn-primary">Sign In</a>
      <a href="/events" class="btn btn-secondary">Browse Events</a>
    </div>
  <?php else: ?>
    <?php
    $_SESSION['visits'] = ($_SESSION['visits'] ?? 0) + 1;
    $loginAt = isset($_SESSION['login_time']) ? date('Y-m-d H:i:s', $_SESSION['login_time']) : 'Unknown';
    ?>
    <div style="background: #f5f5f5; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
      <p><strong>Welcome, <?= htmlspecialchars($user->getName()) ?>!</strong></p>
      <p>Login time: <?= htmlspecialchars($loginAt) ?></p>
      <p>Attending Events: <?= (int)$_SESSION['visits'] ?></p>
    </div>
    <div class="hero-actions">
      <a href="/events" class="btn btn-primary">Browse Events</a>
      <a href="/my-registrations" class="btn btn-secondary">My Registrations</a>
    </div>
  <?php endif; ?>
</section>

<section class="features">
  <div class="feature-card">
    <h3>Discover Events</h3>
    <p>Browse upcoming hackathons, career fairs, workshops, and campus activities.</p>
  </div>

  <div class="feature-card">
    <h3>Register Easily</h3>
    <p>Quick and simple registration process. Manage all your events in one place.</p>
  </div>

  <div class="feature-card">
    <h3>Stay Updated</h3>
    <p>Get real-time availability updates and never miss out on your favorite events.</p>
  </div>
</section>

<section class="info-section">
  <h2>About EventSync</h2>
  <p>EventSync is RIT's premier event management platform, designed to connect students with exciting campus opportunities. Whether you're looking for professional development, networking, or just fun activities, EventSync makes it easy to discover and participate in events that matter to you.</p>
</section>
