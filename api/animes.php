<?php

header("Content-Type: application/json; charset=UTF-8");

function responder($codigo, $datos) {
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

// Autenticación mediante token
$archivo = "C:/xampp/animeworld_api.token";

$token = is_readable($archivo)
    ? trim(file_get_contents($archivo))
    : "";

$autorizacion = $_SERVER["HTTP_AUTHORIZATION"] ?? "";

if (
    $token === "" ||
    !hash_equals("Bearer " . $token, $autorizacion)
) {
    responder(401, ["error" => "Token no válido"]);
}

try {

    require_once __DIR__ . "/../php/conexion.php";

    $metodo = $_SERVER["REQUEST_METHOD"];

    $id = filter_var(
        $_GET["id"] ?? 0,
        FILTER_VALIDATE_INT
    );

    switch ($metodo) {

        // CONSULTAR
        case "GET":

            if (isset($_GET["id"])) {

                if (!$id || $id < 1) {
                    responder(400, ["error" => "ID inválido"]);
                }

                $sql = $conexion->prepare(
                    "SELECT * FROM animes WHERE id_anime = ?"
                );

                $sql->bind_param("i", $id);
                $sql->execute();

                $anime = $sql->get_result()->fetch_assoc();

                if (!$anime) {
                    responder(404, ["error" => "Anime no encontrado"]);
                }

                responder(200, $anime);
            }

            $resultado = $conexion->query(
                "SELECT * FROM animes ORDER BY id_anime"
            );

            responder(200, $resultado->fetch_all(MYSQLI_ASSOC));

            break;

        // REGISTRAR Y MODIFICAR
        case "POST":
        case "PUT":

            $datos = json_decode(
                file_get_contents("php://input"),
                true
            );

            if (!is_array($datos)) {
                responder(400, ["error" => "JSON inválido"]);
            }

            $titulo = trim((string)($datos["titulo"] ?? ""));
            $genero = trim((string)($datos["genero"] ?? ""));
            $descripcion = trim((string)($datos["descripcion"] ?? ""));

            $episodios = filter_var(
                $datos["episodios"] ?? null,
                FILTER_VALIDATE_INT
            );

            $estado = $datos["estado"] ?? "";

            if (
                $titulo === "" ||
                $genero === "" ||
                mb_strlen($titulo) > 150 ||
                mb_strlen($genero) > 100 ||
                strlen($descripcion) > 65535 ||
                $episodios === false ||
                $episodios < 0 ||
                $episodios > 4294967295 ||
                !in_array($estado, ["En emisión", "Finalizado"], true)
            ) {
                responder(422, ["error" => "Datos incorrectos"]);
            }

            if ($metodo === "POST") {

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

                $sql->execute();

                responder(201, [
                    "mensaje" => "Anime registrado",
                    "id" => $conexion->insert_id
                ]);
            }

            if (!$id || $id < 1) {
                responder(400, ["error" => "ID inválido"]);
            }

            $consulta = $conexion->prepare(
                "SELECT id_anime FROM animes WHERE id_anime = ?"
            );

            $consulta->bind_param("i", $id);
            $consulta->execute();

            if (!$consulta->get_result()->fetch_assoc()) {
                responder(404, ["error" => "Anime no encontrado"]);
            }

            $sql = $conexion->prepare(
                "UPDATE animes SET
                titulo = ?, genero = ?, descripcion = ?,
                episodios = ?, estado = ?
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

            $sql->execute();

            responder(200, ["mensaje" => "Anime actualizado"]);

            break;

        // ELIMINAR
        case "DELETE":

            if (!$id || $id < 1) {
                responder(400, ["error" => "ID inválido"]);
            }

            $sql = $conexion->prepare(
                "DELETE FROM animes WHERE id_anime = ?"
            );

            $sql->bind_param("i", $id);
            $sql->execute();

            if ($sql->affected_rows === 0) {
                responder(404, ["error" => "Anime no encontrado"]);
            }

            responder(200, ["mensaje" => "Anime eliminado"]);

            break;

        default:

            header("Allow: GET, POST, PUT, DELETE");

            responder(405, ["error" => "Método no permitido"]);
    }

} catch (Throwable $e) {

    responder(500, ["error" => "Error interno del servidor"]);

}