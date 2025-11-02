<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Página PHP Didáctica</title>

    <style>
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #e3f2fd, #e8f5e9);
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .contenedor {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.2);
            padding: 30px 50px;
            width: 400px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .contenedor:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.3);
        }

        h1 {
            color: #1565c0;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        label {
            text-align: left;
            font-weight: bold;
            color: #444;
        }

        input[type="text"],
        input[type="number"] {
            padding: 10px;
            border: 1px solid #bbb;
            border-radius: 8px;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.3s ease;
        }

        input:focus {
            border-color: #1976d2;
        }

        input[type="submit"] {
            background-color: #1565c0;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #0d47a1;
        }

        .resultado {
            margin-top: 25px;
            background-color: #e3f2fd;
            border-left: 5px solid #1976d2;
            padding: 15px;
            border-radius: 10px;
            text-align: left;
        }

        .resultado strong {
            color: #1565c0;
        }

        footer {
            margin-top: 15px;
            font-size: 0.9rem;
            color: #666;
        }
    </style>
</head>
<body>

<div class="contenedor">
    <h1>💻 Mis Datos en PHP</h1>

    <form method="POST" action="">
        <label>Escribe Nombre:</label>
        <input type="text" name="nombre" placeholder="Ingrese su nombre" required>

        <label>Apellidos:</label>
        <input type="text" name="apellidos" placeholder="Ingrese sus apellidos" required>

        <label>Edad:</label>
        <input type="number" name="edad" min="1" max="120" required>

        <label>Estatura (m):</label>
        <input type="text" name="mide" placeholder="Ejemplo: 1.75" required>

        <input type="submit" value="Mostrar mis datos">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nombre = $_POST['nombre'];
        $apellidos = $_POST['apellidos'];
        $edad = $_POST['edad'];
        $mide = $_POST['mide'];

        echo "<div class='resultado'>";
        echo "<p><strong>Resultado:</strong></p>";
        echo "<p>Mis datos son: <strong>$nombre $apellidos</strong>.</p>";
        echo "<p>Mi edad es <strong>$edad años</strong> y mido <strong>$mide m</strong>.</p>";
        echo "</div>";
    }
    ?>

    <footer>📘 Ejemplo didáctico de variables y formulario en PHP</footer>
</div>

</body>
</html>
