<?php
include("conexion.php");

// Selecciona todos los usuarios existentes
$sql = "SELECT CODUSU, CLVUSU FROM USUARIO";
$resultado = $conexion->query($sql);

while($row = $resultado->fetch_assoc()) {
    $codigo = $row['CODUSU'];
    $clave = $row['CLVUSU']; // la contraseña en texto plano que ya existe

    // Crear hash de la contraseña actual
    $hash = password_hash($clave, PASSWORD_DEFAULT);

    // Actualizar la contraseña en la base de datos con el hash
    $update = "UPDATE USUARIO SET CLVUSU='$hash' WHERE CODUSU='$codigo'";
    $conexion->query($update);
}

echo "Contraseñas actualizadas a hash exitosamente.";
?>