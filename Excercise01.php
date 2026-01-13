<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

</body>

</html>

<head>
    <meta charset="UTF-8">
    <menu name="viewport" content="width=device-width">

<body>
    <?php

    $var1 = 4;
    $var2 = 5;

    $result = $var1 + $var2;
    $resultsub = $var1 - $var2;
    $resultdiv = $var1 / $var2;
    $resultmult = $var1 * $var2;

    echo "The numbers " . $var1 . " and " . $var2 . "<br>";
    echo "The sum of " . $var1 . " + " . $var2 . " = " . $result . "<br>";
    echo "The sub of " . $var1 . " - " . $var2 . " = " . $resultsub . "<br>";
    echo "The div of " . $var1 . " / " . $var2 . " = " . $resultdiv . "<br>";
    echo "The mult of " . $var1 . " * " . $var2 . " = " . $resultmult . "<br>";

    if ($var1 > $var2) {
        # code...
        echo "The number " . $var1 . " is the greater<br>";
    } elseif ($var1 < $var2) {
        # code...
        echo "The number " . $var2 . " is the greater<br>";
    } else {
        echo "the number are equals<br>";
    }

    if ($var1 > 1 && $var2) {
        # code...
        echo "The triangle area " . ($var1 * $var2) / 2 . " <br>";

    }
    ?>
</body>
</menu>
</head>

</html>