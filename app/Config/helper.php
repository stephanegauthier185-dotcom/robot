<?php
  namespace App\Helpers;

  class Helper {
      
      public static function formatDate($date, $format = 'd/m/Y') {
          return date($format, strtotime($date));
      }
      
      public static function slugify($text) {
          $text = preg_replace('~[^\pL\d]+~u', '-', $text);
          $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
          $text = preg_replace('~[^-\w]+~', '', $text);
          $text = trim($text, '-');
          $text = preg_replace('~-+~', '-', $text);
          $text = strtolower($text);
          
          return $text ?: 'n-a';
      }
      
      public static function asset($path) {
          return $_ENV['APP_URL'] . '/assets/' . ltrim($path, '/');
      }
      
      public static function csrfToken() {
          if (empty($_SESSION['csrf_token'])) {
              $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
          }
          return $_SESSION['csrf_token'];
      }

    public static function asset_with_version($path) {
        return $path . '?v=' . APP_VERSION;
    }


    public static function getUriSegments() {
      $uri = $_SERVER['REQUEST_URI'];
      $path = parse_url($uri, PHP_URL_PATH);
      $segments = explode('/', $uri);
      //print_r($segments);
      return $segments;
    }
  }


?>