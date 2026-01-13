<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $var1 = 12;
    for ($i = 0; $i <= $var1; $i = $i + 2) {
        echo $i . ",";
        # code...
    }
    echo "<br>";
    echo "<br>";
    ?>
    <?php
    $var2 = 15;
    while ($var2 >= 1) {
        echo $var2-- . ",";
        # code...
    }
    echo "<br>";
    echo "<br>";
    ?>
    <?php
    $var1 = 12;
    $var2 = 15;
    do {
        echo $var1++ . ",";
        # code...
    } while ($var1 <= $var2);
    echo "<br>";
    echo "<br>";
    ?>
    <?php
    $var1 = 12;
    $var2 = 6;
    do {
        echo $var1++ . ",";
        # code...
    } while ($var1 <= $var2);

    echo "<br>";
    echo "<br>";
    ?>
</body>

</html>