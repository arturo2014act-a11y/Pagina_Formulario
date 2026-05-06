<?php
include("conexion.php");

$nombre  = $_POST['nombre'];
$email   = $_POST['email'];
$celular = $_POST['celular'];
$oficina = $_POST['oficina'];
$origen  = $_POST['origen'];
$destino = $_POST['destino'];
$objetos = $_POST['objetos'];
$valor   = $_POST['valor'];


$sql = "INSERT INTO cotizaciones (nombre, email, celular, oficina, origen, destino, objetos, valor) 
        VALUES ('$nombre', '$email', '$celular', '$oficina', '$origen', '$destino', '$objetos', '$valor')";

if (mysqli_query($conexion, $sql)) {
    echo "<script>
            alert('Datos guardados correctamente');
            window.location.href='index.php';
          </script>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conexion);
}

mysqli_close($conexion);
?>