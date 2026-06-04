<?php
  require_once 'app/Config/Loader.php';
  require_once 'app/Models/model.php';
 

  class PublicController {
    private $db;
    private $model = null;

    function __construct() {
      $this->model = new MODEL();
    }
    public function home() {
      $data = [
        "title"=> "Home",
        "PAGE_PATH" => "app/Views/public/home.php"
      ];
      includeView('app/Views/layouts/public/Layout.php', $data);
    }
  
  }
?>