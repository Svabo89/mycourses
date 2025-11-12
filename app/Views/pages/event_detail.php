<div class="event-detail">
  <h1><?= htmlspecialchars($event->getTitle()) ?></h1>

  <?php if (isset($message)): ?>
    <div class="message <?= strpos($message, 'Success') !== false ? 'success' : 'error' ?>">
      <?= htmlspecialchars($message) ?>
    </div>
  <?php endif; ?>

  <div class="card">
    <h2>Event Details</h2>
    <p class="event-description-full"><?= htmlspecialchars($event->getDescription()) ?></p>

    <div class="event-info">
      <div class="info-item">
        <strong>Date & Time:</strong>
        <p><?= htmlspecialchars(date('l, F j, Y \a\t g:i A', strtotime($event->getDate()))) ?></p>
      </div>

      <div class="info-item">
        <strong>Location:</strong>
        <p><?= htmlspecialchars($event->getLocation()) ?></p>
      </div>

      <div class="info-item">
        <strong>Capacity:</strong>
        <p><?= $event->getAvailableSeats() ?> seats available (<?= $event->getTotalSeats() ?> total)</p>
      </div>
    </div>

    <?php if (!isset($user) || !$user): ?>
      <div class="action-section">
        <p class="info-text">Please <a href="/signin">sign in</a> to register for this event.</p>
      </div>
    <?php elseif ($user->isAdmin()): ?>
      <div class="action-section">
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
          <form method="POST" action="/events/show?id=<?= $event->getId() ?>" style="display: inline;">
            <?php if ($isRegistered): ?>
              <button type="submit" name="action" value="unregister" class="btn btn-secondary">Unregister</button>
            <?php else: ?>
              <?php if ($event->hasSeatsAvailable()): ?>
                <button type="submit" name="action" value="register" class="btn btn-primary">Register for Event</button>
              <?php endif; ?>
            <?php endif; ?>
          </form>
          <a href="/admin/events/edit?id=<?= $event->getId() ?>" class="btn btn-secondary">Edit Event</a>
          <form method="POST" action="/admin/events/delete" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this event? This action cannot be undone.');">
            <input type="hidden" name="id" value="<?= $event->getId() ?>">
            <button type="submit" class="btn" style="background-color: #dc3545; color: white;">Delete Event</button>
          </form>
        </div>
        <?php if ($isRegistered): ?>
          <p class="info-text" style="margin-top: 10px;">You are registered for this event.</p>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <div class="action-section">
        <form method="POST" action="/events/show?id=<?= $event->getId() ?>">
          <?php if ($isRegistered): ?>
            <button type="submit" name="action" value="unregister" class="btn btn-secondary">Unregister</button>
            <p class="info-text">You are registered for this event.</p>
          <?php else: ?>
            <?php if ($event->hasSeatsAvailable()): ?>
              <button type="submit" name="action" value="register" class="btn btn-primary">Register for Event</button>
            <?php else: ?>
              <p class="info-text error">This event is currently full.</p>
            <?php endif; ?>
          <?php endif; ?>
        </form>
      </div>
    <?php endif; ?>
  </div>

  <a href="/events" class="btn btn-secondary">Back to All Events</a>
</div>
