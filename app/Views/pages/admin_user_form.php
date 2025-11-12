<h1><?= htmlspecialchars($formTitle) ?></h1>

<?php if (isset($error)): ?>
  <div class="message error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card">
  <form method="POST" class="event-form">
    <div class="form-row">
      <div class="form-group">
        <label for="first_name">First Name *</label>
        <input
          type="text"
          id="first_name"
          name="first_name"
          required
          value="<?= isset($userData) ? htmlspecialchars(explode(' ', $userData['name'])[0]) : '' ?>"
          placeholder="Enter first name">
      </div>

      <div class="form-group">
        <label for="last_name">Last Name *</label>
        <input
          type="text"
          id="last_name"
          name="last_name"
          required
          value="<?= isset($userData) ? htmlspecialchars(explode(' ', $userData['name'], 2)[1] ?? '') : '' ?>"
          placeholder="Enter last name">
      </div>
    </div>

    <div class="form-group">
      <label for="email">Email *</label>
      <input
        type="email"
        id="email"
        name="email"
        required
        value="<?= isset($userData) ? htmlspecialchars($userData['email']) : '' ?>"
        placeholder="user@example.com">
    </div>

    <?php if (!isset($userData)): ?>
    <div class="form-group">
      <label for="password">Password *</label>
      <input
        type="password"
        id="password"
        name="password"
        required
        placeholder="Enter password">
    </div>
    <?php endif; ?>

    <div class="form-group">
      <label for="role_id">Role *</label>
      <select id="role_id" name="role_id" required>
        <option value="">Select a role</option>
        <?php foreach ($roles as $role): ?>
          <option value="<?= $role['role_id'] ?>"
            <?= isset($userData) && $userData['role'] === $role['name'] ? 'selected' : '' ?>>
            <?= htmlspecialchars(ucfirst($role['name'])) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary"><?= htmlspecialchars($submitText) ?></button>
      <a href="/admin/users" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>
