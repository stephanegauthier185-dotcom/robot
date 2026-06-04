<main class="tradeholic-theme" style="overflow: hidden;">


<section class="tradeholic">
    <div class="container">
        <div class="subheader" style="padding-bottom:unset">
            <div class="subheader-block">
                <h1 class="subheader-heading">Registration</h1>
            </div>
        </div>

        <?php if ($success): ?>
            <div class="success">
                Inscription réussie ! Bienvenue <?php echo htmlspecialchars($prenom); ?> !
            </div>
        <?php endif; ?>
        <?php if (isset($errors['general'])): ?>
            <div class="error">
                <?php echo $errors['general']; ?>
            </div>
        <?php endif; ?>
        <div class="content-page" style="text-align:center">
            <form class="form-container recall-form-validate" id="register-form"  method="post" name="register-form"> 
                <input class="form-field form-fname" type="text" size="25" minlength="2" maxlength="25" placeholder="Name" name="fname" id="fname" value="<?php echo htmlspecialchars($fname); ?>">
                <?php if (isset($errors['fname'])): ?>
                    <div class="error"><?php echo $errors['fname']; ?></div>
                <?php endif; ?>

                <input class="form-field form-lname" type="text" size="25" placeholder="Last name" required="" minlength="2" maxlength="25" name="lname" id="lname" value="<?php echo htmlspecialchars($lname); ?>">
                <?php if (isset($errors['lname'])): ?>
                    <div class="error"><?php echo $errors['lname']; ?></div>
                <?php endif; ?>

                <input class="form-field form-email" type="email" size="25" required="" placeholder="E-mail" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>">
                <?php if (isset($errors['email'])): ?>
                    <div class="error"><?php echo $errors['email']; ?></div>
                <?php endif; ?>

                <input class="form-field form-phone phone" type="tel" name="phone" required placeholder="Phone" id="phone" value="<?php echo htmlspecialchars($phone); ?>">
                <?php if (isset($errors['phone'])): ?>
                    <div class="error"><?php echo $errors['phone']; ?></div>
                <?php endif; ?>

                <input class="form-field form-pass" type="password" size="25" required="" minlength="8" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Password has to have 8 characters including uppercase, lowercase, digit." placeholder="Password" name="pass" id="pass">
                
                <span class="error" aria-live="polite" id="error-span"></span> <br>
                <button name="register-form" type="submit" class="button" id="submit-btn" >Sign up</button>
            </form>
            <p style="margin-top:20px;">*If you already have an account <a href="<?=BASE_URL.'login'?>" class="color-link" style="color:#32c19f;font-weight: 700;">Log In</a> </p>
            <p style="margin-top:10px;font-size:13px;">**If you have a promocode click <a href="<?=BASE_URL.'register'?>" class="color-link" style="color:#32c19f;font-weight: 700;">here</a> for registration</p>
        </div>
        <style>

        </style>

    </div>
</section>

</main>