<?php
session_start();

if (isset($_GET['salir'])) {
    unset($_SESSION['admin_crud']);
    unset($_SESSION['csrf_crud']);
    header("Location: acceso.php");
    exit;
}

if (!empty($_SESSION['admin_crud'])) {
    header("Location: crud.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $usuario = $_POST["usuario"] ?? "";
    $clave = $_POST["clave"] ?? "";

    $archivo = "C:/xampp/animeworld_admin.hash";

    $hash = is_readable($archivo)
        ? trim(file_get_contents($archivo))
        : "";

    if (
        $usuario === "elias4552" &&
        $hash &&
        password_verify($clave, $hash)
    ) {

        session_regenerate_id(true);

        $_SESSION["admin_crud"] = true;

        header("Location: crud.php");
        exit;

    } else {

        $error = "Usuario o contraseña incorrectos";
        sleep(2);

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

    <form method="POST">

        <h1>AnimeWorld</h1>

        <h2>Acceso administrativo</h2>

        <input type="text"
               name="usuario"
               placeholder="Usuario"
               required>

        <input type="password"
               name="clave"
               placeholder="Contraseña"
               required>

        <button type="submit">
            Iniciar sesión
        </button>

        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>

        <a href="../trabajo.php">
            Volver a AnimeWorld
        </a>

    </form>

</body>
</html>