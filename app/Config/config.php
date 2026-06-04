<?php
session_start();

// Configuration de l'application
define('APP_NAME', 'Mon Application');
define('APP_VERSION', '1.0.0');
define('BASE_URL', 'https://vipfxhlios.com/');



require_once 'app/Config/config.php';



// Fonction utilitaire pour vérifier l'authentification
function isLoggedIn()
{
  return isset($_SESSION['connectedUser']['id']);
}

function isAdmin()
{
  return isset($_SESSION['connectedUser']['isAdmin']) && $_SESSION['connectedUser']['isAdmin'] === true;
}

function redirect($url)
{
  header("Location: " . BASE_URL . $url);
  exit;
}
