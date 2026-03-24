<?php
    //DESARROLLO//
    
    $folderPath =  dirname($_SERVER['SCRIPT_NAME']);
    if ($folderPath === '\\') {
        $folderPath = '/laraclima';
    }
    $urlPath = $_SERVER['REQUEST_URI'];
    $url = substr($urlPath,strlen($folderPath));
    

    //PRODUCCION//
    /*
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    // Quita index.php si aparece
    $uri = str_replace('/index.php', '', $uri);

    // Limpia barras
    $uri = trim($uri, '/');
    */
    
    define('URL', $url);
    define('URL_PATH', $folderPath);
    define('TITULO_SISTEMA', 'Laraclima');
    define('TELEFONO1', '+56 9 4526 3364');
    define('TELEFONO2', '+56 9 4971 9601');
    define('GENRENTE_GENERAL', 'David Vigorena Novoa');
    define('GENRENTE_COMERCIAL', 'Pedro Bastardo Rivas');
    define('CONSULTOR_TI', 'Josué Alexander Bolivar A');
    define('DIRECCION_LARACLIMA', 'Isaías 502, Maipú, Santiago, Chile');
    define('TIKTOK_LINK', 'https://www.tiktok.com/@laraclima47?_r=1&_t=ZS-94AIJzmgdZX');
    define('INSTAGRAM_LINK', 'https://www.instagram.com/lara_clima_?igsh=cW9hd3BnYXhxMHo0&utm_source=qr');
    define('FACEBOOK_LINK', 'https://www.facebook.com/laraclima.clima');

    /*
    echo $folderPath . '<br>';
    echo $urlPath . '<br>';
    echo $url . '<br>';
    */

    /*
    echo '<pre>';
    var_dump($_SERVER);
    echo '</pre>';
    */
?>