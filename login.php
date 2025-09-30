<?php
function getPDO(): PDO {
    $host = '127.0.0.1';
    $db   = 'fct_daw';
    $user = 'root';
    $pass = '';
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        return new PDO($dsn, $user, $pass, $options);
    } catch (PDOException $e) {
        die('Error de conexión: ' . $e->getMessage());
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!empty($_POST['email']) && !empty($_POST['password'])) {
        $pdo = getPDO();
        $email = htmlspecialchars(trim($_POST['email']));
        $password = trim($_POST['password']);

        $stmt = $pdo->prepare("SELECT nombre, contrasena FROM usuarios WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && hash_equals($user['contrasena'], hash('sha256', $password))) {
            echo "<!DOCTYPE html>
            <html lang='es'>
            <head>
                <meta charset='UTF-8'>
                <title>Comunidad Privada</title>
            </head>
            <body>
                <h1>Bienvenido a tu comunidad privada, " . htmlspecialchars($user['nombre']) . "</h1>
                <p>Esperamos que te sientas a gusto y que entre todos mantengamos un buen ambiente.</p>
                </body>
            </html>";
        } else {
            echo "Email o contraseña incorrectos.";
        }
    } else {
        echo "Por favor, completa todos los campos.";
    }
}
?>

