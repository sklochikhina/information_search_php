<?php

$rus_name = array(
    "snum" => "Номер продавца",
    "sname" => "Имя продавца",
    "city" => "Город",
    "comm" => "Комиссионные",
    "cnum" => "Номер покупателя",
    "cname" => "Имя покупателя",
    "rating" => "Рейтинг",
    "onum" => "Номер заказа",
    "amt" => "Сумма",
    "odate" => "Дата заказа"
);

function vid_structure($table) {
    global $conn;

    echo "<h4>Структура таблицы $table</h4>";

    $res = mysqli_query($conn, "SELECT * FROM $table LIMIT 1");
    $fields = mysqli_num_fields($res);

    echo "<table border='1' cellpadding='5'>";
    echo "<tr>
            <th>Тип</th>
            <th>Длина</th>
            <th>Имя поля</th>
            <th>Атрибуты</th>
          </tr>";

    for ($i = 0; $i < $fields; $i++) {

        $f = mysqli_fetch_field_direct($res, $i);

        // тип
        switch ($f->type) {
            case MYSQLI_TYPE_LONG:
                $type = "int";
                break;
            case MYSQLI_TYPE_VAR_STRING:
                $type = "string";
                break;
            default:
                $type = $f->type;
        }

        // атрибуты
        $attr = [];

        if ($f->flags & MYSQLI_NOT_NULL_FLAG) {
            $attr[] = "not_null";
        }

        if ($f->flags & MYSQLI_PRI_KEY_FLAG) {
            $attr[] = "primary_key";
        }

        echo "<tr>";
        echo "<td>$type</td>";
        echo "<td>{$f->length}</td>";
        echo "<td>{$f->name}</td>";
        echo "<td>" . implode(' ', $attr) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
}

function vid_content($table) {
    global $conn, $rus_name;

    echo "<h4>Содержимое таблицы $table</h4>";

    $res = mysqli_query($conn, "SELECT * FROM $table");

    echo "<table border='1' cellpadding='5'>";

    // заголовки
    echo "<tr>";
    $fields = mysqli_num_fields($res);
    for ($i = 0; $i < $fields; $i++) {
        $field = mysqli_fetch_field_direct($res, $i);
        $name = $field->name;
        $rus = isset($rus_name[$name]) ? $rus_name[$name] : "";
        echo "<th>$rus<br>$name</th>";
    }
    echo "</tr>";

    // данные
    while ($row = mysqli_fetch_assoc($res)) {
        echo "<tr>";
        foreach ($row as $val) {
            echo "<td>$val</td>";
        }
        echo "</tr>";
    }

    echo "</table>";
}

// массив таблиц, для которых необходимо вывести структуру
$structure = isset($_GET['structure']) ? $_GET['structure'] : [];
// массив таблиц, для которых необходимо вывести содержимое
$content   = isset($_GET['content']) ? $_GET['content'] : [];

$tables = ['sal', 'cust', 'ord'];

foreach ($tables as $table) {
    // если необходима структура текущей таблицы
    if (!empty($structure) && in_array($table, $structure)) {
        vid_structure($table);
    }

    // если необходимо содержание текущей таблицы
    if (!empty($content) && in_array($table, $content)) {
        vid_content($table);
    }
}

echo "<p><a href='z10-1.htm'>Возврат к выбору таблицы</a></p>";

?>
