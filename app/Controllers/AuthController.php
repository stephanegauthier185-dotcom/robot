<?php
  require_once 'app/Config/Loader.php';
  require_once 'app/Models/model.php';
 

  class AuthController {
    private $db;
    private $model = null;

    function __construct() {
      $this->model = new MODEL();
    }

    public function login() {
      if(isset($_SESSION['success_register'])) {
        unset($_SESSION['success_register']);
        unset($_SESSION['user_email']);
      }
      $data = [
        "title"=> "Login",
        "PAGE_PATH" => "app/Views/public/login.php"
      ];

      $errors = [];
      $success = false;

      if($_SERVER['REQUEST_METHOD'] === 'POST'):
        extract($_POST);

        $email = trim($email);
        $password = $password;

        // Validation des données
      if (empty($email) || empty($password)):
        $error = "All fields are required";
      else:
        // Recherche de l'utilisateur
        $user = $this->model->find('clients', ['email' => $email]);
        if($user && password_verify($password, $user['password'])):
          // Connexion réussie
          $_SESSION['connectedUser'] = [
            'id' => $user['id'],
            'email' => $user['email'],
            'fname' => $user['fname'],
            'lname' => $user['lname'],
            'connectedAt' => date('Y-m-d H:i:s')
          ];

          
          // Redirection vers la page d'accueil
          header('Location: clients/home');
          exit();
        else:
          $error = "Email or password is incorrect";
        endif;

      endif;

      endif;

      includeView('app/Views/layouts/public/Layout.php', $data);
    }

    public function register() {
      $data = [
        "title"=> "Register",
        "PAGE_PATH" => "app/Views/public/register.php"
      ];

      $errors = [];
      $success = false;
      
      if($_SERVER['REQUEST_METHOD'] === 'POST'):
        extract($_POST);
        $clientData = [
          'first_name' => trim($fname),
          'last_name' => trim($lname),
          'email' => trim($email),
          'phone' => trim($phone_code),
          'password' => trim($pass),
          'status' => 1
        ];

        $_SESSION['success_register'] = false;

        if (empty($fname)) {
          $errors['fname'] = "Your firste name is required";
        } elseif (strlen($fname) < 2) {
          $errors['fname'] = "Your first name must be at least 2 characters";
        }

        if (empty($lname)) {
          $errors['lname'] = "Your last name is required";
        } elseif (strlen($lname) < 2) {
          $errors['lname'] = "Your last name must be at least 2 characters";
        }

        if (empty($email)) {
          $errors['email'] = "Your email is required";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
          $errors['email'] = "Your email is invalid";
        }

        if (empty($pass)) {
          $errors['password'] = "Your password is required";
        } elseif (strlen($pass) < 8) {
          $errors['password'] = "Your password must be at least 8 characters";
        } elseif (!preg_match('/[A-Z]/', $pass)) {
          $errors['password'] = "Password must contain at least one uppercase letter";
        } elseif (!preg_match('/[0-9]/', $pass)) {
          $errors['password'] = "Password must contain at least one digit";
        }

        if(empty($errors)):
          try {
            $result = $this->model->create('clients', $clientData);
            // var_dump($result);
            // exit();
            
            // Simulation d'un enregistrement réussi
            $success = true;
            
            $_SESSION['user_email'] = $email;
            $_SESSION['success_register'] = true;

            // Réinitialisation des champs
            $lname = $fname = $email = $phone = $pass = '';

            header('Location: register?success=1');
            exit;
            
          } catch (Exception $e) {
            $errors['general'] = "Une erreur est survenue lors de l'inscription : " . $e->getMessage();
          }
        endif;
        
      endif;

      if(isset($_SESSION['success_register'])&&$_SESSION['success_register']&&isset($_GET['success'])):
        $data["PAGE_PATH"] = "app/Views/public/success_register.php" ;
      else:
        unset($_SESSION['success_register']);
        unset($_SESSION['user_email']);
        $data["PAGE_PATH"] = "app/Views/public/register.php" ;
      endif;

      includeView('app/Views/layouts/public/Layout.php', $data);
      
      
      
    }

    public function adminLogin() {
      $data = [
        "title"=> "Admin Login",
        "PAGE_PATH" => "app/Views/public/admin_login.php"
      ];

      $errors = [];

      if($_SERVER['REQUEST_METHOD'] === 'POST'):
        extract($_POST);

        $email = trim($email);
        $password = $password;

        if (empty($email) || empty($password)):
          $errors[] = "All fields are required";
        else:
          $user = $this->model->find('user', ['email' => $email]);
          if($user && password_verify($password, $user['password'])):
            $_SESSION['connectedUser'] = [
              'id' => $user['id'],
              'email' => $user['email'],
              'name' => $user['name'],
              'isAdmin' => true,
              'connectedAt' => date('Y-m-d H:i:s')
            ];
            header('Location: /admins/clients');
            exit();
          else:
            $errors[] = "Email or password is incorrect";
          endif;
        endif;
      endif;

      $data['errors'] = $errors;
      includeView('app/Views/layouts/public/Layout.php', $data);
    }

    public function logout() {
      session_destroy();
      redirect('login');
    }
  
  }
?>