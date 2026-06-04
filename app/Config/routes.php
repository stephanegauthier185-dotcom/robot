<?php

  $routes = [
    '/' => ['controller' => 'PublicController', 'section' =>'public', 'method' => 'home', 'auth' => false],
    '/login' => ['controller' => 'AuthController', 'section' =>'', 'method' => 'login', 'auth' => false],
    '/register' => ['controller' => 'AuthController', 'section' =>'', 'method' => 'register', 'auth' => false],
    '/admin/login' => ['controller' => 'AuthController', 'section' => '', 'method' => 'adminLogin', 'auth' => false],
    '/logout' => ['controller' => 'AuthController', 'section' => '', 'method' => 'logout', 'auth' => false],

    '/clients/home' => ['controller' => 'ClientsController', 'section' =>'clients', 'method' => 'home', 'auth' => true],
    '/clients/myaccount' => ['controller' => 'ClientsController', 'section' =>'clients', 'method' => 'myaccount', 'auth' => true],
    '/clients/myaccount/documents' => ['controller' => 'ClientsController', 'section' =>'clients', 'method' => 'documents', 'auth' => true],
    '/clients/myaccount/transactions' => ['controller' => 'ClientsController', 'section' =>'clients', 'method' => 'transactions', 'auth' => true],
    '/clients/myaccount/trading-history' => ['controller' => 'ClientsController', 'section' =>'clients', 'method' => 'tradinghistory', 'auth' => true],
    '/clients/myaccount/credits' => ['controller' => 'ClientsController', 'section' =>'clients', 'method' => 'credits', 'auth' => true],
    '/clients/withdrawal' => ['controller' => 'ClientsController', 'section' =>'clients', 'method' => 'withdrawal', 'auth' => true],
    '/clients/stop_impersonating' => ['controller' => 'ClientsController', 'section' => 'clients', 'method' => 'stopImpersonating', 'auth' => true],
    '/clients/myaccount/close-position' => ['controller' => 'ClientsController', 'section' => 'clients', 'method' => 'closePosition', 'auth' => true],


    '/admins/clients' => ['controller' => 'AdminsController', 'section' =>'admins', 'method' => 'clients', 'auth' => true, 'admin' => true],
    '/admins/clients/details' => ['controller' => 'AdminsController', 'section' =>'admins', 'method' => 'clientsDetails', 'auth' => true, 'admin' => true],
    '/admins/clients/documents' => ['controller' => 'AdminsController', 'section' =>'admins', 'method' => 'documents', 'auth' => true, 'admin' => true],
    '/admins/clients/transactions' => ['controller' => 'AdminsController', 'section' =>'admins', 'method' => 'transactions', 'auth' => true, 'admin' => true],
    '/admins/clients/trading-history' => ['controller' => 'AdminsController', 'section' =>'admins', 'method' => 'tradinghistory', 'auth' => true, 'admin' => true],
    '/admins/clients/add-position' => ['controller' => 'AdminsController', 'section' =>'admins', 'method' => 'addPosition', 'auth' => true, 'admin' => true],
    '/admins/clients/open-position' => ['controller' => 'AdminsController', 'section' =>'admins', 'method' => 'openPosition', 'auth' => true, 'admin' => true],
    '/admins/clients/add-bonus' => ['controller' => 'AdminsController', 'section' =>'admins', 'method' => 'addBonus', 'auth' => true, 'admin' => true],
    '/admins/myaccount' => ['controller' => 'AdminsController', 'section' =>'admins', 'method' => 'myaccount', 'auth' => true, 'admin' => true],
    '/admins/clients/credits' => ['controller' => 'AdminsController', 'section' =>'admins', 'method' => 'credits', 'auth' => true, 'admin' => true],
    '/admins/validated-transactions' => ['controller' => 'AdminsController', 'section' =>'admins', 'method' => 'validatedTransactions', 'auth' => true, 'admin' => true],
    '/admins/pending-transactions' => ['controller' => 'AdminsController', 'section' =>'admins', 'method' => 'pendingTransactions', 'auth' => true, 'admin' => true],
    '/admins/withdrawals' => ['controller' => 'AdminsController', 'section' =>'admins', 'method' => 'withdrawals', 'auth' => true, 'admin' => true],
    '/admins/withdrawals/update' => ['controller' => 'AdminsController', 'section' =>'admins', 'method' => 'updateWithdrawalStatus', 'auth' => true, 'admin' => true],
    '/admins/impersonate' => ['controller' => 'AdminsController', 'section' => 'admins', 'method' => 'impersonate', 'auth' => true, 'admin' => true],
    '/admins/clients/change-password' => ['controller' => 'AdminsController', 'section' => 'admins', 'method' => 'changeClientPassword', 'auth' => true, 'admin' => true],
    '/admins/clients/edit-wallet' => ['controller' => 'AdminsController', 'section' => 'admins', 'method' => 'editWallet', 'auth' => true, 'admin' => true],
    '/admins/clients/update-wallet' => ['controller' => 'AdminsController', 'section' => 'admins', 'method' => 'updateWallet', 'auth' => true, 'admin' => true],
    '/admins/clients/update-profile' => ['controller' => 'AdminsController', 'section' => 'admins', 'method' => 'updateClientProfile', 'auth' => true, 'admin' => true],
    '/admins/clients/add-transaction' => ['controller' => 'AdminsController', 'section' => 'admins', 'method' => 'addTransaction', 'auth' => true, 'admin' => true],
  ];


  


?>