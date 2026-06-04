<?php 
  use App\Helpers\Helper;
  $uriSegments = Helper::getUriSegments();
  $adminClients = ($uriSegments[1]=='admins' && $uriSegments[2]=='clients' && !isset($uriSegments[3])) ? true : false;
  $isValidatedTransactionsActive = ($uriSegments[1]=='admins' && $uriSegments[2]=='validated-transactions') ? true : false;
  $isPendingTransactionsActive = ($uriSegments[1]=='admins' && $uriSegments[2]=='pending-transactions') ? true : false;
  $isWithdrawalsActive = ($uriSegments[1]=='admins' && $uriSegments[2]=='withdrawals') ? true : false;
  $isAddPositionActive = ($uriSegments[1]=='admins' && $uriSegments[2]=='clients' && isset($uriSegments[3]) && $uriSegments[3]=='add-position') ? true : false;
  $isOpenPositionActive = ($uriSegments[1]=='admins' && $uriSegments[2]=='clients' && isset($uriSegments[3]) && $uriSegments[3]=='open-position') ? true : false;
  $isAddBonusActive = ($uriSegments[1]=='admins' && $uriSegments[2]=='clients' && isset($uriSegments[3]) && $uriSegments[3]=='add-bonus') ? true : false;
  $isAddTransactionActive = ($uriSegments[1]=='admins' && $uriSegments[2]=='clients' && isset($uriSegments[3]) && $uriSegments[3]=='add-transaction') ? true : false;
  $isTradingHistoryActive = ($uriSegments[1]=='admins' && $uriSegments[2]=='clients' && isset($uriSegments[3]) && $uriSegments[3]=='trading-history') ? true : false;
?>

<aside class="admins-dashboard__sidebar">
  <a href="<?=BASE_URL.'admins/clients'?>" class="admins-dashboard__sidebar--goback-link">
  </a>
  <ul class="admins-dashboard__menu">
    <li class="admins-dashboard__menu-item">
      <a href="<?=BASE_URL.'admins/clients'?>" class="admins-dashboard__menu-link <?=($adminClients) ? 'active' : ''?>">
        <span>Clients</span>
      </a>
    </li>
    <li class="admins-dashboard__menu-item">
      <a href="<?=BASE_URL.'admins/clients/open-position'?>" class="admins-dashboard__menu-link <?=($isOpenPositionActive) ? 'active' : ''?>">
        <span>Open Position</span>
      </a>
    </li>
    <li class="admins-dashboard__menu-item">
      <a href="<?=BASE_URL.'admins/clients/add-position'?>" class="admins-dashboard__menu-link <?=($isAddPositionActive) ? 'active' : ''?>">
        <span>Log Closed Trade</span>
      </a>
    </li>
    <li class="admins-dashboard__menu-item">
      <a href="<?=BASE_URL.'admins/clients/add-bonus'?>" class="admins-dashboard__menu-link <?=($isAddBonusActive) ? 'active' : ''?>">
        <span>Add Bonus</span>
      </a>
    </li>
    <li class="admins-dashboard__menu-item">
      <a href="<?=BASE_URL.'admins/clients/add-transaction'?>" class="admins-dashboard__menu-link <?=($isAddTransactionActive) ? 'active' : ''?>">
        <span>Add Transaction</span>
      </a>
    </li>
    <li class="admins-dashboard__menu-item">
      <a href="<?=BASE_URL.'admins/clients/trading-history'?>" class="admins-dashboard__menu-link <?=($isTradingHistoryActive) ? 'active' : ''?>">
        <span>Trading History</span>
      </a>
    </li>
    <li class="admins-dashboard__menu-item">
      <a href="<?=BASE_URL.'admins/validated-transactions'?>" class="admins-dashboard__menu-link <?=($isValidatedTransactionsActive) ? 'active' : ''?>">
        <span>Validated Transactions</span>
      </a>
    </li>
    <li class="admins-dashboard__menu-item">
      <a href="<?=BASE_URL.'admins/pending-transactions'?>" class="admins-dashboard__menu-link <?=($isPendingTransactionsActive) ? 'active' : ''?>">
        <span>Pending Transactions</span>
      </a>
    </li>
    <li class="admins-dashboard__menu-item">
      <a href="<?=BASE_URL.'admins/withdrawals'?>" class="admins-dashboard__menu-link <?=($isWithdrawalsActive) ? 'active' : ''?>">
        <span>Withdrawal Requests</span>
      </a>
    </li>
  </ul>
</aside>