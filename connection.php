<?php
// Activar la visualización de errores de PHP
error_reporting(E_ALL);
ini_set('display_errors', 1);

function connection(){
    $host = "localhost";
    $user = "root";
    $pass = "";
    $bd = "users_crud_php";

    // Intentar la conexión y manejar errores
    try {
        $connect = mysqli_connect($host, $user, $pass);
        
        if (!$connect) {
            die("Error de conexión: " . mysqli_connect_error());
        }

        // Intentar seleccionar la base de datos
        if (!mysqli_select_db($connect, $bd)) {
            die("Error: No se pudo seleccionar la base de datos '$bd'. " . mysqli_error($connect));
        }

        return $connect;
    } catch (Exception $e) {
        die("Error crítico: " . $e->getMessage());
    }
}

?>