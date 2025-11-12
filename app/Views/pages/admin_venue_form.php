<h1><?= htmlspecialchars($formTitle) ?></h1>

<?php if (isset($error)): ?>
  <div class="message error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card">
  <form method="POST" class="event-form">
    <div class="form-group">
      <label for="name">Venue Name *</label>
      <input
        type="text"
        id="name"
        name="name"
        required
        value="<?= isset($venueData) ? htmlspecialchars($venueData['name']) : '' ?>"
        placeholder="Enter venue name">
    </div>

    <div class="form-group">
      <label for="capacity">Capacity *</label>
      <input
        type="number"
        id="capacity"
        name="capacity"
        required
        min="1"
        value="<?= isset($venueData) ? $venueData['capacity'] : '' ?>"
        placeholder="100">
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary"><?= htmlspecialchars($submitText) ?></button>
      <a href="/admin/venues" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>
