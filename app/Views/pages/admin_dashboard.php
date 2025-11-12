<h1>Admin Dashboard</h1>

<div class="admin-header">
  <h2>Event Management</h2>
  <a href="/admin/events/create" class="btn btn-primary">Create New Event</a>
</div>

<div class="admin-stats">
  <?php if (empty($eventStats)): ?>
    <div class="card">
      <p>No events in the system.</p>
      <a href="/admin/events/create" class="btn btn-primary">Create Your First Event</a>
    </div>
  <?php else: ?>
    <div class="admin-events-list">
      <?php foreach ($eventStats as $stats): ?>
        <?php
          $event = $stats['event'];
          $registered = $stats['registered'];
          $percentFull = ($event->getTotalSeats() > 0) ?
            round(($registered / $event->getTotalSeats()) * 100) : 0;
        ?>
        <div class="admin-event-card card">
          <h3><?= htmlspecialchars($event->getTitle()) ?></h3>

          <div class="admin-event-info">
            <p><strong>Date:</strong> <?= htmlspecialchars(date('F j, Y g:i A', strtotime($event->getDate()))) ?></p>
            <p><strong>Location:</strong> <?= htmlspecialchars($event->getLocation()) ?></p>
          </div>

          <div class="admin-stats-section">
            <div class="stat-box">
              <span class="stat-label">Registered</span>
              <span class="stat-value"><?= $registered ?></span>
            </div>

            <div class="stat-box">
              <span class="stat-label">Available</span>
              <span class="stat-value"><?= $event->getAvailableSeats() ?></span>
            </div>

            <div class="stat-box">
              <span class="stat-label">Total Capacity</span>
              <span class="stat-value"><?= $event->getTotalSeats() ?></span>
            </div>

            <div class="stat-box">
              <span class="stat-label">Filled</span>
              <span class="stat-value"><?= $percentFull ?>%</span>
            </div>
          </div>

          <div class="progress-bar">
            <div class="progress-fill" style="width: <?= $percentFull ?>%"></div>
          </div>

          <div class="admin-actions">
            <a href="/admin/events/edit?id=<?= $event->getId() ?>" class="btn btn-primary btn-small">Edit</a>
            <form method="POST" action="/admin/events/delete" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this event?');">
              <input type="hidden" name="id" value="<?= $event->getId() ?>">
              <button type="submit" class="btn btn-danger btn-small">Delete</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
