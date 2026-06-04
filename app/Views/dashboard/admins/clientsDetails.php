<main class="clients-dashboard myaccount">
  <div class="clients-dashboard__inner">

    <?php require_once('app/Views/dashboard/admins/sidebar.php'); ?>

    <div class="clients-dashboard__body" id="app">
      <h1 class="h1">Personal Information</h1>
      <ul class="balance-list">
        <li class="balance-item">
          <span class="balance-item__title">Balance</span>
          <div class="balance-item__amount">
            <span class="balance-item__value"><?= htmlspecialchars($client['wallet'] ?? '0.00') ?></span>
            <span class="balance-item__currency">USD</span>
          </div>
        </li>
        <li class="balance-item">
          <span class="balance-item__title">Credit</span>
          <div class="balance-item__amount">
            <span class="balance-item__value"><?= htmlspecialchars($client['credit'] ?? '0.00') ?></span>
            <span class="balance-item__currency">USD</span>
          </div>
        </li>
        <li class="balance-item">
          <span class="balance-item__title">Magasin</span>
          <div class="balance-item__amount">
            <span class="balance-item__value"><?= htmlspecialchars($client['magasin'] ?? '0.00') ?></span>
            <span class="balance-item__currency">USD</span>
          </div>
        </li>
      </ul>
      <section class="cpn-container pd">
        <form action="/admins/clients/update-profile" method="POST" class="cpm-form">
          <input type="hidden" name="client_id" value="<?= htmlspecialchars($client['id']) ?>">
          <div class="personaly-box personaly-info">
            <h2 class="h2">Profile</h2>
            <div class="cpn-row">
              <span class="cpn-row__label">ID</span>
              <div class="cpn-row__value">#<?= htmlspecialchars($client['id']) ?></div>
            </div>
            <div class="cpn-row">
              <label for="code" class="cpn-row__label">Code</label>
              <input type="text" name="code" id="code" class="cpm-form__input" value="<?= htmlspecialchars($client['code']) ?>">
            </div>
            <div class="cpn-row-grp">
              <div class="cpm-form__row">
                <label for="first_name" class="cpm-form__label">First Name</label>
                <input type="text" name="first_name" id="first_name" class="cpm-form__input" value="<?= htmlspecialchars($client['first_name']) ?>">
              </div>
              <div class="cpm-form__row">
                <label for="last_name" class="cpm-form__label">Last Name</label>
                <input type="text" name="last_name" id="last_name" class="cpm-form__input" value="<?= htmlspecialchars($client['last_name']) ?>">
              </div>
            </div>
            <div class="cpn-row-grp">
              <div class="cpm-form__row">
                <label for="email" class="cpm-form__label">Email</label>
                <input type="email" name="email" id="email" class="cpm-form__input" value="<?= htmlspecialchars($client['email']) ?>">
              </div>
              <div class="cpm-form__row">
                <label for="phone" class="cpm-form__label">Phone</label>
                <input type="text" name="phone" id="phone" class="cpm-form__input" value="<?= htmlspecialchars($client['phone']) ?>">
              </div>
            </div>
          </div>

          <div class="personaly-box personaly-actions__item">
            <h2 class="h2">Address</h2>
            <div class="cpm-form__row">
              <label for="country" class="cpm-form__label">Country</label>
              <input type="text" name="country" id="country" class="cpm-form__input" value="<?= htmlspecialchars($client['country']) ?>">
            </div>
            <div class="cpm-form__row">
              <label for="city" class="cpm-form__label">City</label>
              <input type="text" name="city" id="city" class="cpm-form__input" value="<?= htmlspecialchars($client['city']) ?>">
            </div>
            <div class="cpm-form__row">
              <label for="street" class="cpm-form__label">Street</label>
              <input type="text" name="street" id="street" class="cpm-form__input" value="<?= htmlspecialchars($client['street']) ?>">
            </div>
          </div>
          <button type="submit" class="cpm-form__submit-btn">Save Profile</button>
        </form>

        <div class="personaly-box personaly-actions__item">
          <h2 class="h2">Change Password</h2>
          <form action="/admins/clients/change-password" method="POST" class="cpm-form">
            <input type="hidden" name="client_id" value="<?= htmlspecialchars($client['id']) ?>">
            <div class="cpm-form__row">
              <label for="new_password" class="cpm-form__label">New Password</label>
              <input type="password" name="new_password" id="new_password" class="cpm-form__input">
            </div>
            <div class="cpm-form__row">
              <label for="confirm_password" class="cpm-form__label">Repeat Password</label>
              <input type="password" name="confirm_password" id="confirm_password" class="cpm-form__input">
            </div>
            <button type="submit" class="cpm-form__submit-btn">Save Password</button>
          </form>
        </div>
      </section>
    </div>
  </div>
</main>