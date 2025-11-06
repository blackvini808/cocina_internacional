<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matricula = $_POST["matricula"];
    $nombre = $_POST["nombre_usuario"];
    $correo = $_POST["correo"];
    $carrera = $_POST["carrera"];
    $password = $_POST["contrasena"];

    // Cifrar contraseña
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insertar usuario en la tabla
    $stmt = $conexion->prepare("INSERT INTO usuario (matricula, nombre_usuario, correo, carrera, contrasena) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $matricula, $nombre, $correo, $carrera, $password_hash);

    if ($stmt->execute()) {
        echo "✅ Registro exitoso, $nombre.";
        echo "<script>
            setTimeout(function() {
                window.location.href = 'index.php';
            }, 3000);
        </script>";
    } else {
        echo "❌ Error en el registro: " . $stmt->error;
        echo "<script>
            setTimeout(function() {
                window.location.href = '../html/register.html';
            }, 3000);
        </script>";
    }

    $stmt->close();
    $conexion->close();
}
?>
