<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>
            Solo Leveling
        </title>
        <style>
            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                font: 17px Arial,sans-serif;
                color: #fff;
                background: #14141e var(--fondo,none) center/cover fixed;
            }

            main {
                max-width: 1000px;
                margin: 30px auto;
                padding: 25px;
                background: #111e;
                border-radius: 16px;
                text-align: center;
            }

            a {
                display: inline-block;
                color: white;
                background: #354b83;
                padding: 12px 20px;
                border-radius: 8px;
                text-decoration: none;
                margin: 6px;
            }

            a:hover {
                background: #536db0;
            }

            article {
                padding: 12px;
                border-bottom: 1px solid #555;
            }

            iframe {
                width: 100%;
                height: 78vh;
                border: 0;
                background: white;
            }

            small {
                color: #ddd;
            }

            @media(max-width:600px) {
                main {
                    margin: 8px;
                    padding: 12px;
                }

            }
        </style>
    </head>
    <body style="--fondo:url('imagenes/solo1.jpg')">
        <main>
            <h1>
                📚 Solo Leveling
            </h1>
            <p>
                Selecciona una lectura
            </p>
            <article>
                <h2>
                    Arco 01 — Mazmorra Rango-D
                </h2>
                <a href="sololectura1.html">
                    Leer Arco 01 — Mazmorra Rango-D
                </a>
            </article>
            <?php if(isset($_SESSION['usuario'])){ ?>
                <article>
                    <h2>
                        Arco 02 — Despertar
                    </h2>
                    <a href="sololectura2.html">
                        Leer Arco 02 — Despertar
                    </a>
                </article>
                <article>
                    <h2>
                        Arco 03 — Mazmorra Instantánea
                    </h2>
                    <a href="sololectura3.html">
                        Leer Arco 03 — Mazmorra Instantánea
                    </a>
                </article>
                <article>
                    <h2>
                        Arco 04 — Mazmorras y Lagartos
                    </h2>
                    <a href="sololectura4.html">
                        Leer Arco 04 — Mazmorras y Lagartos
                    </a>
                </article>
                <article>
                    <h2>
                        Arco 08 — Portal Rojo
                    </h2>
                    <a href="sololectura5.html">
                        Leer Arco 08 — Portal Rojo
                    </a>
                </article>
            <?php }else{ ?>
                <p>
                    Inicia sesión para ver las demás lecturas.
                </p>
                <a href="cuenta.html">
                    Iniciar sesión
                </a>
            <?php } ?>
            <p>
                <a href="solo_leveling.php">
                    Volver al anime
                </a>
            </p>
        </main>
    </body>
</html>
