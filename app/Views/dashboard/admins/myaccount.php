<main class="clients-dashboard myaccount">
  <div class="clients-dashboard__inner">


    <!-- <?php require_once('app/Views/dashboard/admins/clientsDetailsSidebar.php'); ?> -->

    <div class="clients-dashboard__body" id="app">
      <h1 class="h1">Personal Information</h1>
      <section class="cpn-container pd">
        <div class="personaly-box personaly-info">
          <h2 class="h2">Profile</h2>
          <div class="cpn-row">
            <span class="cpn-row__label">ID</span>
            <div class="cpn-row__value">#927776126</div>
          </div>
          <div class="cpn-row-grp">
            <div class="cpn-row">
              <span class="cpn-row__label">First Name</span>
              <div class="cpn-row__value">Pascal</div>
            </div>
            <div class="cpn-row">
              <span class="cpn-row__label">Last Name</span>
              <div class="cpn-row__value">LOUIS</div>
            </div>
          </div>
          <div class="cpn-row-grp">
            <div class="cpn-row">
              <span class="cpn-row__label">Email</span>
              <div class="cpn-row__value">pasandlo@aol.fr</div>
            </div>
            <div class="cpn-row">
              <span class="cpn-row__label">Phone</span>
              <div class="cpn-row__value">+33770426186</div>
            </div>
          </div>
          <div class="cpn-row">
            <span class="cpn-row__label">Account type</span>
            <div class="cpn-row__value">Start</div>
          </div>
        </div>

        <div class="personaly-actions">
            <div class="personaly-box personaly-actions__item">
              <h2 class="h2">Address</h2>
              <form action="" class="cpm-form">
                <div class="cpm-form__row">
                  <label for="goToCountry" class="cpm-form__label">Country</label>
                  <input type="text" name="country" id="goToCountry" class="cpm-form__input">
                </div>
                <div class="cpm-form__row">
                  <label for="goToCity" class="cpm-form__label">City</label>
                  <input type="text" name="city" id="goToCity" class="cpm-form__input">
                </div>
                <div class="cpm-form__row">
                  <label for="goToStreet" class="cpm-form__label">Street</label>
                  <input type="text" name="street" id="goToStreet" class="cpm-form__input">
                </div>
                <div class="cpm-form__row">
                  <label for="goToBirthDate" class="cpm-form__label">Birth date</label>
                  <input type="text" name="birthDate" id="goToBirthDate" class="cpm-form__input">
                </div>
                <div class="cpm-form__row">
                  <label for="goToStreet" class="cpm-form__label">Street</label>
                  <input type="text" name="repeatStreet" id="goToStreet" class="cpm-form__input">
                </div>
                <button class="cpm-form__submit-btn">Save</button>
              </form>
            </div>
            <div class="personaly-box personaly-actions__item">
              <h2 class="h2">Change Password</h2>
              <form action="" class="cpm-form">
                <div class="cpm-form__row">
                  <label for="goToPassword" class="cpm-form__label">Password</label>
                  <input type="password" name="password" id="goToPassword" class="cpm-form__input">
                </div>
                <div class="cpm-form__row">
                  <label for="goToRepeatPassword" class="cpm-form__label">Repeat Password</label>
                  <input type="password" name="repeatPassword" id="goToRepeatPassword" class="cpm-form__input">
                </div>
                <button class="cpm-form__submit-btn">Save</button>
              </form>
            </div>
        </div>
      </section>
    </div>
  </div>
</main>