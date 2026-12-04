<?php
session_start();

$usuarioAdmin = 'elias4552';

$rutaHash = PHP_OS_FAMILY === 'Windows'
    ? 'C:/xampp/animeworld_admin.hash'
    : '/var/www/secrets/admin.hash';

$error = '';

// Cerrar sesion
if (isset($_GET['salir'])) {
    session_unset();
    session_destroy();
    header('Location: acceso.php');
    exit;
}

// Verificar sesion existente
if (!empty($_SESSION['admin_crud'])) {
    header('Location: crud.php');
    exit;
}

// Procesar inicio de sesion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!is_readable($rutaHash)) {
        $error = 'No se encontro la configuracion del administrador.';
    } else {

        $hash = trim(file_get_contents($rutaHash));

        if (
            $usuario === $usuarioAdmin &&
            password_verify($password, $hash)
        ) {
            session_regenerate_id(true);

            $_SESSION['admin_crud'] = true;

            header('Location: crud.php');
            exit;

        } else {
            $error = 'Usuario o contraseña incorrectos.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Administrador | AnimeWorld</title>

    <link rel="stylesheet" href="../css/acceso.css">
</head>

<body>

    <main class="login-container">

        <div class="login-box">

            <h1>AnimeWorld</h1>

            <h2>Panel de Administración</h2>

            <p>Ingresa tus credenciales</p>

            <?php if ($error !== ''): ?>

                <div class="error">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>

            <?php endif; ?>

            <form method="POST" action="acceso.php">

                <label for="usuario">Usuario</label>

                <input
                    type="text"
                    id="usuario"
                    name="usuario"
                    placeholder="Ingresa tu usuario"
                    autocomplete="username"
                    required
                >

                <label for="password">Contraseña</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Ingresa tu contraseña"
                    autocomplete="current-password"
                    required
                >

                <button type="submit">
                    Iniciar sesión
                </button>

            </form>

            <a href="../trabajo.php">
                Volver a AnimeWorld
            </a>

        </div>

    </main>

</body>
</html>