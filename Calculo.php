<?php
$resultado = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $njuego = str_pad($_POST["njuego"] ?? "00000", 5, "0", STR_PAD_LEFT);
    $precio = max(1, (int)($_POST["precio"] ?? 20));

    //Las variables para usar
    $dias = 0;
    $gasto = 0;
    $sorteo = "";

    while ($sorteo !== $njuego) {
        $sorteo = str_pad((string)random_int(0, 99999), 5, "0", STR_PAD_LEFT);
        $dias++;
        $gasto += $precio;
    }

    $anos = round($dias / 365);

    $resultado = [
        "numero" => $njuego,
        "gasto" => number_format($gasto, 0, ",", "."),
        "anos" => $anos,
        "dias" => number_format($dias, 0, ",", ".")
    ];
}