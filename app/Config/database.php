<?php

class Database
{
 private $host = "localhost";
  private $db_name = "vipfxhlios_database";
  private $username = "vipfxhlios_vipfxhlios";
  private $password = "X^@x%a$~@?dTJ9te";
  private $charset = 'utf8mb4';


  private $pdo;
  private $error;

  public function __construct()
  {
    $this->pdo = null;
    $options = [
      PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
      $this->pdo = new PDO(
        "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
        $this->username,
        $this->password,
        $options
      );
      $this->error = null;

      //echo 'connection établi!!!';
    } catch (PDOException $exception) {
      $this->error = $exception->getMessage();
      echo "Erreur de connexion: " . $this->error;
    }
  }

  public function getConnection()
  {
    return $this->pdo;
  }

  public function getError()
  {
    return $this->error;
  }

  public function isConnected()
  {
    return $this->error === null;
  }
}

// class Database {
//   private $host = "localhost";
//   private $db_name = "vip-fx";
//   private $username = "root";
//   private $password = "";
//   public $conn;

//   public function getConnection() {
//     $this->conn = null;
//     try {
//       $this->conn = new PDO(
//         "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
//         $this->username,
//         $this->password
//       );
//       echo 'connection établi!!!';
//       //$this->conn->exec("set names utf8");
//     } catch(PDOException $exception) {
//       echo "Erreur de connexion: " . $exception->getMessage();
//     }
//     return $this->conn;
//   }
// }
