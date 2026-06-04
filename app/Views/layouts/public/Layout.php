<?php
  require_once 'app/Config/Loader.php';

  includeView('app/Views/layouts/header_default.php', $data);
  includeView('app/Views/layouts/public/header.php', $data);
  if(isset($PAGE_PATH)):
    require_once $PAGE_PATH;
  endif;
  includeView('app/Views/layouts/public/footer.php', $data);
  includeView('app/Views/layouts/footer_default.php', $data);

?>