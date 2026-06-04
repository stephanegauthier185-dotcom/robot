<main class="clients-dashboard myaccount">
  <div class="clients-dashboard__inner">
    
    <?php require_once('app/Views/dashboard/clients/sidebar.php'); ?>
    
    <div class="clients-dashboard__body">
      <h1 class="h1">Trading History</h1>
      <section class="cpn-container pd">
        <div class="cpn-table-container">
          <table class="cpn-table">
            <thead>
              <tr>
                <th>Pair</th>
                <th>Type</th>
                <th>Open Time</th>
                <th>Close Time</th>
                <th>Volume</th>
                <th>Open Price</th>
                <th>Close Price</th>
                <th>Profit</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($trading_history)): ?>
                <tr>
                  <td colspan="10" style="text-align: center;">No trading history found.</td>
                </tr>
              <?php else: ?>
                <?php foreach ($trading_history as $trade): ?>
                  <tr>
                    <td><?= htmlspecialchars($trade['currency_pair']) ?></td>
                    <td><?= htmlspecialchars($trade['trade_type']) ?></td>
                    <td><?= htmlspecialchars(date('Y-m-d H:i', strtotime($trade['open_datetime']))) ?></td>
                    <td><?= $trade['close_datetime'] ? htmlspecialchars(date('Y-m-d H:i', strtotime($trade['close_datetime']))) : '' ?></td>
                    <td><?= htmlspecialchars($trade['volume']) ?></td>
                    <td><?= htmlspecialchars(number_format($trade['strike_rate'], 5)) ?></td>
                    <td><?= $trade['closed_rate'] ? htmlspecialchars(number_format($trade['closed_rate'], 5)) : '' ?></td>
                    <td style="color: <?= $trade['status'] == 'profit' ? 'green' : 'red'; ?>;">
                      <?= $trade['profit'] ? htmlspecialchars(number_format($trade['profit'], 2)) . ' €' : '' ?>
                    </td>
                    <td>
                      <?php if ($trade['status']): ?>
                        <span class="status-badge status-<?= htmlspecialchars($trade['status']) ?>">
                          <?= ucfirst(htmlspecialchars($trade['status'])) ?>
                        </span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if ($trade['close_datetime'] === null): ?>
                        <button class="btn-close-position" data-position-id="<?= $trade['id'] ?>">Close</button>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </section>
    </div>
  </div>
</main>

<div id="close-position-modal" class="modal" style="display:none;">
  <div class="modal-content">
    <span class="close">&times;</span>
    <h2>Close Position</h2>
    <form action="/clients/myaccount/close-position" method="POST">
      <input type="hidden" name="position_id" id="modal-position-id">
      <div class="form-group">
        <label for="closed_rate">Close Price</label>
        <input type="number" name="closed_rate" id="closed_rate" step="0.00001" required>
      </div>
      <button type="submit">Submit</button>
    </form>
  </div>
</div>

<style>
  .cpn-table-container {
    overflow-x: auto;
  }
  .cpn-table {
    width: 100%;
    border-collapse: collapse;
  }
  .cpn-table th, .cpn-table td {
    padding: 12px 15px;
    border: 1px solid #ddd;
    text-align: left;
  }
  .cpn-table th {
    background-color: #f4f4f4;
  }
  .status-badge {
    padding: 5px 10px;
    border-radius: 15px;
    color: white;
    font-size: 0.9em;
  }
  .status-profit {
    background-color: #28a745;
  }
  .status-loss {
    background-color: #dc3545;
  }
  .btn-close-position {
    background-color: #dc3545;
    color: white;
    padding: 5px 10px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
  }
  .modal {
    position: fixed; 
    z-index: 1; 
    left: 0;
    top: 0;
    width: 100%; 
    height: 100%; 
    overflow: auto; 
    background-color: rgb(0,0,0); 
    background-color: rgba(0,0,0,0.4); 
  }
  .modal-content {
    background-color: #fefefe;
    margin: 15% auto; 
    padding: 20px;
    border: 1px solid #888;
    width: 80%; 
    max-width: 400px;
  }
  .close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
  }
  .close:hover,
  .close:focus {
    color: black;
    text-decoration: none;
    cursor: pointer;
  }
</style>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('close-position-modal');
    const closeBtn = modal.querySelector('.close');
    const positionIdInput = modal.querySelector('#modal-position-id');

    document.querySelectorAll('.btn-close-position').forEach(button => {
      button.addEventListener('click', function() {
        const positionId = this.getAttribute('data-position-id');
        positionIdInput.value = positionId;
        modal.style.display = 'block';
      });
    });

    closeBtn.onclick = function() {
      modal.style.display = 'none';
    }

    window.onclick = function(event) {
      if (event.target == modal) {
        modal.style.display = 'none';
      }
    }
  });
</script>