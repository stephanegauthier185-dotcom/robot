<?php
  require_once 'app/Config/database.php';
  
  class MODEL {
    private $conn;


    public function __construct() {
      $DB = new Database();
      $this->conn = $DB->getConnection();
    }

    // public function create($table, $data) {
    //   try {
    //     // Utiliser les données fournies ou les propriétés de l'objet
    //     $fields = !empty($data) ? $data : get_object_vars($this);

    //     // Filtrer les champs non désirés (comme conn, table_name, etc.)
    //     $excludedFields = ['conn', 'table_name', 'id'];
    //     $filteredFields = array_diff_key($fields, array_flip($excludedFields));

    //     // Préparer les colonnes et les placeholders
    //     $columns = [];
    //     $placeholders = [];
    //     $values = [];


    //     foreach ($filteredFields as $column => $value) {
    //       if ($value !== null) {
    //         $columns[] = $column;
    //         $placeholders[] = ":$column";
            
    //         // Appliquer les traitements spécifiques
    //         if ($column === 'password') {
    //             $values[$column] = password_hash(htmlspecialchars(strip_tags($value)), PASSWORD_DEFAULT);
    //         } else {
    //             $values[$column] = htmlspecialchars(strip_tags($value));
    //         }
    //       }
    //     }

    //     // return [
    //     //   'columns' => $columns,
    //     //   'placeholders' => $placeholders,
    //     //   'values' => $values
    //     // ];

    //     if (empty($columns)) {
    //       return false;
    //     }

    //     // Construire la requête dynamiquement
    //     $query = "INSERT INTO " . $this->$table. " (" . implode(', ', $columns) . ") 
    //     VALUES (" . implode(', ', $placeholders) . ")";

    //     $stmt = $this->conn->prepare($query);

    //     // Lier les paramètres
    //     foreach ($values as $column => $value) {
    //       $stmt->bindValue(":$column", $value);
    //     }

    //     if($stmt->execute()) {
    //       return [
    //         'success' => true,
    //         'message' => 'Enregistrement créé avec succès',
    //         'last_insert_id' => $this->conn->lastInsertId()
    //       ];
    //     }

    //   } catch(PDOException $e) {
    //     return [
    //       'success' => false,
    //       'message' => 'Erreur lors de la création : ' . $e->getMessage()
    //     ];
    //   }

    //   // try {
    //   //   $columns = implode(", ", array_keys($data));
    //   //   $placeholders = ":" . implode(", :", array_keys($data));
        
    //   //   $query = "INSERT INTO " . $table . " (" . $columns . ") VALUES (" . $placeholders . ")";
    //   //   $stmt = $this->conn->prepare($query);
        
    //   //   if($stmt->execute($data)) {
    //   //     return [
    //   //       'success' => true,
    //   //       'message' => 'Enregistrement créé avec succès',
    //   //       'last_insert_id' => $this->conn->lastInsertId()
    //   //     ];
    //   //   }
    //   // } catch(PDOException $e) {
    //   //   return [
    //   //     'success' => false,
    //   //     'message' => 'Erreur lors de la création : ' . $e->getMessage()
    //   //   ];
    //   // }
    // }

    public function create($table, $data) {
      try {
          // Utiliser les données fournies ou les propriétés de l'objet
          $fields = !empty($data) ? $data : get_object_vars($this);
  
          // Filtrer les champs non désirés (comme conn, table_name, etc.)
          $excludedFields = ['conn', 'table_name', 'id'];
          $filteredFields = array_diff_key($fields, array_flip($excludedFields));
  
          // Préparer les colonnes et les placeholders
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
            return [
              'success' => false,
              'message' => 'No valid data provided'
            ];
          }
  
          // CORRECTION : Utiliser le paramètre $table au lieu de $this->$table
          $query = "INSERT INTO " . $table . " (" . implode(', ', $columns) . ") 
              VALUES (" . implode(', ', $placeholders) . ")";
  
          $stmt = $this->conn->prepare($query);
  
          // Lier les paramètres
          foreach ($values as $column => $value) {
            $stmt->bindValue(":$column", $value);
          }
  
          if($stmt->execute()) {
              return [
                  'success' => true,
                  'message' => 'Registration created successfully',
                  'last_insert_id' => $this->conn->lastInsertId()
              ];
          } else {
              return [
                  'success' => false,
                  'message' => 'Query execution failed'
              ];
          }
  
      } catch(PDOException $e) {
        return [
          'success' => false,
          'message' => 'Error when creating : ' . $e->getMessage()
        ];
      }
  }

    public function read($table, $conditions = [], $orderBy = '') {
      try {
        $query = "SELECT * FROM " . $table;
        
        if (!empty($conditions)) {
          $whereClauses = [];
          foreach (array_keys($conditions) as $column) {
            $whereClauses[] = $column . " = :" . $column;
          }
          $query .= " WHERE " . implode(" AND ", $whereClauses);
        }

        if (!empty($orderBy)) {
          $query .= " ORDER BY " . $orderBy;
        }

        $stmt = $this->conn->prepare($query);

        // Lier les paramètres si des conditions existent
        if (!empty($conditions)) {
          foreach ($conditions as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
          }
        }
        
        if($stmt->execute()) {
          return [
            'success' => true,
            'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)
          ];
        }
      } catch(PDOException $e) {
        return [
          'success' => false,
          'message' => 'Erreur lors de la lecture : ' . $e->getMessage()
        ];
      }
      return ['success' => false, 'message' => 'An unknown error occurred'];
    }

    public function find($table, $data) {
      try {
        // Construire les conditions WHERE
        $conditions = [];
        foreach (array_keys($data) as $column) {
          $conditions[] = $column . " = :" . $column;
        }
        
        $whereClause = implode(" AND ", $conditions);

        $query = "SELECT * FROM " . $table . " WHERE " . $whereClause;
        $stmt = $this->conn->prepare($query);

        // Lier les paramètres dynamiquement
        foreach ($data as $key => $value) {
          $stmt->bindValue(':' . $key, $value);
        }

        
        if($stmt->execute()) {
          return $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            return [
                'success' => false,
                'message' => 'Erreur lors de l\'exécution de la requête'
            ];
        }
      } catch(PDOException $e) {
        return [
          'success' => false,
          'message' => 'Erreur lors de la lecture : ' . $e->getMessage()
        ];
      }
    }

    public function update($table, $data, $conditions) {
      try {
          // Prepare SET clause
          $setClauses = [];
          foreach (array_keys($data) as $column) {
              $setClauses[] = $column . " = :set_" . $column;
          }
          $setClause = implode(", ", $setClauses);

          // Prepare WHERE clause
          $whereClauses = [];
          foreach (array_keys($conditions) as $column) {
              $whereClauses[] = $column . " = :where_" . $column;
          }
          $whereClause = implode(" AND ", $whereClauses);

          if (empty($setClause) || empty($whereClause)) {
            return ['success' => false, 'message' => 'Data or conditions for update are missing.'];
          }

          $query = "UPDATE " . $table . " SET " . $setClause . " WHERE " . $whereClause;
          $stmt = $this->conn->prepare($query);

          // Bind SET values
          foreach ($data as $key => $value) {
              $stmt->bindValue(':set_' . $key, htmlspecialchars(strip_tags($value)));
          }

          // Bind WHERE values
          foreach ($conditions as $key => $value) {
              $stmt->bindValue(':where_' . $key, $value);
          }

          if ($stmt->execute()) {
              return ['success' => true, 'message' => 'Record updated successfully'];
          } else {
              return ['success' => false, 'message' => 'Query execution failed'];
          }
      } catch (PDOException $e) {
          return ['success' => false, 'message' => 'Error during update: ' . $e->getMessage()];
      }
    }

    public function getAllTradesWithClient() {
      try {
        $query = "SELECT 
                    tp.*, 
                    c.first_name, 
                    c.last_name 
                  FROM 
                    trading_positions as tp
                  JOIN 
                    clients as c ON tp.client_id = c.id
                  ORDER BY 
                    tp.created_at DESC";

        $stmt = $this->conn->prepare($query);
        
        if($stmt->execute()) {
          return [
            'success' => true,
            'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)
          ];
        }
      } catch(PDOException $e) {
        return [
          'success' => false,
          'message' => 'Erreur lors de la lecture des trades : ' . $e->getMessage()
        ];
      }
      return ['success' => false, 'message' => 'An unknown error occurred'];
    }

    public function getOpenPositionsForClient($client_id) {
      try {
        $query = "SELECT * FROM trading_positions WHERE client_id = :client_id AND close_datetime IS NULL ORDER BY open_datetime DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':client_id', $client_id);
        if($stmt->execute()) {
          return ['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)];
        }
      } catch(PDOException $e) {
        return ['success' => false, 'message' => 'Error fetching open positions: ' . $e->getMessage()];
      }
      return ['success' => false, 'message' => 'An unknown error occurred'];
    }

    public function getClosedPositionsForClient($client_id) {
      try {
        $query = "SELECT * FROM trading_positions WHERE client_id = :client_id AND close_datetime IS NOT NULL ORDER BY close_datetime DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':client_id', $client_id);
        if($stmt->execute()) {
          return ['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)];
        }
      } catch(PDOException $e) {
        return ['success' => false, 'message' => 'Error fetching closed positions: ' . $e->getMessage()];
      }
      return ['success' => false, 'message' => 'An unknown error occurred'];
    }

    public function getAllWithdrawalsWithClient() {
      try {
        $query = "SELECT 
                    w.*, 
                    c.first_name, 
                    c.last_name,
                    c.email
                  FROM 
                    withdrawals as w
                  JOIN 
                    clients as c ON w.client_id = c.id
                  ORDER BY 
                    w.created_at DESC";

        $stmt = $this->conn->prepare($query);
        
        if($stmt->execute()) {
          return [
            'success' => true,
            'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)
          ];
        }
      } catch(PDOException $e) {
        return [
          'success' => false,
          'message' => 'Erreur lors de la lecture des retraits : ' . $e->getMessage()
        ];
      }
      return ['success' => false, 'message' => 'An unknown error occurred'];
    }




  }

  








  // class Model {
  //   protected $db;

  //   //private $conn;
  //   public function __construct() {
  //     $conn = new Database();
  //     $this->db = $conn->getConnection();
  //   }

  //   public function getConnection() {
  //     return $this->db;
  //   }

  //   public function add($table_name = null, $data = []) {
  //     try {
  //       if(empty($data) || !is_array($data) || empty($this->table_name)) {
  //         return false;
  //       }
  //       // Utiliser les données fournies ou les propriétés de l'objet
  //       $fields = !empty($data) ? $data : get_object_vars($this);

  //       // Filtrer les champs non désirés (comme conn, table_name, etc.)
  //       $excludedFields = ['conn', 'table_name', 'id'];
  //       $filteredFields = array_diff_key($fields, array_flip($excludedFields));

  //       // Préparer les colonnes et les placeholders
  //       $columns = [];
  //       $placeholders = [];
  //       $values = [];

  //       foreach ($filteredFields as $column => $value) {
  //         if ($value !== null) {
  //           $columns[] = $column;
  //           $placeholders[] = ":$column";
            
  //           // Appliquer les traitements spécifiques
  //           if ($column === 'password') {
  //               $values[$column] = password_hash(htmlspecialchars(strip_tags($value)), PASSWORD_DEFAULT);
  //           } else {
  //               $values[$column] = htmlspecialchars(strip_tags($value));
  //           }
  //         }
  //       }

  //       if(empty($columns)) {
  //         return false;
  //       }

  //       // Construire la requête dynamiquement
  //       $query = "INSERT INTO " . $this->table_name . " (" . implode(', ', $columns) . ") 
  //       VALUES (" . implode(', ', $placeholders) . ")";
  //       $stmt = $this->db->prepare($query);

  //       // Lier les paramètres
  //       foreach ($values as $column => $value) {
  //         $stmt->bindValue(":$column", $value);
  //       }

  //       return $stmt->execute();
        
  //       // $query = "INSERT INTO " . $this->table_name . "SET email=:email, password=:password, first_name=:first_name, last_name=:last_name";
  //       // $stmt = $this->conn->prepare($query);
        
  //       // $this->email = htmlspecialchars(strip_tags($this->email));
  //       // $this->password = password_hash($this->password, PASSWORD_DEFAULT);
  //       // $this->first_name = htmlspecialchars(strip_tags($this->first_name));
  //       // $this->last_name = htmlspecialchars(strip_tags($this->last_name));
        
  //       // $stmt->bindParam(":email", $this->email);
  //       // $stmt->bindParam(":password", $this->password);
  //       // $stmt->bindParam(":first_name", $this->first_name);
  //       // $stmt->bindParam(":last_name", $this->last_name);
        
  //       // if($stmt->execute()) {
  //       //     return true;
  //       // }
  //       // return false;
  //     } catch (PDOException $e) {
  //       error_log("Erreur lors de l'insertion: " . $e->getMessage());
  //       return false;
  //     }
  //   }
  // }

  // // $modele = new Model();
  // // var_dump($modele);

?>