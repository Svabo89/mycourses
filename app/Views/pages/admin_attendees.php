<div style="margin-bottom: 20px;">
  <a href="/admin/events" class="btn btn-secondary">Back to Events</a>
</div>

<h1>Registered Attendees</h1>

<div class="card" style="margin-bottom: 20px;">
  <h2><?= htmlspecialchars($event['event_name']) ?></h2>
  <div class="event-info">
    <div class="info-item">
      <strong>Start:</strong>
      <p><?= htmlspecialchars(date('l, F j, Y \a\t g:i A', strtotime($event['start_date']))) ?></p>
    </div>
    <div class="info-item">
      <strong>End:</strong>
      <p><?= htmlspecialchars(date('l, F j, Y \a\t g:i A', strtotime($event['end_date']))) ?></p>
    </div>
    <div class="info-item">
      <strong>Venue:</strong>
      <p><?= htmlspecialchars($event['venue_name']) ?></p>
    </div>
    <div class="info-item">
      <strong>Capacity:</strong>
      <p><?= $event['registered_count'] ?> / <?= $event['allowed_number'] ?> registered</p>
    </div>
  </div>
</div>

<?php if (empty($attendees)): ?>
  <div class="card">
    <p>No attendees have registered for this event yet.</p>
  </div>
<?php else: ?>
  <table class="rit-table">
    <thead>
      <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Registration Date</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($attendees as $attendee): ?>
      <tr>
        <td><?= htmlspecialchars($attendee['first_name'] . ' ' . $attendee['last_name']) ?></td>
        <td><?= htmlspecialchars($attendee['email']) ?></td>
        <td><?= htmlspecialchars(date('M j, Y g:i A', strtotime($attendee['registration_date']))) ?></td>
        <td>
          <form method="POST" action="/admin/attendees/remove" style="display: inline;" onsubmit="return confirm('Are you sure you want to remove this attendee from the event?');">
            <input type="hidden" name="event_id" value="<?= $event['event_id'] ?>">
            <input type="hidden" name="attendee_id" value="<?= $attendee['attendee_id'] ?>">
            <button type="submit" class="btn" style="padding: 5px 10px; font-size: 14px; background-color: #dc3545; color: white;">Remove</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
