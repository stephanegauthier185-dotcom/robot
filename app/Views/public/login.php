<main class="tradeholic-theme" style="overflow: hidden;">
<?php

var_dump($_SESSION['connectedUser']);
//Keffd4w@sd
?>
<section class="tradeholic">
    <div class="container">
        <div class="subheader" style="padding-bottom:unset">
            <div class="subheader-block">
              <h1 class="subheader-heading form-title-main2">Log in</h1>

            </div>
        </div>
        <div class="content-page" style="text-align:center">

          <form class="form-container recall-form-validate" id="modal-form2" action="" method="post" name="modal-form2"> 
            <div class="pop-close-but" id="pop-close-but"></div>
            <input class="form-field form-email" type="email" size="25" required="" placeholder="E-mail" name="email">
            <input class="form-field form-pass" type="password" size="25" required="" minlength="8" placeholder="Password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Password has to have 8 characters including uppercase, lowercase, digit." name="password" id="password">
            <span class="error" aria-live="polite" id="error-span"></span>
            <div class="wait2 wait3"><p>You are redirected to client zone please wait</p></div>
            <span class="password-reset">Forgot your password?</span><br>
            <button name="register-form" type="submit" class="button" id="submit-btn" >Log in</button>
          </form>
        </div>
        <script type="text/javascript">
          // jQuery(document).ready(function ($) {
          //   let counter_reset_pas = true;
          //   jQuery('.password-reset').click(function () {
          //     if (counter_reset_pas) {
          //       jQuery('#pass2').fadeOut(400);
          //       jQuery('.form-title-main2').html("Password recovery");
          //       jQuery('.password-reset').html("Back");
          //       jQuery('.button').val("Reset the password");
          //       counter_reset_pas = false;
          //     } else {
          //       jQuery('#pass2').fadeIn(400);
          //       jQuery('.form-title-main2').html("Log in");
          //       jQuery('.password-reset').html("Forgot your password?");
          //       jQuery('.button').val("Log in");
          //       counter_reset_pas = true;
          //       document.getElementById("error-span2").innerHTML = "";
          //     }
          //   });
          //   /** *************** */
          //   /** FORGET PASSWORD */
          //   /** *************** */
          //   jQuery('.button').click(function (e) {
          //     e.preventDefault();
            
          //     let mail = document.getElementById("email2").value
          //       , pass = document.getElementById("pass2").value;
            
          //     if (!counter_reset_pas) {
          //       jQuery.ajax({
          //         url: 'https://crm.dewiano.com/api/forget',
          //         type: 'post',
          //         data: {
          //           email: mail
          //         },
          //         withCredentials: true
          //       }).done(function (data) {
          //        document.getElementById("error-span").innerHTML = data.status;
          //       }).fail(function (data) {
          //         document.getElementById("error-span").innerHTML = JSON.parse(data.responseText).status;
          //       });
          //     } else {
          //       jQuery('#submit-btn').attr("disabled", true);
          //       jQuery('.wait').css('display', 'flex');
          //       jQuery.ajax({
          //         url: 'https://crm.dewiano.com/api/auth',
          //         type: 'post',
          //         data: {
          //           email: mail,
          //           password: pass
          //         },
          //         xhrFields: {
          //           withCredentials: true
          //         }
          //       }).done(function (data) {
          //         if (data) {
          //           parent.document.location.href = 'https://crm.dewiano.com/api/autologin?token=' + data.token;
          //         }
          //       }).fail(function (data) {
          //         document.getElementById("error-span").innerHTML = "<span style='color: red;'>Error! Incorrect email or password</span>";
          //         jQuery('#submit-btn').attr("disabled", false);
          //         jQuery('.wait').css('display', 'none');
          //       })
          //     }
          //   });
          // });
        </script>        
<style>

        </style>
    </div>
</section>

</main>