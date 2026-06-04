<?php 
  use App\Helpers\Helper;
  $uriSegments = Helper::getUriSegments();
  $isPersonnalInformationActive = ($uriSegments[1]=='clients' && $uriSegments[2]=='myaccount' && !isset($uriSegments[3])) ? true : false;
  $isDocumentsActive = ($uriSegments[1]=='clients' && $uriSegments[2]=='myaccount' && $uriSegments[3]=='documents') ? true : false;
  $isTransactionsActive = ($uriSegments[1]=='clients' && $uriSegments[2]=='myaccount' && $uriSegments[3]=='transactions') ? true : false;
  $isCreditsActive = ($uriSegments[1]=='clients' && $uriSegments[2]=='myaccount' && $uriSegments[3]=='credits') ? true : false;
  $isTradingHistoryActive = ($uriSegments[1]=='clients' && $uriSegments[2]=='myaccount' && $uriSegments[3]=='trading-history') ? true : false;
?>

<aside class="clients-dashboard__sidebar">
  <a href="<?=BASE_URL.'clients/home'?>" class="clients-dashboard__sidebar--goback-link">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M15 6C15 6 9.00001 10.4189 9 12C8.99999 13.5812 15 18 15 18" stroke="#3b82f6" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>

    <span>BACK TO DASHBOARD</span>
  </a>
  <ul class="clients-dashboard__menu">
    <li class="clients-dashboard__menu-item">
      <a href="<?=BASE_URL.'clients/myaccount'?>" class="clients-dashboard__menu-link <?=($isPersonnalInformationActive) ? 'active' : ''?>">
        <span>Personal Information</span>
      </a>
    </li>
    <li class="clients-dashboard__menu-item">
      <a href="<?=BASE_URL.'clients/myaccount/documents'?>" class="clients-dashboard__menu-link <?=($isDocumentsActive) ? 'active' : ''?>">
        <span>Documents</span>
      </a>
    </li>
    <li class="clients-dashboard__menu-item">
      <a href="<?=BASE_URL.'clients/myaccount/transactions'?>" class="clients-dashboard__menu-link <?=($isTransactionsActive) ? 'active' : ''?>">
        <span>Transaction</span>
      </a>
    </li>
    <li class="clients-dashboard__menu-item">
      <a href="<?=BASE_URL.'clients/myaccount/credits'?>" class="clients-dashboard__menu-link <?=($isCreditsActive) ? 'active' : ''?>">
        <span>Credits</span>
      </a>
    </li>
    <li class="clients-dashboard__menu-item cpn-hide">
      <a href="<?=BASE_URL.'clients/myaccount/trading-history'?>" class="clients-dashboard__menu-link <?=($isTradingHistoryActive) ? 'active' : ''?>">
        <span>Trading history</span>
      </a>
    </li>
  </ul>
</aside>

<?php
  // $uri = $_SERVER['REQUEST_URI'];
  // $path = parse_url($uri, PHP_URL_PATH);
  // $segments = explode('/', $uri);
  // print_r($segments);

  // $uriSegments = Helper::getUriSegments();
  // print_r($uriSegments);
?>