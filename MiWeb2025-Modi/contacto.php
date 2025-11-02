<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Pedidos</title>
    <style>
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #c5e1f8, #e3f2fd);
            color: #333;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }

        h1 {
            color: #0d47a1;
            margin-bottom: 10px;
        }

        p {
            color: #555;
            text-align: center;
            margin-bottom: 20px;
        }

        form {
            background-color: white;
            padding: 25px;
            border-radius: 15px;
            width: 350px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
            color: #1565c0;
        }

        input[type="text"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #90caf9;
            border-radius: 6px;
            outline: none;
            transition: all 0.3s;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        select:focus,
        textarea:focus {
            border-color: #0d47a1;
            box-shadow: 0 0 5px #64b5f6;
        }

        input[type="submit"] {
            background-color: #1976d2;
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 6px;
            margin-top: 15px;
            cursor: pointer;
            font-size: 15px;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #0d47a1;
        }

        /* ======== MENSAJE ======== */
        .mensaje {
            background-color: #e3f2fd;
            padding: 15px;
            margin-top: 25px;
            border-radius: 8px;
            width: 350px;
            text-align: center;
            color: #0d47a1;
            font-weight: bold;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>

    <h1>🛒 Formulario de Pedidos</h1>
    <p>Completa tus datos y selecciona el grupo de productos que deseas solicitar.<br>
    Al enviar el formulario, recibirás confirmación en tu correo.</p>

    <form action="https://formsubmit.co/eftool280473@gmail.com" method="POST">
        <label>Nombre del cliente:</label>
        <input type="text" name="nombre" placeholder="Ejemplo: Ana Torres" required>

        <label>Correo electrónico:</label>
        <input type="text" name="correo" placeholder="Ejemplo: ana@email.com" required>

        <label>Teléfono de contacto:</label>
        <input type="text" name="telefono" placeholder="Ejemplo: 987654321" required>

        <label>Grupo de casos (categoría de producto):</label>
        <select name="grupo" required>
            <option value="">Seleccione un grupo</option>
            <option value="Tecnología">🖥️ Tecnología</option>
            <option value="Papelería">📚 Papelería</option>
            <option value="Limpieza">🧽 Limpieza</option>
            <option value="Alimentos">🍎 Alimentos</option>
            <option value="Ropa">👕 Ropa</option>
        </select>

        <label>Producto o servicio solicitado:</label>
        <input type="text" name="producto" placeholder="Ejemplo: Laptop HP" required>

        <label>Cantidad:</label>
        <input type="number" name="cantidad" min="1" required>

        <label>Observaciones (opcional):</label>
        <textarea name="detalle" rows="3" placeholder="Especifique detalles adicionales..."></textarea>

        <input type="hidden" name="_subject" value="🛍️ Nuevo Pedido desde la Web">
        <input type="hidden" name="_captcha" value="false">
        <input type="hidden" name="_next" value="https://tu-pagina-gracias.html">

        <input type="submit" value="📩 Enviar Pedido">
    </form>

    <div class="mensaje">
        💡 Este formulario enviará los datos directamente al correo:  
        <strong>eftool280473@gmail.com</strong>
    </div>

</body>
</html>
