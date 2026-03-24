<?php

$nombre = filter_var($_POST['nombre'], FILTER_SANITIZE_STRING);
$email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
$servicio = filter_var($_POST['servicio'], FILTER_SANITIZE_STRING);
$mensaje = filter_var($_POST['mensaje'], FILTER_SANITIZE_STRING);

try {
    $destino  = 'contacto@laraclima.cl';
    $asunto = 'Solicita cotizacion: '.$servicio;
    $cuerpo ='
    <html>
        <head>
            <title>'.$asunto.'</title>
        </head>
        <body>
            <h1>Email de: '.$nombre.'</h1>
            <p>'.$mensaje.'</p>
        </body>
    </html>
    ';

    //para el envío en formato HTML
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=utf-8\r\n";

    //dirección del remitente
    $headers .= "From: $nombre <$email>\r\n";

    //ruta del mensaje desde origen a destino
    $headers .= "Return-path: $destino\r\n";

    if(!mail($destino, $asunto, $cuerpo, $headers)){
        throw new Exception("No se pudo enviar correo");
    }

    // Mostrar mensaje de agradecimiento
    
    echo "
        <style>
            .message-container {
            font-family: 'Segoe UI', sans-serif;
            background-color: #eafaf1;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #2f855a;
            }

            .message-box {
            text-align: center;
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            }

            h1 {
            margin-bottom: 10px;
            }

            p {
            font-size: 18px;
            }

            .message-button {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background: #38a169;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            }

            .message-button:hover {
            background: #2f855a;
            }
        </style>
        <div class='message-container'>
            <div class='message-box'>
                <h1>¡Gracias por tu mensaje, $nombre!</h1>
                <p>Nos pondremos en contacto contigo lo antes posible.</p>
                <a class='message-button' href='".URL_PATH."/page/home'>Volver al inicio</a>
            </div>
        </div>
    "; 

} catch (Exception $e) {
    echo "
    <style>
        .message-container {
        font-family: 'Segoe UI', sans-serif;
        background-color: #eafaf1;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        color:rgb(133, 57, 47);
        }

        .message-box {
        text-align: center;
        background: #fff;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
        margin-bottom: 10px;
        }

        p {
        font-size: 18px;
        }

        .message-button {
        display: inline-block;
        margin-top: 20px;
        text-decoration: none;
        background:rgb(161, 56, 56);
        color: white;
        padding: 10px 20px;
        border-radius: 6px;
        }

        .message-button:hover {
        background:rgb(133, 47, 51);
        }
    </style>
    </head>
    
    <div class='message-container'>
        <div class='message-box'>
            <h1>$nombre! Hemos tenido un problema al enviar tu solicitud de cotización</h1>
            <p>Por favor trata nuevamente.</p>
            <a class='message-button' href='".URL_PATH."/page/quote'>Volver atrás</a>
        </div>
    </div>
    ";
}

