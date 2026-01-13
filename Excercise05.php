<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>
<body>
    <?php

    $suma = 0;
    $pares = 0;
    $impares = 0;
    $lista_numeros = "";

    do {
        $num = rand(1, 20);
        $lista_numeros .= $num . ",";

        $suma += $num;

        if ($num % 2 == 0) {
            $pares++;
        } else {
            $impares++;
        }

    } while ($suma <= 100);


    echo "<strong>Lista de números generados:</strong> " . $lista_numeros . "<br>";
    echo "<strong>Suma total:</strong> " . $suma . "<br>";
    echo "<strong>Pares:</strong> " . $pares . " — <strong>Impares:</strong> " . $impares . "<br>";
    ?>
</body>
</html>
