<?php
session_start();

if (empty($_SESSION['admin_crud'])) {
    header("Location: acceso.php");
    exit;
}

require_once __DIR__ . '/../php/conexion.php';

if (empty($_SESSION['csrf_crud'])) {
    $_SESSION['csrf_crud'] = bin2hex(random_bytes(32));
}

function e($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

$error = "";

// REGISTRAR, MODIFICAR Y ELIMINAR
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!hash_equals($_SESSION['csrf_crud'], $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit("Solicitud no válida");
    }

    $accion = $_POST["accion"] ?? "";
    $id = (int)($_POST["id"] ?? 0);

    // ELIMINAR
    if ($accion === "eliminar" && $id > 0) {

        $sql = $conexion->prepare(
            "DELETE FROM animes WHERE id_anime = ?"
        );

        $sql->bind_param("i", $id);
        $sql->execute();

        header("Location: crud.php");
        exit;
    }

    if (in_array($accion, ["registrar", "modificar"], true)) {

        $titulo = trim($_POST["titulo"] ?? "");
        $genero = trim($_POST["genero"] ?? "");
        $descripcion = trim($_POST["descripcion"] ?? "");

        $episodios = filter_var(
            $_POST["episodios"] ?? "",
            FILTER_VALIDATE_INT
        );

        $estado = $_POST["estado"] ?? "";

        if (
            $titulo === "" ||
            $genero === "" ||
            mb_strlen($titulo) > 150 ||
            mb_strlen($genero) > 100 ||
            $episodios === false ||
            $episodios < 0 ||
            $episodios > 4294967295 ||
            !in_array($estado, ["En emisión", "Finalizado"], true) ||
            ($accion === "modificar" && $id <= 0)
        ) {

            $error = "Completa correctamente los campos.";

        } else {

            // REGISTRAR
            if ($accion === "registrar") {

                $sql = $conexion->prepare(
                    "INSERT INTO animes
                    (titulo, genero, descripcion, episodios, estado)
                    VALUES (?, ?, ?, ?, ?)"
                );

                $sql->bind_param(
                    "sssis",
                    $titulo,
                    $genero,
                    $descripcion,
                    $episodios,
                    $estado
                );

            } else {

                // MODIFICAR
                $sql = $conexion->prepare(
                    "UPDATE animes SET
                    titulo = ?,
                    genero = ?,
                    descripcion = ?,
                    episodios = ?,
                    estado = ?
                    WHERE id_anime = ?"
                );

                $sql->bind_param(
                    "sssisi",
                    $titulo,
                    $genero,
                    $descripcion,
                    $episodios,
                    $estado,
                    $id
                );
            }

            $sql->execute();

            header("Location: crud.php");
            exit;
        }
    }
}

// OBTENER ANIME PARA EDITAR
$editar = null;

if (isset($_GET["editar"])) {

    $id = (int)$_GET["editar"];

    $sql = $conexion->prepare(
        "SELECT * FROM animes WHERE id_anime = ?"
    );

    $sql->bind_param("i", $id);
    $sql->execute();

    $editar = $sql->get_result()->fetch_assoc();
}

// LISTAR ANIMES
$resultado = $conexion->query(
    "SELECT * FROM animes ORDER BY id_anime ASC"
);
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Administración | AnimeWorld</title>

    <link rel="stylesheet" href="../css/crud.css">

    <script src="../javascrip/crud.js" defer></script>

</head>

<body>

<header>

    <h1>AnimeWorld</h1>

    <p>Panel administrativo de animes</p>

    <a class="boton" href="../trabajo.php">
        Volver a AnimeWorld
    </a>

    <a class="boton" href="acceso.php?salir=1">
        Cerrar sesión administrativa
    </a>

</header>

<main class="contenedor">

    <section class="panel">

        <h2>
            <?= $editar ? "Modificar anime" : "Registrar anime" ?>
        </h2>

        <p class="error"><?= e($error) ?></p>

        <form method="POST">

            <input type="hidden"
                   name="csrf"
                   value="<?= e($_SESSION['csrf_crud']) ?>">

            <input type="hidden"
                   name="accion"
                   value="<?= $editar ? 'modificar' : 'registrar' ?>">

            <input type="hidden"
                   name="id"
                   value="<?= e($editar['id_anime'] ?? '') ?>">

            <label>Título del anime</label>

            <input type="text"
                   name="titulo"
                   placeholder="Nombre del anime"
                   maxlength="150"
                   value="<?= e($editar['titulo'] ?? '') ?>"
                   required>

            <label>Género</label>

            <input type="text"
                   name="genero"
                   placeholder="Género del anime"
                   maxlength="100"
                   value="<?= e($editar['genero'] ?? '') ?>"
                   required>

            <label>Descripción</label>

            <textarea name="descripcion"
                      placeholder="Descripción del anime"><?= e($editar['descripcion'] ?? '') ?></textarea>

            <label>Número de episodios</label>

            <input type="number"
                   name="episodios"
                   min="0"
                   max="4294967295"
                   value="<?= e($editar['episodios'] ?? 0) ?>"
                   required>

            <label>Estado</label>

            <select name="estado">

                <option value="En emisión"
                    <?= ($editar['estado'] ?? '') === 'En emisión'
                        ? 'selected' : '' ?>>
                    En emisión
                </option>

                <option value="Finalizado"
                    <?= ($editar['estado'] ?? '') === 'Finalizado'
                        ? 'selected' : '' ?>>
                    Finalizado
                </option>

            </select>

            <button type="submit">

                <?= $editar ? "Guardar cambios" : "Registrar anime" ?>

            </button>

            <?php if ($editar): ?>

                <a class="boton" href="crud.php">
                    Cancelar
                </a>

            <?php endif; ?>

        </form>

    </section>

    <section class="panel">

        <h2>Animes registrados</h2>

        <p>Total de animes: <?= $resultado->num_rows ?></p>

        <input type="text"
               id="buscar"
               placeholder="Buscar anime...">

        <div class="tabla">

            <table id="tablaAnimes">

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Género</th>
                        <th>Descripción</th>
                        <th>Episodios</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>

                </thead>

                <tbody>

                <?php while ($fila = $resultado->fetch_assoc()): ?>

                    <tr>

                        <td><?= e($fila["id_anime"]) ?></td>

                        <td><?= e($fila["titulo"]) ?></td>

                        <td><?= e($fila["genero"]) ?></td>

                        <td><?= e($fila["descripcion"]) ?></td>

                        <td><?= e($fila["episodios"]) ?></td>

                        <td><?= e($fila["estado"]) ?></td>

                        <td>

                            <div class="acciones">

                                <a class="boton editar"
                                   href="?editar=<?= (int)$fila['id_anime'] ?>">
                                    Editar
                                </a>

                                <form method="POST"
                                      class="form-eliminar">

                                    <input type="hidden"
                                           name="csrf"
                                           value="<?= e($_SESSION['csrf_crud']) ?>">

                                    <input type="hidden"
                                           name="accion"
                                           value="eliminar">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int)$fila['id_anime'] ?>">

                                    <button type="submit"
                                            class="eliminar">
                                        Eliminar
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

</body>

</html>