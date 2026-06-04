 <?php
    if($isDashboard):
      ?>
       <script src="<?= App\Helpers\Helper::asset_with_version('/assets/js/vendor.js') ?>" type="module"></script>
       <script src="<?= App\Helpers\Helper::asset_with_version('/assets/js/scripts.js') ?>" type="module"></script>
      <?php
    else:
      ?>
        <script src="<?= App\Helpers\Helper::asset_with_version('/assets/js/main.js') ?>"></script>
      <?php
    endif;
  ?>
<script src="<?= App\Helpers\Helper::asset_with_version('/assets/librairies/intiTelInput/intiTelInput.js') ?>"></script>
</body>
</html>