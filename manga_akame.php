<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>
            Akame ga Kill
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
    <body style="--fondo:url('imagenes/akame.jpg')">
        <main>
            <h1>
                📚 Akame ga Kill
            </h1>
            <p>
                Selecciona una lectura
            </p>
            <article>
                <h2>
                    Volumen 1
                </h2>
                <a href="akamelectura1.html">
                    Leer Volumen 1
                </a>
            </article>
            <?php if(isset($_SESSION['usuario'])){ ?>
                <article>
                    <h2>
                        Volumen 2
                    </h2>
                    <a href="akamelectura2.html">
                        Leer Volumen 2
                    </a>
                </article>
                <article>
                    <h2>
                        Volumen 3
                    </h2>
                    <a href="akamelectura3.html">
                        Leer Volumen 3
                    </a>
                </article>
                <article>
                    <h2>
                        Volumen 4
                    </h2>
                    <a href="akamelectura4.html">
                        Leer Volumen 4
                    </a>
                </article>
                <article>
                    <h2>
                        Volumen 5
                    </h2>
                    <a href="akamelectura5.html">
                        Leer Volumen 5
                    </a>
                </article>
                <article>
                    <h2>
                        Volumen 6
                    </h2>
                    <a href="akamelectura6.html">
                        Leer Volumen 6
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
                <a href="akame.php">
                    Volver al anime
                </a>
            </p>
        </main>
    </body>
</html>
