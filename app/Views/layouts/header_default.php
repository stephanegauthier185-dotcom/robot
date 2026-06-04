<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="shortcut icon" type="image/png" sizes="24x24" href="/assets/images/favicon.png">
  <script
  src="https://code.jquery.com/jquery-3.7.1.slim.min.js"
  integrity="sha256-kmHvs0B+OpCW5GVHUNjv9rOmY0IvSIRcf7zGUDTDQM8="
  crossorigin="anonymous"></script>

  <link rel="stylesheet" href="<?= App\Helpers\Helper::asset_with_version('/assets/css/default.css') ?>">
  <link rel="stylesheet" href="<?= App\Helpers\Helper::asset_with_version('/assets/css/table.css') ?>">
  <link rel="stylesheet" href="<?= App\Helpers\Helper::asset_with_version('/assets/librairies/fancybox/fancybox.min.css') ?>">
  <link rel="stylesheet" href="<?= App\Helpers\Helper::asset_with_version('/assets/librairies/start-popup/start-popup.css') ?>">
  <link rel="stylesheet" href="<?= App\Helpers\Helper::asset_with_version('/assets/librairies/intiTelInput/intiTelInput.css') ?>">

  <link rel="stylesheet" href="<?= App\Helpers\Helper::asset_with_version('/assets/css/fonts.css') ?>">
  

  <?php
    if($isDashboard):
      ?>
        <!-- <link rel="stylesheet" href="<?= App\Helpers\Helper::asset_with_version('/assets/css/dashboard_base.css') ?>"> -->
        <link rel="stylesheet" href="<?= App\Helpers\Helper::asset_with_version('/assets/css/dashboard.css') ?>">
      <?php
    else:
      ?>
        
        <link rel="stylesheet" href="<?= App\Helpers\Helper::asset_with_version('/assets/css/base.css') ?>">
        <link rel="stylesheet" href="<?= App\Helpers\Helper::asset_with_version('/assets/css/base_main.css') ?>">
        <link rel="stylesheet" href="<?= App\Helpers\Helper::asset_with_version('/assets/css/init_cookie.css') ?>">  
      <?php
    endif;
  ?>
  <title><?=$title??""?></title>
  <meta name="robots" content="max-image-preview:large">
</head>
<body>