<?php
// 1. Conectamos a la base de datos
include("conexion.php");

// 2. Verificamos que el ID llegue por la URL (desde el botón rojo)
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 3. Preparamos la sentencia SQL para borrar
    $sql = "DELETE FROM cotizaciones WHERE id = $id";

    // 4. Ejecutamos la instrucción
    if (mysqli_query($conexion, $sql)) {
        // --- AQUÍ ESTÁ LA SOLUCIÓN AL NOT FOUND ---
        // Usamos una ruta relativa simple. 
        // Asegúrate de que el archivo de la lista se llame exactamente 'ver_servicios.php'
        header("Location: ver_servicios.php");
        exit(); 
    } else {
        // Si hay un error de SQL, lo mostramos para depurar
        echo "Error al eliminar: " . mysqli_error($conexion);
    }
} else {
    // Si alguien entra a eliminar.php sin un ID, lo mandamos de regreso
    header("Location: ver_servicios.php");
    exit();
}
?>