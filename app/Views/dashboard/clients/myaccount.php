<main class="clients-dashboard myaccount">
  <div class="clients-dashboard__inner">
    
    <?php require_once('app/Views/dashboard/clients/sidebar.php'); ?>

    <div class="clients-dashboard__body" id="app">
      <h1 class="h1">Personal Information</h1>

      <?php 
        if (isset($_GET['status'])) {
          if ($_GET['status'] === 'addr_success') {
            echo '<div class="status-message success-message">Address updated successfully!</div>';
          } else if ($_GET['status'] === 'addr_error') {
            echo '<div class="status-message error-message">Could not update address.</div>';
          }
        }
      ?>

      <section class="cpn-container pd">
        <div class="personaly-box personaly-info">
          <h2 class="h2">Profile</h2>
          <div class="cpn-row">
            <span class="cpn-row__label">ID</span>
            <div class="cpn-row__value">#<?= htmlspecialchars($client['id']) ?></div>
          </div>
          <div class="cpn-row-grp">
            <div class="cpn-row">
              <span class="cpn-row__label">First Name</span>
              <div class="cpn-row__value"><?= htmlspecialchars($client['first_name']) ?></div>
            </div>
            <div class="cpn-row">
              <span class="cpn-row__label">Last Name</span>
              <div class="cpn-row__value"><?= htmlspecialchars($client['last_name']) ?></div>
            </div>
          </div>
          <div class="cpn-row-grp">
            <div class="cpn-row">
              <span class="cpn-row__label">Email</span>
              <div class="cpn-row__value"><?= htmlspecialchars($client['email']) ?></div>
            </div>
            <div class="cpn-row">
              <span class="cpn-row__label">Phone</span>
              <div class="cpn-row__value"><?= htmlspecialchars($client['phone']) ?></div>
            </div>
          </div>
        </div>

        <div class="personaly-actions">
            <div class="personaly-box personaly-actions__item">
              <h2 class="h2">Address</h2>
              <form action="/clients/myaccount" method="POST" class="cpm-form">
                <div class="cpm-form__row">
                  <label for="goToCountry" class="cpm-form__label">Country</label>
                  <input type="text" name="country" id="goToCountry" class="cpm-form__input" value="<?= htmlspecialchars($client['country'] ?? '') ?>">
                </div>
                <div class="cpm-form__row">
                  <label for="goToCity" class="cpm-form__label">City</label>
                  <input type="text" name="city" id="goToCity" class="cpm-form__input" value="<?= htmlspecialchars($client['city'] ?? '') ?>">
                </div>
                <div class="cpm-form__row">
                  <label for="goToStreet" class="cpm-form__label">Street</label>
                  <input type="text" name="street" id="goToStreet" class="cpm-form__input" value="<?= htmlspecialchars($client['street'] ?? '') ?>">
                </div>
                <button type="submit" name="update_address" class="cpm-form__submit-btn">Save</button>
              </form>
            </div>
            <div class="personaly-box personaly-actions__item">
              <h2 class="h2">Change Password</h2>
              <form action="/clients/myaccount" method="POST" class="cpm-form">
                <div class="cpm-form__row">
                  <label for="goToPassword" class="cpm-form__label">New Password</label>
                  <input type="password" name="password" id="goToPassword" class="cpm-form__input">
                </div>
                <div class="cpm-form__row">
                  <label for="goToRepeatPassword" class="cpm-form__label">Repeat New Password</label>
                  <input type="password" name="repeatPassword" id="goToRepeatPassword" class="cpm-form__input">
                </div>
                <button type="submit" name="update_password" class="cpm-form__submit-btn">Save</button>
              </form>
            </div>
        </div>
      </section>
    </div>
  </div>
</main>

<style>
  .status-message {
    padding: 1rem;
    margin-bottom: 1.5rem;
    border-radius: 5px;
    font-size: 1rem;
  }
  .success-message {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
  }
  .error-message {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
  }
</style>
