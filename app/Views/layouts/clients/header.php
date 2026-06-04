<?php if (isset($_SESSION['admin_impersonator_id'])): ?>
<div style="background-color: #f59e0b; color: white; text-align: center; padding: 10px; font-weight: bold;">
  You are currently logged in as <?= htmlspecialchars($client['first_name'] . ' ' . $client['last_name']) ?>.
  <a href="/clients/stop_impersonating" style="color: #1e3a8a; text-decoration: underline;">Return to your Admin account</a>
</div>
<?php endif; ?>

<header class="header header--clients">
  <div class="container">
    <div class="header__inner">
      <a href="<?=BASE_URL.'clients/home'?>" class="header__logo">
        <img src="/assets/images/header/logo-3.png" alt="logo">
      </a>
      <ul class="balance-list">
        <li class="balance-item">
          <span class="balance-item__title">Balance</span>
          <div class="balance-item__amount">
            <span class="balance-item__value"><?= number_format($client['wallet'] ?? 0, 2, '.', ' ') ?></span>
            <span class="balance-item__currency">EUR</span>
          </div>
        </li>
        <li class="balance-item">
          <span class="balance-item__title">Credit</span>
          <div class="balance-item__amount">
            <span class="balance-item__value"><?= number_format($client['credit'] ?? 0, 2, '.', ' ') ?></span>
            <span class="balance-item__currency">EUR</span>
          </div>
        </li>
        <li class="balance-item">
          <span class="balance-item__title">Magasin</span>
          <div class="balance-item__amount">
            <span class="balance-item__value"><?= number_format($client['magasin'] ?? 0, 2, '.', ' ') ?></span>
            <span class="balance-item__currency">EUR</span>
          </div>
        </li>
      </ul>

      <div class="header__right">
        <button class="withdrawell-btn" data-id="user-withdrawell" data-dropdown="user-withdrawell">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18.9349 13.9453L18.2646 10.2968C17.9751 8.72096 17.8303 7.93303 17.257 7.46651C16.6837 7 15.8602 7 14.2132 7H9.78685C8.1398 7 7.31628 7 6.74298 7.46651C6.16968 7.93303 6.02492 8.72096 5.73538 10.2968L5.06506 13.9453C4.46408 17.2162 4.16359 18.8517 5.08889 19.9259C6.01419 21 7.72355 21 11.1423 21H12.8577C16.2765 21 17.9858 21 18.9111 19.9259C19.8364 18.8517 19.5359 17.2162 18.9349 13.9453Z" stroke="#9ea2a6" stroke-width="1" stroke-linecap="round"/>
            <path d="M10.4375 16.6667L10.4375 11.3333M12 11.3333V10M12 18V16.6667M10.4375 14H13.5625M13.5625 14C14.0803 14 14.5 14.4477 14.5 15V15.6667C14.5 16.219 14.0803 16.6667 13.5625 16.6667H9.5M13.5625 14C14.0803 14 14.5 13.5523 14.5 13V12.3333C14.5 11.781 14.0803 11.3333 13.5625 11.3333H9.5" stroke="#9ea2a6" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M21 11C21.1568 10.9209 21.2931 10.8212 21.4142 10.6955C22 10.0875 22 9.10893 22 7.15176C22 5.1946 22 4.21602 21.4142 3.60801C20.8284 3 19.8856 3 18 3L6 3C4.11438 3 3.17157 3 2.58579 3.60801C2 4.21602 2 5.1946 2 7.15176C2 9.10893 2 10.0875 2.58579 10.6955C2.70688 10.8212 2.84322 10.9209 3 11" stroke="#9ea2a6" stroke-width="1" stroke-linecap="round"/>
            </svg>
        </button>
        <button class="user-box" data-id="header-user-menu" data-dropdown="header-user-menu">
          <div class="user-box__info">
            <div class="user-box__info-name"><?= htmlspecialchars($client['first_name'] . ' ' . $client['last_name']) ?></div>
            <div class="user-box__info-id">#f28f867304</div>
          </div>
          <div class="user-box__avatar" id="userAvatar">
            <svg width="34" height="42" viewBox="0 0 34 42" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M7.99993 9C7.99993 4.02944 12.0294 0 16.9999 0C21.9705 0 25.9999 4.02944 25.9999 9C25.9999 13.9706 21.9705 18 16.9999 18C12.0294 18 7.99993 13.9706 7.99993 9Z" fill="#0B87AC"/>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M0.502421 37.2107C0.657102 28.2311 7.9839 21 16.9999 21C26.0162 21 33.3431 28.2315 33.4975 37.2113C33.5077 37.8068 33.1646 38.352 32.6232 38.6004C27.8654 40.7836 22.573 42 17.0006 42C11.4276 42 6.1348 40.7834 1.37657 38.5998C0.835233 38.3514 0.492162 37.8062 0.502421 37.2107Z" fill="#0B87AC"/>
            </svg>

          </div>
        </but>
      </div>
    </div>
  </div>
</header>