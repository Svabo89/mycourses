<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
  <h1>All Events (PDO Database)</h1>
  <a href="/admin/events/create" class="btn btn-primary">Create New Event</a>
</div>

<p class="info-note">Manage all events in the system.</p>

<?php if (empty($events)): ?>
  <div class="card">
    <p>No events found in the database.</p>
    <p>Please make sure you have imported the <code>em.sql</code> file into MySQL.</p>
  </div>
<?php else: ?>
  <table class="rit-table">
    <thead>
      <tr>
        <th>Event</th>
        <th>Start</th>
        <th>End</th>
        <th>Venue</th>
        <th>Registered / Allowed</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($events as $event): ?>
      <tr>
        <td>
          <a href="/events/show?id=<?= $event['event_id'] ?>" style="color: #F76902; text-decoration: none;">
            <?= htmlspecialchars($event['event_name']) ?>
          </a>
        </td>
        <td><?= htmlspecialchars(date('M j, Y g:i A', strtotime($event['start_date']))) ?></td>
        <td><?= htmlspecialchars(date('M j, Y g:i A', strtotime($event['end_date']))) ?></td>
        <td><?= htmlspecialchars($event['venue_name']) ?></td>
        <td class="text-center">
          <a href="/admin/attendees?id=<?= $event['event_id'] ?>" class="attendee-link">
            <?= $event['registered_count'] ?> / <?= $event['allowed_number'] ?>
          </a>
        </td>
        <td>
          <div style="display: flex; gap: 10px;">
            <a href="/admin/events/edit?id=<?= $event['event_id'] ?>" class="btn btn-secondary" style="padding: 5px 10px; font-size: 14px;">Edit</a>
            <form method="POST" action="/admin/events/delete" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this event?');">
              <input type="hidden" name="id" value="<?= $event['event_id'] ?>">
              <button type="submit" class="btn" style="padding: 5px 10px; font-size: 14px; background-color: #dc3545; color: white;">Delete</button>
            </form>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <div class="card info-card">
<?php endif; ?>
