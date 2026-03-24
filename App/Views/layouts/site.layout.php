<?php
    $activo = "inicio";
    require_once(__DIR__. '/../../Views/partials/header.php');
    require_once(__DIR__ . '/../../Views/partials/blocks/topbar.php');    
    echo $content;
    require_once(__DIR__ . '/../../Views/partials/whatsappbutton.php');
    require_once(__DIR__ . '/../../Views/partials/blocks/footer.php');
    require_once(__DIR__ . '/../../Views/partials/footer.php');
?>