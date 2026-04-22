<?php
// Datos de conexión a XAMMP
$servidor = "localhost";
$usuario  = "root";
$password = "";
$base_datos = "nombre_de_tu_base_de_datos"; // CAMBIA ESTO

// Conexión
$conexion = mysqli_connect($servidor, $usuario, $password, $base_datos);

// Verificar si la conexión falló
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Recibir los datos del formulario (usando los 'name' del HTML)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre  = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $correo  = mysqli_real_escape_string($conexion, $_POST['correo']);
    $mensaje = mysqli_real_escape_string($conexion, $_POST['mensaje']);

    // Preparar la consulta SQL
    $sql = "INSERT INTO contactos (nombre, correo, mensaje) VALUES ('$nombre', '$correo', '$mensaje')";

    // Ejecutar y verificar
    if (mysqli_query($conexion, $sql)) {
        echo "<script>
                alert('¡Mensaje enviado con éxito!');
                window.location.href='tu_pagina_principal.php'; 
              </script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conexion);
    }
}

// Cerrar conexión
mysqli_close($conexion);
?>