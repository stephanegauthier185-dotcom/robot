<main class="tradeholic-theme" style="overflow: hidden;">
<section class="tradeholic">
    <div class="container">
        <div class="subheader" style="padding-bottom:unset">
            <div class="subheader-block">
              <h1 class="subheader-heading form-title-main2">Admin Log in</h1>

            </div>
        </div>
        <div class="content-page" style="text-align:center">

          <?php if (!empty($errors)): ?>
            <div class="error-span">
              <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <form class="form-container recall-form-validate" action="/admin/login" method="post">
            <input class="form-field form-email" type="email" size="25" required placeholder="E-mail" name="email">
            <input class="form-field form-pass" type="password" size="25" required minlength="8" placeholder="Password" name="password">
            <button name="login-form" type="submit" class="button">Log in</button>
          </form>
        </div>
    </div>
</section>
</main>

<style>
.error-span {
    color: red;
    margin-bottom: 15px;
}
</style>