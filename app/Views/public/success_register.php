<main class="tradeholic-theme" style="overflow: hidden;">

<?php $_POST = [];?>
<section class="tradeholic">
    <div class="container">
        <div class="subheader" style="padding-bottom:unset">
            <div class="subheader-block">
                <h1 class="success-title">SUCCESS Registration</h1>
            </div>
        </div>
        <div class="content-page" style="text-align:center">
          <h2 class="h2 t-center">Congratulations, you have successfully registered</h2>
          <div class="t-2 t-center">Please confirm your registration at the email address: <?=$_SESSION['user_email']?></div>
          <a href="<?=BASE_URL."login";?>" class="link">Login</a>
        </div>
    </div>
</section>

</main>