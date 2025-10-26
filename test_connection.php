<?php
include("connection.php");

try {
    $con = connection();
    echo "<h2>Estado de la Conexión</h2>";
    echo "<p style='color: green;'>✅ Conexión exitosa a la base de datos</p>";
    echo "<h3>Detalles:</h3>";
    echo "<ul>";
    echo "<li>Servidor: " . mysqli_get_host_info($con) . "</li>";
    echo "<li>Versión del servidor: " . mysqli_get_server_info($con) . "</li>";
    echo "<li>Base de datos actual: " . mysqli_select_db($con, 'users_crud_php') . "</li>";
    
    // Probar consulta
    $result = mysqli_query($con, "SHOW TABLES");
    echo "<li>Tablas en la base de datos:</li>";
    echo "<ul>";
    while ($row = mysqli_fetch_row($result)) {
        echo "<li>" . $row[0] . "</li>";
    }
    echo "</ul>";
    echo "</ul>";
    
} catch (Exception $e) {
    echo "<h2>Error de Conexión</h2>";
    echo "<p style='color: red;'>❌ " . $e->getMessage() . "</p>";
}
?>