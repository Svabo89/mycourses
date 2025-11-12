<h1><?= htmlspecialchars($formTitle) ?></h1>

<?php if (isset($error)): ?>
  <div class="message error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card">
  <form method="POST" class="event-form">
    <div class="form-group">
      <label for="name">Event Name *</label>
      <input
        type="text"
        id="name"
        name="name"
        required
        value="<?= isset($eventData) ? htmlspecialchars($eventData['event_name']) : '' ?>"
        placeholder="Enter event name">
    </div>

    <div class="form-group">
      <label for="description">Description</label>
      <textarea
        id="description"
        name="description"
        rows="4"
        placeholder="Enter event description"><?= isset($eventData) ? htmlspecialchars($eventData['description'] ?? '') : '' ?></textarea>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="start_date">Start Date & Time *</label>
        <input
          type="datetime-local"
          id="start_date"
          name="start_date"
          required
          value="<?= isset($eventData) ? date('Y-m-d\TH:i', strtotime($eventData['start_date'])) : '' ?>">
      </div>

      <div class="form-group">
        <label for="end_date">End Date & Time *</label>
        <input
          type="datetime-local"
          id="end_date"
          name="end_date"
          required
          value="<?= isset($eventData) ? date('Y-m-d\TH:i', strtotime($eventData['end_date'])) : '' ?>">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="allowed_number">Allowed Number *</label>
        <input
          type="number"
          id="allowed_number"
          name="allowed_number"
          required
          min="1"
          value="<?= isset($eventData) ? $eventData['allowed_number'] : '' ?>"
          placeholder="100">
      </div>

      <div class="form-group">
        <label for="venue_id">Venue *</label>
        <select id="venue_id" name="venue_id" required>
          <option value="">Select a venue</option>
          <?php foreach ($venues as $venue): ?>
            <option value="<?= $venue['venue_id'] ?>"
              <?= isset($eventData) && $eventData['venue_name'] === $venue['name'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($venue['name']) ?> (Capacity: <?= $venue['capacity'] ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary"><?= htmlspecialchars($submitText) ?></button>
      <a href="/admin/events" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>
