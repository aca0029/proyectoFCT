<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio de sesión y registro</title>
</head>
<body>
    <center>
        <table height="100%" width="100%">
            <tr>
                <td align="center" valign="middle">
                    <h2>Iniciar sesión</h2>
                    <form action="login.php" method="POST">
                        <label>Email:</label><br>
                        <input type="email" name="email" required><br><br>

                        <label>Contraseña:</label><br>
                        <input type="password" name="password" required><br><br>

                        <input type="submit" value="Entrar">
                    </form>

                    <hr><br>

                    <h2>Registrarse</h2>
                    <form action="registro.php" method="POST">
                        <label>Nombre de usuario:</label><br>
                        <input type="text" name="nombre" required><br><br>

                        <label>Email:</label><br>
                        <input type="email" name="email" required><br><br>

                        <label>Contraseña:</label><br>
                        <input type="password" name="password" required><br><br>

                        <input type="submit" value="Registrarse">
                    </form>
                </td>
            </tr>
        </table>
    </center>
</body>
</html>

