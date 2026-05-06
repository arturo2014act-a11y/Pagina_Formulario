<?php 
// 1. Conexión a la base de datos
include("conexion.php"); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Servicios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <header>
        <div class="header-content">
            <img src="imagenes/logo.png" alt="Logo Méndez" class="logo">
        </div>
    </header>

    <div class="container-lista">
        <div class="btn-regresar-container">
            <a href="index.php" class="btn-regresar"><< Regresar</a>
        </div>

        <?php
        // 2. Consulta a la base de datos
        $sql = "SELECT * FROM cotizaciones ORDER BY id DESC";
        $resultado = mysqli_query($conexion, $sql);

        // 3. Verificamos si hay registros para mostrar
        if (mysqli_num_rows($resultado) > 0) {
            while ($fila = mysqli_fetch_assoc($resultado)) {
            ?>
                <div class="servicio-card">
                    <div class="columna-datos">
                        <p><strong>Nombre:</strong> <?php echo $fila['nombre']; ?></p>
                        <p><strong>Email:</strong> <?php echo $fila['email']; ?></p>
                        <p><strong>Celular:</strong> <?php echo $fila['celular']; ?></p>
                        <p><strong>Telefono oficina:</strong> <?php echo $fila['oficina']; ?></p>
                        
                        <a href="eliminar.php?id=<?php echo $fila['id']; ?>" 
                           class="btn-eliminar" 
                           onclick="return confirm('¿Estás seguro de que deseas eliminar este registro?')">
                           ELIMINAR
                        </a>
                    </div>

                    <div class="columna-datos">
                        <p><strong>Direccion origen:</strong> <?php echo $fila['origen']; ?></p>
                        <p><strong>Direccion destino:</strong> <?php echo $fila['destino']; ?></p>
                        <p><strong>Valor aproximado:</strong> $<?php echo number_format($fila['valor']); ?></p>
                        <br>
                        <p><strong>¿Que objetos quiere enviar? :</strong></p>
                        <p class="texto-objetos"><?php echo $fila['objetos']; ?></p>
                    </div>
                </div>
                <hr class="separador">
            <?php 
            } 
        } else {
            // Mensaje que aparece si no hay datos en la BD
            echo "<div style='text-align:center; padding:50px; color:#003366;'>
                    <h2>No hay servicios registrados actualmente.</h2>
                  </div>";
        }
        ?>
    </div>

    <footer>
        <p><strong>Nombre del Alumno:</strong> Alberto Tenreiro</p>
        <p><strong>Materia:</strong> Programación Web</p>
        <p><strong>Grupo:</strong> 7SA</p>
    </footer>

</body>
</html>