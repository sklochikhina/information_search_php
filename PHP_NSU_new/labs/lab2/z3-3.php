<html>
<head>
    <title>Приветствие</title>
</head>
<body>

<?php
    function Ru($color) {
        echo "<font color=\"$color\">Здравствуйте!</font>";
    }

    function En($color) {
        echo "<font color=\"$color\">Hello!</font>";
    }

    function Fr($color) {
        echo "<font color=\"$color\">Bonjour!</font>";
    }

    function De($color) {
        echo "<font color=\"$color\">Guten Tag!</font>";
    }

    if (isset($_GET['lang']) && isset($_GET['color'])) {
        $lang  = $_GET['lang'];
        $color = $_GET['color'];

        if (function_exists($lang)) {
            $lang($color);
        } else {
            echo "Язык неизвестен";
        }
    } else {
        echo "Параметры не заданы";
    }
?>

</body>
</html>
