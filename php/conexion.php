<?php
$servidor = "fdb1034.awardspace.net";
$usuario = "4667271_usuarioboreal";
$password = "g/kGlQuF7#jBq_Ys";
$bd = "4667271_usuarioboreal";

$conexion = new mysqli($servidor, $usuario, $password, $bd);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>
