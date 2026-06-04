<?php
 class Database {
  private $host = "localhost";
  private $db_name = "vip-fx";
  private $username = "root";
  private $password = "";
  private $charset = 'utf8mb4';

  private $pdo;
  private $error;

  public function __construct() {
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

    } catch(PDOException $exception) {
      $this->error = $exception->getMessage();
    }
  }

  public function getConnection() {
    return $this->pdo;
  }

  public function getError() {
    return $this->error;
  }
  
  public function isConnected() {
      return $this->error === null;
  }
}




class CRUD {
  private $conn;
  private $table_name;

  public function __construct($db, $table) {
      $this->conn = $db;
      $this->table_name = $table;
  }

  // CREATE - Créer un nouvel enregistrement
  public function create($data) {
      try {

        $fields = !empty($data) ? $data : get_object_vars($this);
    
        // Filtrer les champs non désirés (comme conn, table_name, etc.)
        $excludedFields = ['conn', 'table_name', 'id'];
        $filteredFields = array_diff_key($fields, array_flip($excludedFields));
    

        $columns = [];
        $placeholders = [];
        $values = [];
        
        foreach ($filteredFields as $column => $value) {
          if ($value !== null) {
            $columns[] = $column;
            $placeholders[] = ":$column";
            
            // Appliquer les traitements spécifiques
            if ($column === 'password') {
                $values[$column] = password_hash(htmlspecialchars(strip_tags($value)), PASSWORD_DEFAULT);
            } else {
                $values[$column] = htmlspecialchars(strip_tags($value));
            }
          }
        }

        if (empty($columns)) {
          return false;
        }
          // $columns = implode(", ", array_keys($data));
          // $placeholders = ":" . implode(", :", array_keys($data));
          
          $query = "INSERT INTO " . $this->table_name . " (" . $columns . ") VALUES (" . $placeholders . ")";
          $stmt = $this->conn->prepare($query);
          
          if ($stmt->execute($data)) {
              return [
                  'success' => true,
                  'message' => 'Enregistrement créé avec succès',
                  'last_insert_id' => $this->conn->lastInsertId()
              ];
          }
      } catch(PDOException $e) {
          return [
              'success' => false,
              'message' => 'Erreur lors de la création : ' . $e->getMessage()
          ];
      }
  }

  // READ - Lire tous les enregistrements
  public function readAll($conditions = "", $params = []) {
      try {
          $query = "SELECT * FROM " . $this->table_name;
          
          if (!empty($conditions)) {
              $query .= " WHERE " . $conditions;
          }
          
          $query .= " ORDER BY id DESC";
          
          $stmt = $this->conn->prepare($query);
          $stmt->execute($params);
          
          return [
              'success' => true,
              'data' => $stmt->fetchAll(),
              'count' => $stmt->rowCount()
          ];
      } catch(PDOException $e) {
          return [
              'success' => false,
              'message' => 'Erreur lors de la lecture : ' . $e->getMessage()
          ];
      }
  }

  // READ - Lire un enregistrement par ID
  public function readOne($id) {
      try {
          $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
          $stmt = $this->conn->prepare($query);
          $stmt->bindParam(':id', $id);
          $stmt->execute();
          
          $result = $stmt->fetch();
          
          if ($result) {
              return [
                  'success' => true,
                  'data' => $result
              ];
          } else {
              return [
                  'success' => false,
                  'message' => 'Aucun enregistrement trouvé'
              ];
          }
      } catch(PDOException $e) {
          return [
              'success' => false,
              'message' => 'Erreur lors de la lecture : ' . $e->getMessage()
          ];
      }
  }

  // UPDATE - Mettre à jour un enregistrement
  public function update($id, $data) {
      try {
          $setClause = "";
          foreach ($data as $key => $value) {
              $setClause .= $key . " = :" . $key . ", ";
          }
          $setClause = rtrim($setClause, ", ");
          
          $query = "UPDATE " . $this->table_name . " SET " . $setClause . " WHERE id = :id";
          $stmt = $this->conn->prepare($query);
          
          $data['id'] = $id;
          
          if ($stmt->execute($data)) {
              return [
                  'success' => true,
                  'message' => 'Enregistrement mis à jour avec succès',
                  'affected_rows' => $stmt->rowCount()
              ];
          }
      } catch(PDOException $e) {
          return [
              'success' => false,
              'message' => 'Erreur lors de la mise à jour : ' . $e->getMessage()
          ];
      }
  }

  // DELETE - Supprimer un enregistrement
  public function delete($id) {
      try {
          $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
          $stmt = $this->conn->prepare($query);
          $stmt->bindParam(':id', $id);
          
          if ($stmt->execute()) {
              return [
                  'success' => true,
                  'message' => 'Enregistrement supprimé avec succès',
                  'affected_rows' => $stmt->rowCount()
              ];
          }
      } catch(PDOException $e) {
          return [
              'success' => false,
              'message' => 'Erreur lors de la suppression : ' . $e->getMessage()
          ];
      }
  }
}

?>
