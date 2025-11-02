<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    echo "<script>alert('Registro exitoso para $nombre con email $email');</script>";
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechWorld - Registro</title>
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
            <h2>📝 Regístrate en TechWorld</h2>
            <form method="post">
                <input type="text" name="nombre" placeholder="Nombre" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="submit" value="Registrar">
            </form>
        </div>
    </main>
    <footer>
        <p>&copy; 2025 TechWorld. Todos los derechos reservados.</p>
    </footer>
</body>

</html>