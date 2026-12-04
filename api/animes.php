<?php

header('Content-Type: application/json; charset=utf-8');

// Respuestas JSON
function responder($datos, $codigo = 200) {
    http_response_code($codigo);

    echo json_encode(
        $datos,
        JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
    );

    exit;
}

// Token compatible con Windows y Docker
$rutaToken = PHP_OS_FAMILY === 'Windows'
    ? 'C:/xampp/animeworld_api.token'
    : '/var/www/secrets/api.token';

if (!is_readable($rutaToken)) {
    responder(['error' => 'Token no configurado'], 500);
}

$tokenValido = trim(file_get_contents($rutaToken));

$autorizacion = $_SERVER['HTTP_AUTHORIZATION']
    ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
    ?? '';

if (
    $tokenValido === '' ||
    !hash_equals('Bearer ' . $tokenValido, $autorizacion)
) {
    responder(['error' => 'No autorizado'], 401);
}

// Conexion a la base de datos
require_once __DIR__ . '/../php/conexion.php';

// Compatibilidad con ambas variables de conexion
$db = $conexion ?? $conn ?? null;

if (!($db instanceof mysqli)) {
    responder(['error' => 'Conexion no disponible'], 500);
}

// Metodo HTTP
$metodo = $_SERVER['REQUEST_METHOD'];

// ID del anime
$id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if (isset($_GET['id']) && !$id) {
    responder(['error' => 'ID invalido'], 400);
}

// Validar datos recibidos
function validarDatos() {

    $datos = json_decode(
        file_get_contents('php://input'),
        true
    );

    if (!is_array($datos)) {
        responder(['error' => 'JSON invalido'], 400);
    }

    $titulo = trim($datos['titulo'] ?? '');
    $genero = trim($datos['genero'] ?? '');
    $descripcion = trim($datos['descripcion'] ?? '');

    $episodios = filter_var(
        $datos['episodios'] ?? 0,
        FILTER_VALIDATE_INT
    );

    $estado = $datos['estado'] ?? 'En emisión';

    if ($titulo === '' || $genero === '') {
        responder([
            'error' => 'Titulo y genero son obligatorios'
        ], 400);
    }

    if (mb_strlen($titulo) > 150 ||
        mb_strlen($genero) > 100) {
        responder(['error' => 'Texto demasiado largo'], 400);
    }

    if ($episodios === false || $episodios < 0) {
        responder(['error' => 'Episodios invalidos'], 400);
    }

    if (!in_array($estado, ['En emisión', 'Finalizado'], true)) {
        responder(['error' => 'Estado invalido'], 400);
    }

    return [
        $titulo,
        $genero,
        $descripcion,
        $episodios,
        $estado
    ];
}

try {

    switch ($metodo) {

        // =====================================
        // GET: CONSULTAR ANIMES
        // =====================================

        case 'GET':

            if ($id) {

                $stmt = $db->prepare(
                    "SELECT * FROM animes WHERE id_anime = ?"
                );

                $stmt->bind_param("i", $id);
                $stmt->execute();

                $anime = $stmt->get_result()->fetch_assoc();

                if (!$anime) {
                    responder([
                        'error' => 'Anime no encontrado'
                    ], 404);
                }

                responder($anime);

            } else {

                $resultado = $db->query(
                    "SELECT * FROM animes ORDER BY id_anime"
                );

                $animes = [];

                while ($fila = $resultado->fetch_assoc()) {
                    $animes[] = $fila;
                }

                responder($animes);
            }

            break;

        // =====================================
        // POST: REGISTRAR ANIME
        // =====================================

        case 'POST':

            [
                $titulo,
                $genero,
                $descripcion,
                $episodios,
                $estado
            ] = validarDatos();

            $stmt = $db->prepare(
                "INSERT INTO animes
                (titulo, genero, descripcion, episodios, estado)
                VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssis",
                $titulo,
                $genero,
                $descripcion,
                $episodios,
                $estado
            );

            $stmt->execute();

            responder([
                'mensaje' => 'Anime registrado correctamente',
                'id_anime' => $db->insert_id
            ], 201);

            break;

        // =====================================
        // PUT: MODIFICAR ANIME
        // =====================================

        case 'PUT':

            if (!$id) {
                responder(['error' => 'ID requerido'], 400);
            }

            [
                $titulo,
                $genero,
                $descripcion,
                $episodios,
                $estado
            ] = validarDatos();

            $verificar = $db->prepare(
                "SELECT id_anime FROM animes WHERE id_anime = ?"
            );

            $verificar->bind_param("i", $id);
            $verificar->execute();

            if (!$verificar->get_result()->fetch_assoc()) {
                responder(['error' => 'Anime no encontrado'], 404);
            }

            $stmt = $db->prepare(
                "UPDATE animes SET
                    titulo = ?,
                    genero = ?,
                    descripcion = ?,
                    episodios = ?,
                    estado = ?
                WHERE id_anime = ?"
            );

            $stmt->bind_param(
                "sssisi",
                $titulo,
                $genero,
                $descripcion,
                $episodios,
                $estado,
                $id
            );

            $stmt->execute();

            responder([
                'mensaje' => 'Anime actualizado correctamente',
                'id_anime' => $id
            ]);

            break;

        // =====================================
        // DELETE: ELIMINAR ANIME
        // =====================================

        case 'DELETE':

            if (!$id) {
                responder(['error' => 'ID requerido'], 400);
            }

            $stmt = $db->prepare(
                "DELETE FROM animes WHERE id_anime = ?"
            );

            $stmt->bind_param("i", $id);
            $stmt->execute();

            if ($stmt->affected_rows === 0) {
                responder(['error' => 'Anime no encontrado'], 404);
            }

            responder([
                'mensaje' => 'Anime eliminado correctamente',
                'id_anime' => $id
            ]);

            break;

        // =====================================
        // METODO NO PERMITIDO
        // =====================================

        default:

            header('Allow: GET, POST, PUT, DELETE');

            responder([
                'error' => 'Metodo no permitido'
            ], 405);
    }

} catch (Throwable $e) {

    error_log($e->getMessage());

    responder([
        'error' => 'Error interno del servidor'
    ], 500);
}