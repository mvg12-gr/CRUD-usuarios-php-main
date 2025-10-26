<?php
include("connection.php");
$con = connection();

// Validar campos requeridos
$name = isset($_POST['name']) ? $_POST['name'] : '';
$lastname = isset($_POST['lastname']) ? $_POST['lastname'] : '';
$username = isset($_POST['username']) ? $_POST['username'] : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$email = isset($_POST['email']) ? $_POST['email'] : '';

// Verificar campos obligatorios
if ($name === '' || $lastname === '' || $username === '' || $password === '' || $email === '') {
    die('Error: Todos los campos son obligatorios.');
}

// Preparar la consulta con prepared statement
$stmt = mysqli_prepare($con, "INSERT INTO users (name, lastname, username, password, email) VALUES (?, ?, ?, ?, ?)");

if ($stmt) {
    // Hash de la contraseña
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    
    // Vincular parámetros (más seguro que mysqli_real_escape_string)
    mysqli_stmt_bind_param($stmt, "sssss", 
        $name,
        $lastname,
        $username,
        $password_hash,
        $email
    );
    
    // Ejecutar la consulta
    $success = mysqli_stmt_execute($stmt);
    
    if($success) {
        Header("Location: index.php");
        exit();
    } else {
        die("Error al insertar: " . mysqli_stmt_error($stmt));
    }
    
    mysqli_stmt_close($stmt);
} else {
    die("Error en la preparación de la consulta: " . mysqli_error($con));
}

?>