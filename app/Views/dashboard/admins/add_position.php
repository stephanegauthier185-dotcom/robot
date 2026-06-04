<main class="clients-dashboard myaccount">
  <div class="clients-dashboard__inner">
    
    <?php require_once('app/Views/dashboard/admins/sidebar.php'); ?>
    
    <div class="clients-dashboard__body">
      <h1 class="h1">Add New Trading Position</h1>

      <section class="cpn-container pd">
        <?php 
          if (isset($_GET['status'])) {
            if ($_GET['status'] === 'success') {
              echo '<div class="status-message success-message">Position added successfully!</div>';
            } else if ($_GET['status'] === 'error') {
              $errorMessage = isset($_GET['message']) ? htmlspecialchars($_GET['message']) : 'An unknown error occurred.';
              echo '<div class="status-message error-message">Error: ' . $errorMessage . '</div>';
            }
          }
        ?>

        <form action="/admins/clients/add-position" method="POST" class="form-grid">

          <fieldset class="form-grid__group">
            <legend class="form-grid__legend">Client & Instrument</legend>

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
              <label for="pair">Currency Pair</label>
              <input type="text" id="pair" name="pair" placeholder="e.g., EUR/USD" required>
            </div>

            <div class="form-group">
              <label for="type">Type</label>
              <select id="type" name="type" required>
                <option value="DC">DC</option>
                <option value="CFD">CFD</option>
              </select>
            </div>
          </fieldset>

          <fieldset class="form-grid__group">
            <legend class="form-grid__legend">Opening Position</legend>
            <div class="form-group">
              <label for="open_date">Opening Date</label>
              <input type="date" id="open_date" name="open_date" required>
            </div>
            <div class="form-group">
              <label for="open_time">Opening Time</label>
              <input type="time" id="open_time" name="open_time" step="1" required>
            </div>
            <div class="form-group">
              <label for="strike_rate">Strike Rate</label>
              <input type="number" id="strike_rate" name="strike_rate" step="any" placeholder="e.g., 1.07500" required>
            </div>
             <div class="form-group">
              <label for="volume">Volume</label>
              <input type="number" id="volume" name="volume" step="any" placeholder="e.g., 0.50" required>
            </div>
          </fieldset>

          <fieldset class="form-grid__group">
            <legend class="form-grid__legend">Closing Position</legend>
            <div class="form-group">
              <label for="close_date">Closing Date</label>
              <input type="date" id="close_date" name="close_date" required>
            </div>
            <div class="form-group">
              <label for="close_time">Closing Time</label>
              <input type="time" id="close_time" name="close_time" step="1" required>
            </div>
            <div class="form-group">
              <label for="closed_rate">Closed Rate</label>
              <input type="number" id="closed_rate" name="closed_rate" step="any" placeholder="e.g., 1.08500" required>
            </div>
          </fieldset>

          <fieldset class="form-grid__group">
            <legend class="form-grid__legend">Financials</legend>
            <div class="form-group">
              <label for="pips">Pips</label>
              <input type="number" id="pips" name="pips" step="any" placeholder="e.g., 100">
            </div>
            <div class="form-group">
              <label for="swap">Swap</label>
              <input type="number" id="swap" name="swap" step="any" placeholder="e.g., -5.50">
            </div>
            <div class="form-group">
              <label for="trading_commission">Trading Commission</label>
              <input type="number" id="trading_commission" name="trading_commission" step="any" placeholder="e.g., 7.00">
            </div>
            <div class="form-group">
              <label for="profit">Profit (€)</label>
              <input type="number" id="profit" name="profit" step="any" placeholder="e.g., 500.00" required>
            </div>
          </fieldset>

          <fieldset class="form-grid__group">
            <legend class="form-grid__legend">Status</legend>
            <div class="form-group">
              <label for="status">Position Status</label>
              <select id="status" name="status" required>
                <option value="profit">Profit</option>
                <option value="loss">Loss</option>
              </select>
            </div>
          </fieldset>

          <div class="form-actions">
            <button type="submit" class="cpn-btn">Save Position</button>
          </div>
        </form>
      </section>
    </div>
  </div>
</main>

<style>
  .clients-dashboard__body {
    color: #cbd5e1; /* Default light text color */
  }
  .form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 1.5rem;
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
  .form-group select {
    padding: 0.8rem;
    border: 1px solid #475569;
    border-radius: 4px;
    font-size: 1rem;
    background-color: #0F172A;
    color: #f8fafc;
  }
  input[type="date"]::-webkit-calendar-picker-indicator {
    filter: invert(1);
  }
  .form-actions {
    margin-top: 1rem;
    grid-column: 1 / -1; /* Make button span all columns */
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
    grid-column: 1 / -1;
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
