<?php
  function includeView($filePath, $data = []) {
    extract($data);
    require_once $filePath;
  }
?>