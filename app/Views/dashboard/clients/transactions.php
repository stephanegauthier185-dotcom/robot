<main class="clients-dashboard myaccount">
  <div class="clients-dashboard__inner">
    
    <?php require_once('app/Views/dashboard/clients/sidebar.php'); ?>
    
    <div class="clients-dashboard__body">
      <h1 class="h1">My Transactions</h1>
      <section class="cpn-container pd">
        <div class="cpn-table-container">
          <table class="cpn-table">
            <thead>
              <tr>
                <th>Code</th>
                <th>Type</th>
                <th>Amount</th>
                <th>Initial Balance</th>
                <th>Final Balance</th>
                <th>Description</th>
                <th>Status</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($transactions)): ?>
                <tr>
                  <td colspan="8" style="text-align: center;">No transactions found.</td>
                </tr>
              <?php else: ?>
                <?php foreach ($transactions as $transaction): ?>
                  <?php
                    $actionType = '';
                    $amountColor = '';
                    switch ($transaction['action']) {
                      case 'B':
                        $actionType = 'Bonus';
                        $amountColor = 'green';
                        break;
                      case 'D':
                        $actionType = 'Deposit';
                        $amountColor = 'green';
                        break;
                      case 'W':
                        $actionType = 'Withdrawal';
                        $amountColor = 'red';
                        break;
                      default:
                        $actionType = $transaction['action'];
                        $amountColor = 'white';
                        break;
                    }
                    $statusText = '';
                    $statusClass = '';
                    switch ($transaction['status']) {
                        case 1:
                            $statusText = 'Pending';
                            $statusClass = 'status-pending';
                            break;
                        case 2:
                            $statusText = 'Completed';
                            $statusClass = 'status-completed';
                            break;
                        case 3:
                            $statusText = 'Rejected';
                            $statusClass = 'status-rejected';
                            break;
                        default:
                            $statusText = 'Unknown';
                            $statusClass = 'status-unknown';
                            break;
                    }
                  ?>
                  <tr>
                    <td><?= htmlspecialchars($transaction['code']) ?></td>
                    <td><?= htmlspecialchars($actionType) ?></td>
                    <td style="color: <?= $amountColor ?>;"><?= htmlspecialchars(number_format($transaction['amount'], 2)) ?> €</td>
                    <td><?= htmlspecialchars(number_format($transaction['int_balance'], 2)) ?> €</td>
                    <td><?= htmlspecialchars(number_format($transaction['final_balance'], 2)) ?> €</td>
                    <td><?= htmlspecialchars($transaction['description']) ?></td>
                    <td><span class="status-badge <?= $statusClass ?>"><?= htmlspecialchars($statusText) ?></span></td>
                    <td><?= htmlspecialchars(date('Y-m-d H:i', strtotime($transaction['created_at']))) ?></td>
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
  .status-completed { background-color: #16a34a; }
  .status-pending { background-color: #f97316; }
  .status-rejected { background-color: #ef4444; }
  .status-unknown { background-color: #6b7280; }
</style>
