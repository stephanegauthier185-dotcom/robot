<main class="clients-dashboard myaccount">
  <div class="clients-dashboard__inner">
    
    <?php require_once('app/Views/dashboard/admins/sidebar.php'); ?>
    
    <div class="clients-dashboard__body">
      <h1 class="h1">All Trading History</h1>
      <section class="cpn-container pd">
        <div class="cpn-table-container">
          <table class="cpn-table">
            <thead>
              <tr>
                <th>Client</th>
                <th>Pair</th>
                <th>Type</th>
                <th>Close Time</th>
                <th>Volume</th>
                <th>Profit</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($trading_history)): ?>
                <tr>
                  <td colspan="7" style="text-align: center;">No trading history found.</td>
                </tr>
              <?php else: ?>
                <?php foreach ($trading_history as $trade): ?>
                  <tr>
                    <td><?= htmlspecialchars($trade['first_name'] . ' ' . $trade['last_name']) ?></td>
                    <td><?= htmlspecialchars($trade['currency_pair']) ?></td>
                    <td><?= htmlspecialchars($trade['trade_type']) ?></td>
                    <td><?= htmlspecialchars(date('Y-m-d H:i', strtotime($trade['close_datetime']))) ?></td>
                    <td><?= htmlspecialchars($trade['volume']) ?></td>
                    <td style="color: <?= $trade['status'] == 'profit' ? '#16a34a' : '#dc3545'; ?>;">
                      <?= htmlspecialchars(number_format($trade['profit'], 2)) ?> €
                    </td>
                    <td>
                      <span class="status-badge status-<?= htmlspecialchars($trade['status']) ?>">
                        <?= ucfirst(htmlspecialchars($trade['status'])) ?>
                      </span>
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

<style>
  .clients-dashboard__body { color: #cbd5e1; }
  .cpn-table-container { overflow-x: auto; }
  .cpn-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
  .cpn-table th, .cpn-table td { padding: 12px 15px; border-bottom: 1px solid #334155; text-align: left; white-space: nowrap; }
  .cpn-table th { background-color: #1E293B; color: #f8fafc; }
  .status-badge { padding: 5px 10px; border-radius: 15px; color: white; font-size: 0.9em; }
  .status-profit { background-color: #16a34a; }
  .status-loss { background-color: #dc3545; }
</style>
