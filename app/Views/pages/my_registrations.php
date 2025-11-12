<h1>My Registrations</h1>

<?php if (empty($events)): ?>
  <div class="card">
    <p>You haven't registered for any events yet.</p>
    <a href="/events" class="btn btn-primary">Browse Events</a>
  </div>
<?php else: ?>
  <div class="events-grid">
    <?php foreach ($events as $event): ?>
      <div class="event-card">
        <h2><?= htmlspecialchars($event->getTitle()) ?></h2>
        <p class="event-description"><?= htmlspecialchars($event->getDescription()) ?></p>

        <div class="event-details">
          <p><strong>Date:</strong> <?= htmlspecialchars(date('F j, Y g:i A', strtotime($event->getDate()))) ?></p>
          <p><strong>Location:</strong> <?= htmlspecialchars($event->getLocation()) ?></p>
        </div>

        <a href="/events/show?id=<?= $event->getId() ?>" class="btn btn-primary">View Details</a>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
