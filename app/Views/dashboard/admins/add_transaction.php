<main class="clients-dashboard myaccount">
  <div class="clients-dashboard__inner">
    
    <?php require_once('app/Views/dashboard/admins/sidebar.php'); ?>
    
    <div class="clients-dashboard__body">
      <h1 class="h1">Add Manual Transaction</h1>

      <section class="cpn-container pd">
        <?php 
          if (isset($_GET['status'])) {
            if ($_GET['status'] === 'success') {
              echo '<div class="status-message success-message">Transaction added successfully!</div>';
            } else if ($_GET['status'] === 'error') {
              $errorMessage = isset($_GET['message']) ? htmlspecialchars($_GET['message']) : 'An unknown error occurred.';
              echo '<div class="status-message error-message">Error: ' . $errorMessage . '</div>';
            }
          }
        ?>

        <form action="/admins/clients/add-transaction" method="POST" class="form-grid">

          <fieldset class="form-grid__group">
            <legend class="form-grid__legend">Transaction Details</legend>

            <div class="form-group">
              <label for="client_id">Client</label>
              <select id="client_id" name="client_id" required>
                <option value="">-- Select a Client --</option>
                <?php if (!empty($clients)): ?>
                  <?php foreach ($clients as $client): ?>
                    <option value="<?= $client['id'] ?>">
                      <?= htmlspecialchars($client['first_name']) ?> <?= htmlspecialchars($client['last_name']) ?> (<?= htmlspecialchars($client['email']) ?>)
                    </option>
                  <?php endforeach; ?>
                <?php endif; ?>
              </select>
            </div>

            <div class="form-group">
              <label for="action">Transaction Type</label>
              <select name="action" id="action" required>
                <option value="D">Deposit</option>
                <option value="W">Withdrawal</option>
              </select>
            </div>

            <div class="form-group">
              <label for="amount">Amount (€)</label>
              <input type="number" id="amount" name="amount" step="0.01" placeholder="e.g., 100.00" required>
            </div>

            <div class="form-group">
              <label for="description">Description</label>
              <textarea id="description" name="description" rows="3" placeholder="e.g., Manual deposit"></textarea>
            </div>

            <div class="form-group">
              <label for="created_at">Creation Date</label>
              <input type="datetime-local" id="created_at" name="created_at">
            </div>
          </fieldset>

          <div class="form-actions">
            <button type="submit" class="cpn-btn">Add Transaction</button>
          </div>
        </form>
      </section>
    </div>
  </div>
</main>

<style>
  .clients-dashboard__body {
    color: #cbd5e1;
  }
  .form-grid {
    max-width: 600px;
  }
  .form-grid__group {
    border: 1px solid #334155;
    padding: 1.5rem;
    border-radius: 8px;
    background-color: #1E293B;
  }
  .form-grid__legend {
    padding: 0 0.5rem;
    font-weight: bold;
    font-size: 1.1rem;
    color: #f8fafc;
  }
  .form-group {
    display: flex;
    flex-direction: column;
    margin-bottom: 1rem;
  }
  .form-group label {
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: #94a3b8;
  }
  .form-group input,
  .form-group select,
  .form-group textarea {
    padding: 0.8rem;
    border: 1px solid #475569;
    border-radius: 4px;
    font-size: 1rem;
    background-color: #0F172A;
    color: #f8fafc;
    font-family: inherit;
  }
  .form-actions {
    margin-top: 1rem;
    text-align: right;
  }
  .cpn-btn {
    background-color: #3B82F6;
    color: white;
    padding: 0.8rem 1.5rem;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1rem;
    font-weight: bold;
  }
  .cpn-btn:hover {
    background-color: #2563eb;
  }
  .status-message {
    padding: 1rem;
    margin-bottom: 1.5rem;
    border-radius: 5px;
    font-size: 1rem;
    border: 1px solid;
  }
  .success-message {
    background-color: rgba(22, 163, 74, 0.2);
    color: #a7f3d0;
    border-color: #16a34a;
  }
  .error-message {
    background-color: rgba(239, 68, 68, 0.2);
    color: #fca5a5;
    border-color: #ef4444;
  }
</style>