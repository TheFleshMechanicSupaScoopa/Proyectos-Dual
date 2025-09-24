<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../css/index.css">
        
</head>

<body> 

    <div class="login-container">

        <h2>DEO</h2>

        <form action="../config/Iniciodesesion.php" method="POST">

            <label for="usuario">Usuario</label>
            <input type="text" id="usuario" name="usuario" placeholder="Ingrese su usuario">

            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="Ingrese su CURP">

            <button type="submit">Continuar</button>

        </form>

        <div class="footer">

            © 2025 DEO. Todos los derechos reservados.

        </div>

    </div>

</body>