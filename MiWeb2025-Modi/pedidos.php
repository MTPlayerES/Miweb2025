<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $categoria = $_POST['categoria'];
    $cantidad = $_POST['cantidad'];
    echo "<script>alert('Pedido registrado: $cantidad unidades de $categoria');</script>";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechWorld - Pedidos</title>
    <link rel="stylesheet" href="demo1.css">
</head>
<body>
    <header>
        <h1>🌐 TechWorld - Innovación Digital</h1>
        <nav>
            <ul>
                <li><a href="index.html">Inicio</a></li>
                <li><a href="quienes_somos.php">¿Quiénes somos?</a></li>
                <li><a href="vision.php">Visión</a></li>
                <li><a href="mision.php">Misión</a></li>
                <li><a href="ventas.php">Ventas</a></li>
                <li><a href="pedidos.php">Pedidos</a></li>
                <li><a href="registro.php" class="highlight">Registro</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <div class="card fade-in">
            <h2>🛒 Realiza tu Pedido</h2>
            <form action="https://formsubmit.co/moisesflorespinto22@gmail.com" method="POST">
                <select name="categoria" required>
                    <option value="">Selecciona Categoría</option>
                    <option value="Tecnología">Tecnología</option>
                    <option value="Herramientas Digitales">Herramientas Digitales</option>
                    <option value="Mundo Virtual">Mundo Virtual</option>
                </select>
                <input type="number" name="cantidad" placeholder="Cantidad" min="1" required>
                <input type="hidden" name="_subject" value="🛍️ Nuevo Pedido desde TechWorld">
                <input type="hidden" name="_captcha" value="false">
                <input type="hidden" name="_next" value="https://tu-sitio-publico.com/gracias.html">
                <input type="submit" value="Pedir">
            </form>
        </div>
    </main>
    <footer>
        <p>&copy; 2025 TechWorld. Todos los derechos reservados.</p>
    </footer>
</body>
</html>