<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
  <h1>Manage Users</h1>
  <a href="/admin/users/create" class="btn btn-primary">Create New User</a>
</div>

<p class="info-note">Manage all users in the system.</p>

<?php if (empty($users)): ?>
  <div class="card">
    <p>No users found in the database.</p>
  </div>
<?php else: ?>
  <table class="rit-table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $u): ?>
      <tr>
        <td><?= htmlspecialchars($u['attendee_id']) ?></td>
        <td><?= htmlspecialchars($u['first_name'] . ' ' . $u['last_name']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= htmlspecialchars(ucfirst($u['role'])) ?></td>
        <td>
          <div style="display: flex; gap: 10px;">
            <a href="/admin/users/edit?id=<?= $u['attendee_id'] ?>" class="btn btn-secondary" style="padding: 5px 10px; font-size: 14px;">Edit</a>
            <form method="POST" action="/admin/users/delete" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">
              <input type="hidden" name="id" value="<?= $u['attendee_id'] ?>">
              <button type="submit" class="btn" style="padding: 5px 10px; font-size: 14px; background-color: #dc3545; color: white;">Delete</button>
            </form>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
