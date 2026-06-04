<?php
  use App\Helpers\Helper;

  //Charger la configuration
  require_once 'app/Config/config.php';
  require_once 'app/Config/routes.php';
  require_once 'app/Config/helper.php';
  require_once 'app/Config/Loader.php';

  

  // Récupérer l'URL demandée
  $request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

  // Trouver la route correspondante
  $route_found = false;
  foreach ($routes as $route => $config):
    if($route === $request_uri):
      $route_found = true;
      // Vérifier l'authentification si nécessaire
      if($config['auth'] && !isLoggedIn()):
        redirect('login');
      endif;

      if (isset($config['admin']) && $config['admin'] && !isAdmin()) {
        redirect('admin/login');
      }

      // Charger le contrôleur et exécuter la méthode
      $controller_file = 'app/Controllers/'.$config['section'].'/'.$config['controller'].'.php';
      //var_dump($controller_file, file_exists($controller_file));
      if(file_exists($controller_file)):
        require_once $controller_file;
        $controller = new $config['controller']();
        $method = $config['method'];
        if(method_exists($controller, $method)):
          $controller->$method();
        else:
          // Méthode non trouvée
          show404();
        endif;
      else:
        // Contrôleur non trouvé
        show404();
      endif;
      break;
    endif;
  endforeach;


  //Route non trouvée
  if(!$route_found):
    show404();
  endif;

  function show404() {
    http_response_code(404);
    $page_title = "Page non trouvée";
    echo '<div class="container" style="text-align: center; padding: 4rem 0;">
            <h1>404 - Page non trouvée</h1>
            <p>La page que vous recherchez n\'existe pas.</p>
            <a href="' . BASE_URL . '" class="btn btn-primary">Retour à l\'accueil</a>
          </div>';
    exit;
  }


 

?>