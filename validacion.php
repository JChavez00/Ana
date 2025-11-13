<?php
include("conexion.php");

$codigo = $_POST['codusu'];
$clave = $_POST['clvusu'];

// Buscar al usuario solo por código
$sql = "SELECT * FROM USUARIO WHERE CODUSU = '$codigo'";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    $row = $resultado->fetch_assoc();
    $hash = $row['CLVUSU']; // la contraseña en hash
    $rol = $row['ROLUSU'];

    // Verificar la contraseña ingresada contra el hash
    if (password_verify($clave, $hash)) {
        if ($rol == "Administrador") {
            header("Location: admin.php");
            exit();
        } else {
            header("Location: empleado.php");
            exit();
        }
    } else {
        header("Location: index.php?error=1&u=$codigo");
        exit();
    }
} else {
    header("Location: index.php?error=1&u=$codigo");
    exit();
}
?>