<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <header>
        <div class="header-content">
            <img src="imagenes/logo.png" alt="Logo" class="logo">
        </div>
    </header>

    <div class="container-form">
        <div class="btn-regresar-container">
            <a href="index.php" class="btn-regresar"><< Regresar</a>
        </div>

        <div class="form-header">
            <h3>Por favor llene el siguiente formulario</h3>
            <label class="label-requerido">Campos requeridos (*)</label>
        </div>

        <form action="guardar_datos.php" method="POST">
            <div class="row">
                <input type="text" name="nombre" placeholder="* Nombre Completo" required>
                <input type="email" name="email" placeholder="* Email" required>
            </div>
            <div class="row">
                <input type="text" name="celular" placeholder="* Celular" required>
                <input type="text" name="oficina" placeholder="* Telefono de oficina">
            </div>

            <div class="section-title">
                <h4>DATOS DE LA MERCANCÍA QUE DESEAS ENVIAR</h4>
            </div>

            <label class="instruccion">* Especifica si el envío es para algún municipio en particular dentro o fuera de la ciudad</label>

            <div class="row">
                <input type="text" name="origen" placeholder="* Direccion de origen" required>
                <input type="text" name="destino" placeholder="* Dirección Destino" required>
            </div>

            <textarea name="objetos" class="input-grande" placeholder="¿ Que tipo de objetos quieres enviar ?"></textarea>

            <div class="valor-container ancho-valor">
                <label class="moneda">$</label>
                <input type="number" name="valor" placeholder="Valor aproximado de toda la mercancía"> 
                <label class="moneda">.00 M/N</label>
            </div>

            <button type="submit" class="btn-guardar">Guardar</button>
        </form>
    </div>

    <footer>
        <p><strong>Nombre del Alumno:</strong> Alberto Tenreiro</p>
        <p><strong>Materia:</strong> Programación Web</p>
        <p><strong>Grupo:</strong> 7SA</p>
    </footer>

</body>
</html>