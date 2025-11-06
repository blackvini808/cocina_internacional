<?php
session_start();
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = $_POST["correo"];
    $password = $_POST["contrasena"];

    // Buscar usuario por correo
    $stmt = $conexion->prepare("SELECT matricula, nombre_usuario, contrasena FROM usuario WHERE correo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();

        // Verificar contraseña
        if (password_verify($password, $usuario["contrasena"])) {
            $_SESSION["matricula"] = $usuario["matricula"];
            $_SESSION["nombre_usuario"] = $usuario["nombre_usuario"];

            // Mostrar mensaje y redirigir
            echo "✅ Bienvenido, {$usuario['nombre_usuario']}!";
            echo "<script>
                setTimeout(function() {
                    window.location.href = 'index.php';
                }, 3000);
            </script>";
        } else {
            echo "❌ Contraseña incorrecta.";
            echo "<script>
                setTimeout(function() {
                    window.location.href = '../html/login.html';
                }, 3000);
            </script>";
        }
    } else {
        echo "❌ No existe un usuario con ese correo.";
        echo "<script>
            setTimeout(function() {
                window.location.href = '../html/login.html';
            }, 3000);
        </script>";
    }

    $stmt->close();
    $conexion->close();
}
?>
