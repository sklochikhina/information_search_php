<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Результат теста</title>
</head>
<body>

<?php
    $name = $_GET["name"];

    $otv = array("6","9","4","1","3","2","5","8","7");

    $right = 0;

    for ($i = 1; $i <= 9; $i++) {
        if (isset($_GET["q$i"]) && $_GET["q$i"] == $otv[$i-1]) {
            $right++;
        }
    }

    echo "<p><b>Имя:</b> $name</p>";
    echo "<p><b>Правильных ответов:</b> $right</p>";

    switch ($right) {
        case 9:
            echo "Вы великолепно знаете географию";
            break;
        case 8:
            echo "Вы отлично знаете географию";
            break;
        case 7:
            echo "Вы очень хорошо знаете географию";
            break;
        case 6:
            echo "Вы хорошо знаете географию";
            break;
        case 5:
            echo "Вы удовлетворительно знаете географию";
            break;
        case 4:
            echo "Вы терпимо знаете географию";
            break;
        case 3:
            echo "Вы плохо знаете географию";
            break;
        case 2:
            echo "Вы очень плохо знаете географию";
            break;
        default:
            echo "Вы вообще не знаете географию";
    }
?>

<br><br>
<a href="z4-3a.htm">Назад</a>

</body>
</html>
