<?php
require_once 'app/Config/Loader.php';
require_once 'app/Models/model.php';

class ClientsController
{
  private $model = null;
  private $current_client = null;

  function __construct()
  {
    $this->model = new MODEL();
    session_start();
    $client_id = $_SESSION['connectedUser']['id'] ?? null;
    if (!$client_id) {
      die('Authentication Error: Client not found in session.');
    }
    $this->current_client = $this->model->find('clients', ['id' => $client_id]);
    if (!$this->current_client) {
      die('Authentication Error: Client not found in database.');
    }
  }

  private function build_data($title, $page_path)
  {
    $data = [
      "title" => $title,
      "PAGE_PATH" => $page_path,
      "client" => $this->current_client
    ];
    return $data;
  }

  public function home()
  {
    $open_positions_result = $this->model->getOpenPositionsForClient($this->current_client['id']);
    $closed_positions_result = $this->model->getClosedPositionsForClient($this->current_client['id']);

    $data = $this->build_data("Home", "app/Views/dashboard/clients/home.php");
    $data['open_positions'] = $open_positions_result['success'] ? $open_positions_result['data'] : [];
    $data['closed_positions'] = $closed_positions_result['success'] ? $closed_positions_result['data'] : [];

    // Calculate totals
    $totalProfit = 0;
    $totalVolume = 0;
    if ($closed_positions_result['success']) {
      foreach ($closed_positions_result['data'] as $trade) {
        if ($trade['status'] == 'loss') {
          continue; // Skip loss trades
        }
        $totalProfit += $trade['profit'];
        $totalVolume += $trade['volume'];
      }
    }

    $data['totalProfit'] = $totalProfit;
    $data['totalVolume'] = $totalVolume;

    includeView('app/Views/layouts/clients/Layout.php', $data);
  }

  public function myaccount()
  {
    $data = $this->build_data("My Account", "app/Views/dashboard/clients/myaccount.php");

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_address'])) {
      $addressData = [
        'country' => $_POST['country'],
        'city' => $_POST['city'],
        'street' => $_POST['street']
      ];

      $result = $this->model->update('clients', $addressData, ['id' => $this->current_client['id']]);

      if ($result['success']) {
        header('Location: /clients/myaccount?status=addr_success');
      } else {
        header('Location: /clients/myaccount?status=addr_error');
      }
      exit;
    }

    includeView('app/Views/layouts/clients/Layout.php', $data);
  }

  public function documents()
  {
    $data = $this->build_data("My Documents", "app/Views/dashboard/clients/documents.php");
    includeView('app/Views/layouts/clients/Layout.php', $data);
  }

  public function transactions()
  {
    $transactions_result = $this->model->read('transactions', ['client_id' => $this->current_client['id']], 'created_at DESC');
    $data = $this->build_data("My Transactions", "app/Views/dashboard/clients/transactions.php");
    $data['transactions'] = $transactions_result['success'] ? $transactions_result['data'] : [];
    includeView('app/Views/layouts/clients/Layout.php', $data);
  }

  public function tradinghistory()
  {
    $history_result = $this->model->read('trading_positions', ['client_id' => $this->current_client['id']]);
    $data = $this->build_data("My trading history", "app/Views/dashboard/clients/trading_history.php");
    $data['trading_history'] = $history_result['success'] ? $history_result['data'] : [];
    includeView('app/Views/layouts/clients/Layout.php', $data);
  }

  public function credits()
  {
    $data = $this->build_data("My Credits", "app/Views/dashboard/clients/credits.php");
    includeView('app/Views/layouts/clients/Layout.php', $data);
  }

  public function withdrawal()
  {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $amount = $_POST['amount'] ?? 0;
      $address = $_POST['address'] ?? '';

      // Basic validation
      if (!is_numeric($amount) || $amount <= 0 || empty($address)) {
        header('Location: ' . $_SERVER['HTTP_REFERER'] . '?status=withdrawal_error&message=Invalid data');
        exit;
      }

      // Check if client has enough balance
      if ($this->current_client['wallet'] < $amount) {
        header('Location: ' . $_SERVER['HTTP_REFERER'] . '?status=withdrawal_error&message=Insufficient balance');
        exit;
      }

      $withdrawalData = [
        'client_id' => $this->current_client['id'],
        'amount' => $amount,
        'currency' => 'ETH', // As requested
        'withdrawal_address' => $address,
        'status' => 0 // 0: pending
      ];

      $result = $this->model->create('withdrawals', $withdrawalData);

      if ($result['success']) {
        // Create a transaction log for traceability
        $transactionData = [
          'client_id' => $this->current_client['id'],
          'code' => 'WTH-' . time() . '-' . $this->current_client['id'],
          'account' => 'wallet',
          'int_balance' => $this->current_client['wallet'],
          'action' => 'W', // W for Withdrawal
          'amount' => -$amount,
          'final_balance' => $this->current_client['wallet'], // Balance does not change until admin approval
          'description' => 'Withdrawal request to ' . $address,
          'status' => 0, // 0 for pending
        ];
        $this->model->create('transactions', $transactionData);

        header('Location: ' . $_SERVER['HTTP_REFERER'] . '?status=withdrawal_success');
      } else {
        header('Location: ' . $_SERVER['HTTP_REFERER'] . '?status=withdrawal_error&message=' . urlencode($result['message']));
      }
      exit;
    }
    // Redirect GET requests
    header('Location: /clients/home');
    exit;
  }

  public function closePosition()
  {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $position_id = $_POST['position_id'] ?? null;
      $closed_rate = $_POST['closed_rate'] ?? null;

      if (!$position_id || !$closed_rate || !is_numeric($closed_rate)) {
        header('Location: /clients/myaccount/trading-history?status=close_error&message=Invalid data');
        exit;
      }

      $position = $this->model->find('trading_positions', ['id' => $position_id]);

      if (!$position || $position['client_id'] != $this->current_client['id'] || $position['close_datetime'] !== null) {
        header('Location: /clients/myaccount/trading-history?status=close_error&message=Position not found or already closed');
        exit;
      }

      // Calculate profit
      $profit = ($closed_rate - $position['strike_rate']) * $position['volume'];
      if ($position['trade_type'] === 'sell') {
        $profit = -$profit;
      }

      $status = $profit >= 0 ? 'profit' : 'loss';

      $updateData = [
        'closed_rate' => $closed_rate,
        'close_datetime' => date('Y-m-d H:i:s'),
        'profit' => $profit,
        'status' => $status
      ];

      $result = $this->model->update('trading_positions', $updateData, ['id' => $position_id]);

      if ($result['success']) {
        // Update client's wallet
        $newWallet = $this->current_client['wallet'] + $profit;
        $this->model->update('clients', ['wallet' => $newWallet], ['id' => $this->current_client['id']]);

        header('Location: /clients/myaccount/trading-history?status=close_success');
      } else {
        header('Location: /clients/myaccount/trading-history?status=close_error&message=' . urlencode($result['message']));
      }
      exit;
    }
    header('Location: /clients/myaccount/trading-history');
    exit;
  }

  public function stopImpersonating()
  {
    if (isset($_SESSION['admin_impersonator_id'])) {
      $admin_id = $_SESSION['admin_impersonator_id'];

      // Find admin user from 'user' table
      $admin_user = $this->model->find('user', ['id' => $admin_id]);

      if ($admin_user) {
        // Clear current session
        session_destroy();
        session_start();

        // Restore admin session
        $_SESSION['connectedUser'] = $admin_user;
        $_SESSION['connectedUser']['is_admin'] = true; // Set admin flag
        unset($_SESSION['admin_impersonator_id']);

        header('Location: /admins/clients');
        exit;
      }
    }

    // If not impersonating, just go to home
    header('Location: /clients/home');
    exit;
  }
}
