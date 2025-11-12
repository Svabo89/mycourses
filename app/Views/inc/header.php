<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'EventSync Hub') ?></title>
  <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body>
<header class="navbar">
  <div class="logo">EventSync Hub</div>
  <nav>
    <a href="/hub">Home</a>
    <a href="/events">Events</a>
    <?php if (isset($user) && $user): ?>
      <a href="/my-registrations">My Events</a>
      <?php if ($user->isAdmin()): ?>
        <a href="/admin/events">Events</a>
        <a href="/admin/users">Users</a>
        <a href="/admin/venues">Venues</a>
      <?php endif; ?>
      <span class="user-info">Welcome, <?= htmlspecialchars($user->getName()) ?></span>
      <a href="/signout" class="btn-logout">Logout</a>
    <?php else: ?>
      <a href="/signin">Sign In</a>
    <?php endif; ?>
  </nav>
</header>
<main class="content">
