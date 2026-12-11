<?php
require_once "Calculo.php";
//Para conectarlo a php

//Las variables
$njuego = isset($_POST["njuego"]) ? str_pad($_POST["njuego"], 5, "0", STR_PAD_LEFT) : "";
$precio = isset($_POST["precio"]) ? max(1, (int)$_POST["precio"]) : 20;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulador de El Gordo</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: #0f172a;
            padding: 20px;
        }

        .card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
        }

        h1 {
            margin: 0 0 6px;
            font-size: 1.55rem;
            color: #0f172a;
        }

        .subtitulo {
            margin: 0 0 22px;
            font-size: 0.92rem;
            color: #64748b;
        }

        .campo {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 0.9rem;
            font-weight: 600;
            color: #1e293b;
        }

        input {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 1rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
        }

        button:hover {
            background: #1d4ed8;
        }

        button:active {
            transform: scale(0.99);
        }

        .resultado {
            margin-top: 24px;
            padding: 18px;
            border-radius: 12px;
            background: #f0fdf4;
            border: 1px solid #86efac;
        }

        .resultado h2 {
            margin: 0 0 10px;
            font-size: 1.15rem;
            color: #166534;
        }

        .resultado p {
            margin: 6px 0;
            font-size: 0.95rem;
            color: #14532d;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Simulador de El Gordo</h1>
        <p class="subtitulo">Elige tu número y descubre cuánto tardaría en salir.</p>

        <form method="POST" action="">
            <div class="campo">
                <label for="njuego">Número (00000 - 99999)</label>
                <input
                    type="text"
                    id="njuego"
                    name="njuego"
                    maxlength="5"
                    pattern="\d{5}"
                    placeholder="Ej: 44444"
                    value="<?= htmlspecialchars($njuego, ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <div class="campo">
                <label for="precio">Precio del décimo (€)</label>
                <input
                    type="number"
                    id="precio"
                    name="precio"
                    min="1"
                    value="<?= htmlspecialchars((string)$precio, ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <button type="submit">Jugar hasta ganar</button>
        </form>

        <?php if ($resultado !== null): ?>
            <div class="resultado">
                <h2>¡Ha salido el <?= htmlspecialchars($resultado["numero"], ENT_QUOTES, "UTF-8") ?>!</h2>
                <p><strong>Has gastado:</strong> <?= $resultado["gasto"] ?> €</p>
                <p><strong>Tiempo jugado:</strong> <?= $resultado["anos"] ?> años (<?= $resultado["dias"] ?> días)</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>