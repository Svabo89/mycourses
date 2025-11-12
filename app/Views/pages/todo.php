<div class="todo-container">
  <h1>TODO: Show Registered Attendees</h1>

  <div class="card">
    <p class="todo-message">This feature will be implemented soon... i hope =) .</p>

    <?php if (isset($event) && $event): ?>
      <div class="event-info-box">
        <h3>Event: <?= htmlspecialchars($event['event_name']) ?></h3>
        <p><strong>Event ID:</strong> <?= $event['event_id'] ?></p>
        <p><strong>Venue:</strong> <?= htmlspecialchars($event['venue_name']) ?></p>
        <p><strong>Start:</strong> <?= htmlspecialchars(date('F j, Y g:i A', strtotime($event['start_date']))) ?></p>
        <p><strong>Registered:</strong> <?= $event['registered_count'] ?> / <?= $event['allowed_number'] ?></p>
      </div>
    <?php elseif (isset($eventId)): ?>
      <p>Event ID: <strong><?= htmlspecialchars($eventId) ?></strong></p>
    <?php endif; ?>

    <?php if (isset($message)): ?>
      <p class="error-message"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    
    
  
  </div>

  <a href="/admin/events" class="btn btn-primary">Back to All Events</a>
</div>
