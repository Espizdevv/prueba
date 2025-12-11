<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = htmlspecialchars($_POST["nombre"]);
    $email = htmlspecialchars($_POST["email"]);
    $mensaje = htmlspecialchars($_POST["mensaje"]);
    $fecha = date("Y-m-d H:i:s");

    // Construimos el texto a guardar
    $entrada = "-------------------------\n";
    $entrada .= "Fecha: $fecha\n";
    $entrada .= "Nombre: $nombre\n";
    $entrada .= "Email: $email\n";
    $entrada .= "Mensaje:\n$mensaje\n";
    $entrada .= "-------------------------\n\n";

    // Archivo donde se guardarán los mensajes
    $archivo = "mensajes.txt";

    // Guardar el mensaje
    if (file_put_contents($archivo, $entrada, FILE_APPEND)) {
    header("Location: gracias.html");
    exit();
} else {
    echo "Error al guardar el mensaje.";
}

} else {
    echo "Acceso no permitido.";
}
?>
