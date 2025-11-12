<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
  <h1>Manage Venues</h1>
  <a href="/admin/venues/create" class="btn btn-primary">Create New Venue</a>
</div>

<p class="info-note">Manage all venues in the system.</p>

<?php if (empty($venues)): ?>
  <div class="card">
    <p>No venues found in the database.</p>
  </div>
<?php else: ?>
  <table class="rit-table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Capacity</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($venues as $venue): ?>
      <tr>
        <td><?= htmlspecialchars($venue['venue_id']) ?></td>
        <td><?= htmlspecialchars($venue['name']) ?></td>
        <td><?= htmlspecialchars($venue['capacity']) ?></td>
        <td>
          <div style="display: flex; gap: 10px;">
            <a href="/admin/venues/edit?id=<?= $venue['venue_id'] ?>" class="btn btn-secondary" style="padding: 5px 10px; font-size: 14px;">Edit</a>
            <form method="POST" action="/admin/venues/delete" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this venue?');">
              <input type="hidden" name="id" value="<?= $venue['venue_id'] ?>">
              <button type="submit" class="btn" style="padding: 5px 10px; font-size: 14px; background-color: #dc3545; color: white;">Delete</button>
            </form>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
