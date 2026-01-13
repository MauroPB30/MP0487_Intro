<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $var1 = 4;
    switch ($var1) {
        case 1:
            echo "Today is Monday <br>";
            # code...
            break;
        case 2:
            echo "Today is Tuesday <br>";
            # code...
            break;
        case 3:
            echo "Today is Wednesday <br>";
            # code...
            break;
        case 4:
            echo "Today is Thursday <br>";
            # code...
            break;
        case 5:
            echo "Today is Friday <br>";
            # code...
            break;
        case 6:
            echo "Today is Saturday <br>";
            # code...
            break;
        case 7:
            echo "Today is Sunday <br>";
            # code...
            break;
        default;
            echo "The value does not corresponding with any day <br>";
            # code...
            break;
    }
    ?>


</body>

</html>