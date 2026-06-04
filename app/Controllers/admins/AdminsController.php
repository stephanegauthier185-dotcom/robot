<?php
require_once 'app/Config/Loader.php';
require_once 'app/Models/model.php';


class AdminsController
{
  private $model = null;

  function __construct()
  {
    $this->model = new MODEL();
  }

  public function addPosition()
  {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      // Handle the form submission
      $positionData = [
        'client_id' => $_POST['client_id'],
        'currency_pair' => $_POST['pair'],
        'trade_type' => $_POST['type'],
        'volume' => $_POST['volume'],
        'strike_rate' => $_POST['strike_rate'],
        'closed_rate' => $_POST['closed_rate'],
        'open_datetime' => $_POST['open_date'] . ' ' . $_POST['open_time'],
        'close_datetime' => $_POST['close_date'] . ' ' . $_POST['close_time'],
        'pips' => $_POST['pips'],
        'swap' => $_POST['swap'],
        'commission' => $_POST['trading_commission'],
        'profit' => $_POST['profit'],
        'status' => $_POST['status']
      ];

      // Assumes the table is named 'trading_positions'
      $result = $this->model->create('trading_positions', $positionData);

      if ($result['success']) {
        // Now, update the client's wallet
        $client_id = $_POST['client_id'];
        $profit = $_POST['profit'];

        $client = $this->model->find('clients', ['id' => $client_id]);

        if ($client) {
          $newWallet = $client['wallet'] + $profit;
          $this->model->update('clients', ['wallet' => $newWallet], ['id' => $client_id]);
        }

        header('Location: /admins/clients/add-position?status=success');
      } else {
        header('Location: /admins/clients/add-position?status=error&message=' . urlencode($result['message']));
      }
      exit;
    } else {
      // Display the form (GET request)
      $clients_result = $this->model->read('clients');

      $data = [
        "title" => "Add New Position",
        "PAGE_PATH" => "app/Views/dashboard/admins/add_position.php",
        "clients" => $clients_result['success'] ? $clients_result['data'] : []
      ];

      includeView('app/Views/layouts/admins/Layout.php', $data);
    }
  }

  public function openPosition()
  {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      // Handle the form submission for opening a position
      $positionData = [
        'client_id' => $_POST['client_id'],
        'currency_pair' => $_POST['pair'],
        'trade_type' => $_POST['type'],
        'volume' => $_POST['volume'],
        'strike_rate' => $_POST['strike_rate'],
        'open_datetime' => $_POST['open_date'] . ' ' . $_POST['open_time']
      ];

      $result = $this->model->create('trading_positions', $positionData);

      if ($result['success']) {
        header('Location: /admins/clients/open-position?status=success');
      } else {
        header('Location: /admins/clients/open-position?status=error&message=' . urlencode($result['message']));
      }
      exit;
    } else {
      // Display the form (GET request)
      $clients_result = $this->model->read('clients');

      $data = [
        "title" => "Open New Position",
        "PAGE_PATH" => "app/Views/dashboard/admins/open_position.php",
        "clients" => $clients_result['success'] ? $clients_result['data'] : []
      ];

      includeView('app/Views/layouts/admins/Layout.php', $data);
    }
  }

  public function addBonus()
  {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $client_id = $_POST['client_id'];
      $amount = $_POST['amount'];
      $description = $_POST['description'];

      if (empty($client_id) || empty($amount) || !is_numeric($amount) || $amount <= 0) {
        header('Location: /admins/clients/add-bonus?status=error&message=Invalid data provided.');
        exit;
      }

      $client = $this->model->find('clients', ['id' => $client_id]);

      if ($client) {
        // Update client's wallet
        $newWallet = $client['wallet'] + $amount;
        $this->model->update('clients', ['wallet' => $newWallet], ['id' => $client_id]);

        // Log the transaction
        $transactionData = [
          'client_id' => $client_id,
          'code' => 'BONUS-' . time() . '-' . $client_id,
          'account' => 'wallet', // Assuming bonus goes to main wallet
          'int_balance' => $client['wallet'],
          'action' => 'B', // B for Bonus
          'amount' => $amount,
          'final_balance' => $newWallet,
          'description' => 'Bonus: ' . $description,
          'status' => 2, // 2 for completed/approved
        ];
        $this->model->create('transactions', $transactionData);

        header('Location: /admins/clients/add-bonus?status=success');
      } else {
        header('Location: /admins/clients/add-bonus?status=error&message=Client not found.');
      }
      exit;
    } else {
      // Display the form (GET request)
      $clients_result = $this->model->read('clients');
      $data = [
        "title" => "Add Bonus",
        "PAGE_PATH" => "app/Views/dashboard/admins/add_bonus.php",
        "clients" => $clients_result['success'] ? $clients_result['data'] : []
      ];
      includeView('app/Views/layouts/admins/Layout.php', $data);
    }
  }

  public function clients()
  {
    $clients_result = $this->model->read('clients');

    $data = [
      "title" => "Clients",
      "PAGE_PATH" => "app/Views/dashboard/admins/clients.php",
      "clients" => $clients_result['success'] ? $clients_result['data'] : []
    ];

    includeView('app/Views/layouts/admins/Layout.php', $data);
  }
  public function clientsDetails()
  {
    // Récupération sécurisée de l'ID depuis l'URL
    $clientId = isset($_GET['id']) ?(int) $_GET['id'] : null;
    if (!$clientId) {
      // Si pas d'ID → redirection ou message d’erreur simple
      die("Client introuvable ou ID manquant.");
    }
    // Exemple : récupération des infos du client depuis la base
    // (remplace par ton modèle ou ta méthode réelle)
    $client = $this->model->find('clients', ['id' => $clientId]);

    if (!$client) {
      die("Client non trouvé.");
    }

    $data = [
      "title" => "Détails du client #$clientId",
      "PAGE_PATH" => "app/Views/dashboard/admins/clientsDetails.php",
      "client" => $client
    ];
    includeView('app/Views/layouts/admins/Layout.php', $data);
  }


  public function myaccount()
  {
    $data = [
      "title" => "My Account",
      "PAGE_PATH" => "app/Views/dashboard/admins/myaccount.php"
    ];

    includeView('app/Views/layouts/admins/Layout.php', $data);
  }

  public function documents()
  {
    $data = [
      "title" => "My Documents",
      "PAGE_PATH" => "app/Views/dashboard/admins/documents.php"
    ];

    includeView('app/Views/layouts/admins/Layout.php', $data);
  }


  public function transactions()
  {
    $data = [
      "title" => "My Transactions",
      "PAGE_PATH" => "app/Views/dashboard/admins/transactions.php"
    ];

    includeView('app/Views/layouts/admins/Layout.php', $data);
  }


  public function tradinghistory()
  {
    $trades_result = $this->model->getAllTradesWithClient();

    $data = [
      "title" => "All Trading History",
      "PAGE_PATH" => "app/Views/dashboard/admins/trading_history.php",
      "trading_history" => $trades_result['success'] ? $trades_result['data'] : []
    ];

    includeView('app/Views/layouts/admins/Layout.php', $data);
  }

  public function credits()
  {
    $data = [
      "title" => "My Credits",
      "PAGE_PATH" => "app/Views/dashboard/admins/credits.php"
    ];

    includeView('app/Views/layouts/admins/Layout.php', $data);
  }
  public function validatedTransactions()
  {
    $data = [
      "title" => "Validated Transactions",
      "PAGE_PATH" => "app/Views/dashboard/admins/validatedTransactions.php"
    ];

    includeView('app/Views/layouts/admins/Layout.php', $data);
  }

  public function pendingTransactions()
  {
    $data = [
      "title" => "Pending Transactions",
      "PAGE_PATH" => "app/Views/dashboard/admins/pendingTransactions.php"
    ];

    includeView('app/Views/layouts/admins/Layout.php', $data);
  }

  public function withdrawals()
  {
    // This new model method will do a JOIN
    $withdrawals_result = $this->model->getAllWithdrawalsWithClient();

    $data = [
      "title" => "Withdrawal Requests",
      "PAGE_PATH" => "app/Views/dashboard/admins/withdrawals.php",
      "withdrawals" => $withdrawals_result['success'] ? $withdrawals_result['data'] : []
    ];

    includeView('app/Views/layouts/admins/Layout.php', $data);
  }

  public function updateWithdrawalStatus()
  {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $withdrawal_id = $_POST['withdrawal_id'];
      $new_status = $_POST['status']; // expecting 1 for approved, 2 for rejected

      $withdrawal = $this->model->find('withdrawals', ['id' => $withdrawal_id]);

      if (!$withdrawal || $withdrawal['status'] != 0) { // Ensure we're updating a pending request
        header('Location: /admins/withdrawals?status=error&message=Request not found or already processed');
        exit;
      }

      // 1. Update withdrawal status
      $this->model->update('withdrawals', ['status' => $new_status], ['id' => $withdrawal_id]);

      // Find the associated transaction to update it as well
      $transaction_result = $this->model->read('transactions', ['client_id' => $withdrawal['client_id'], 'action' => 'W', 'status' => 0], 'created_at DESC');
      $transaction = ($transaction_result['success'] && !empty($transaction_result['data'])) ? $transaction_result['data'][0] : null;

      // 2. If approved, update client's wallet and transaction
      if ($new_status == 1) { // 1 = approved
        $client = $this->model->find('clients', ['id' => $withdrawal['client_id']]);
        if ($client) {
          $newWallet = $client['wallet'] - $withdrawal['amount'];
          $this->model->update('clients', ['wallet' => $newWallet], ['id' => $client['id']]);

          if ($transaction) {
            $this->model->update('transactions', ['status' => 2, 'final_balance' => $newWallet], ['id' => $transaction['id']]); // 2 = completed
          }
        }
      } elseif ($new_status == 2) { // 2 = rejected
        if ($transaction) {
          $this->model->update('transactions', ['status' => 3], ['id' => $transaction['id']]); // 3 = rejected
        }
      }

      header('Location: /admins/withdrawals?status=update_success');
      exit;
    }
    header('Location: /admins/withdrawals');
    exit;
  }

  public function impersonate()
  {
    // We assume an admin is logged in if they can reach this method.
    // The check relies on the session structure for an admin.
    if (!isset($_SESSION['connectedUser']['email'])) { // A simple check for a logged-in user
      die('Unauthorized: Admin session not found.');
    }

    $client_id = $_GET['id'] ?? null;
    if (!$client_id) {
      die('Client ID is missing.');
    }

    $client = $this->model->find('clients', ['id' => $client_id]);
    if (!$client) {
      die('Client not found.');
    }

    // Save admin ID before switching
    $_SESSION['admin_impersonator_id'] = $_SESSION['connectedUser']['id'];

    // Destroy the parts of the admin session that might conflict
    unset($_SESSION['connectedUser']);

    // Switch to client session
    $_SESSION['connectedUser'] = $client;

    header('Location: /clients/home');
    exit;
  }

  public function changeClientPassword()
  {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $client_id = $_POST['client_id'] ?? null;
      $new_password = $_POST['new_password'] ?? null;

      if (empty($client_id) || empty($new_password) || strlen($new_password) < 8) {
        header('Location: /admins/clients?status=pwd_error&message=' . urlencode('Invalid data or password too short (min 8 chars).'));
        exit;
      }

      $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

      $result = $this->model->update('clients', ['password' => $hashed_password], ['id' => $client_id]);

      if ($result['success']) {
        header('Location: /admins/clients?status=pwd_success');
      } else {
        header('Location: /admins/clients?status=pwd_error&message=' . urlencode($result['message']));
      }
      exit;
    }

    // Redirect GET requests
    header('Location: /admins/clients');
    exit;
  }

  public function editWallet()
  {
    $client_id = $_GET['id'] ?? null;
    if (!$client_id) {
      die('Client ID manquant.');
    }

    $client = $this->model->find('clients', ['id' => $client_id]);
    if (!$client) {
      die('Client non trouvé.');
    }

    $data = [
      "title" => "Modifier le solde du client",
      "PAGE_PATH" => "app/Views/dashboard/admins/clients/edit_wallet.php",
      "client" => $client
    ];

    includeView('app/Views/layouts/admins/Layout.php', $data);
  }

  public function updateWallet()
  {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $client_id = $_POST['client_id'] ?? null;
      $new_wallet = $_POST['wallet'] ?? null;

      if ($client_id === null || $new_wallet === null || !is_numeric($new_wallet)) {
        header('Location: /admins/clients?status=wallet_error&message=' . urlencode('Données invalides.'));
        exit;
      }

      $result = $this->model->update('clients', ['wallet' => $new_wallet], ['id' => $client_id]);

      if ($result['success']) {
        header('Location: /admins/clients?status=wallet_success');
      } else {
        header('Location: /admins/clients/edit-wallet?id=' . $client_id . '&status=wallet_error&message=' . urlencode($result['message']));
      }
      exit;
    }

    header('Location: /admins/clients');
    exit;
  }

  public function addTransaction()
  {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $client_id = $_POST['client_id'];
      $amount = $_POST['amount'];
      $description = $_POST['description'];
      $action = $_POST['action']; // 'D' for Deposit, 'W' for Withdrawal
      $created_at = !empty($_POST['created_at']) ? date('Y-m-d H:i:s', strtotime($_POST['created_at'])) : date('Y-m-d H:i:s');

      if (empty($client_id) || empty($amount) || !is_numeric($amount) || $amount <= 0 || !in_array($action, ['D', 'W'])) {
        header('Location: /admins/clients/add-transaction?status=error&message=Invalid data provided.');
        exit;
      }

      $client = $this->model->find('clients', ['id' => $client_id]);

      if ($client) {
        $initial_balance = $client['wallet'];
        if ($action == 'D') {
          $final_balance = $initial_balance + $amount;
        } else { // Withdrawal
          $final_balance = $initial_balance - $amount;
        }

        // Update client's wallet
        // $this->model->update('clients', ['wallet' => $final_balance], ['id' => $client_id]);

        // Log the transaction
        $transactionData = [
          'client_id' => $client_id,
          'code' => 'MANUAL-' . time() . '-' . $client_id,
          'account' => 'wallet',
          'int_balance' => $initial_balance,
          'action' => $action,
          'amount' => $amount,
          'final_balance' => $final_balance,
          'description' => 'Manual Transaction: ' . $description,
          'status' => 2, // 2 for completed/approved
          'created_at' => $created_at,
        ];
        $this->model->create('transactions', $transactionData);

        header('Location: /admins/clients/add-transaction?status=success');
      } else {
        header('Location: /admins/clients/add-transaction?status=error&message=Client not found.');
      }
      exit;
    } else {
      // Display the form (GET request)
      $clients_result = $this->model->read('clients');
      $data = [
        "title" => "Add Manual Transaction",
        "PAGE_PATH" => "app/Views/dashboard/admins/add_transaction.php",
        "clients" => $clients_result['success'] ? $clients_result['data'] : []
      ];
      includeView('app/Views/layouts/admins/Layout.php', $data);
    }
  }

  public function updateClientProfile()
  {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $client_id = $_POST['client_id'] ?? null;

      if (!$client_id) {
        header('Location: /admins/clients?status=error&message=' . urlencode('ID client manquant.'));
        exit;
      }

      $updateData = [
        'first_name' => $_POST['first_name'] ?? null,
        'last_name' => $_POST['last_name'] ?? null,
        'email' => $_POST['email'] ?? null,
        'phone' => $_POST['phone'] ?? null,
        'country' => $_POST['country'] ?? null,
        'city' => $_POST['city'] ?? null,
        'street' => $_POST['street'] ?? null,
        'code' => $_POST['code'] ?? null,
      ];

      // Filter out any null values so we only update fields that were submitted
      $updateData = array_filter($updateData, function ($value) {
        return $value !== null;
      });

      if (empty($updateData)) {
        header('Location: /admins/clients/details?id=' . $client_id . '&status=nothing');
        exit;
      }

      $result = $this->model->update('clients', $updateData, ['id' => $client_id]);

      if ($result['success']) {
        header('Location: /admins/clients/details?id=' . $client_id . '&status=profile_success');
      } else {
        header('Location: /admins/clients/details?id=' . $client_id . '&status=profile_error&message=' . urlencode($result['message']));
      }
      exit;
    }

    header('Location: /admins/clients');
    exit;
  }
}
