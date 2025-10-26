<?php
include("connection.php");
$con = connection();

// Validar campos requeridos
$id = isset($_POST["id"]) ? $_POST["id"] : '';
$name = isset($_POST['name']) ? $_POST['name'] : '';
$lastname = isset($_POST['lastname']) ? $_POST['lastname'] : '';
$username = isset($_POST['username']) ? $_POST['username'] : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$email = isset($_POST['email']) ? $_POST['email'] : '';

// Verificar campos obligatorios
if ($id === '' || $name === '' || $lastname === '' || $username === '' || $email === '') {
    die('Error: Todos los campos son obligatorios excepto la contraseña.');
}

// Preparar la consulta
if ($password !== '') {
    // Si se proporciona contraseña, actualizarla también
    $stmt = mysqli_prepare($con, "UPDATE users SET name=?, lastname=?, username=?, password=?, email=? WHERE id=?");
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    mysqli_stmt_bind_param($stmt, "sssssi", $name, $lastname, $username, $password_hash, $email, $id);
} else {
    // Si no hay contraseña, no actualizar ese campo
    $stmt = mysqli_prepare($con, "UPDATE users SET name=?, lastname=?, username=?, email=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssssi", $name, $lastname, $username, $email, $id);
}

if ($stmt) {
    $success = mysqli_stmt_execute($stmt);
    
    if($success) {
        Header("Location: index.php");
        exit();
    } else {
        die("Error al actualizar: " . mysqli_stmt_error($stmt));
    }
    
    mysqli_stmt_close($stmt);
} else {
    die("Error en la preparación de la consulta: " . mysqli_error($con));
}

?>