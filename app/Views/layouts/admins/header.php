<header class="header header--clients">
  <div class="container">
    <div class="header__inner">
      <a href="<?=BASE_URL.'admins/clients'?>" class="header__logo">
        <img src="/assets/images/header/logo-3.png" alt="logo">
      </a>
      <!-- <ul class="balance-list">
        <li class="balance-item">
          <span class="balance-item__title">Balance</span>
          <div class="balance-item__amount">
            <span class="balance-item__value">0.00</span>
            <span class="balance-item__currency">USD</span>
          </div>
        </li>
        <li class="balance-item">
          <span class="balance-item__title">Credit</span>
          <div class="balance-item__amount">
            <span class="balance-item__value">0.00</span>
            <span class="balance-item__currency">USD</span>
          </div>
        </li>
        <li class="balance-item">
          <span class="balance-item__title">Magasin</span>
          <div class="balance-item__amount">
            <span class="balance-item__value">0.00</span>
            <span class="balance-item__currency">USD</span>
          </div>
        </li>
      </ul> -->

      <div class="header__right">
        <button class="user-box" data-id="header-user-menu" data-dropdown="header-user-menu" user="admin">
          <div class="user-box__info">
            <?php if (isset($client)): ?>
              <div class="user-box__info-name"><?= htmlspecialchars($client['first_name'] . ' ' . $client['last_name']) ?></div>
              <div class="user-box__info-id"> #<?= htmlspecialchars($client['code']) ?></div>
            <?php else: ?>
              <div class="user-box__info-name">Admin</div>
              <div class="user-box__info-id"> #admin</div>
            <?php endif; ?>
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