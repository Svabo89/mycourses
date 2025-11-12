<div class="error-container">
  <h1>Error</h1>

  <div class="card error-card">
    <p class="error-message"><?= htmlspecialchars($message ?? 'An unexpected error occurred.') ?></p>

    <div class="error-details">
      <h3>Troubleshooting Steps:</h3>
      <ol>
        <li>Check that MySQL server is running</li>
        <li>Check PHP error logs for detailed information</li>
      </ol>
    </div>
  </div>

  <a href="/hub" class="btn btn-primary">Return to Home</a>
</div>
