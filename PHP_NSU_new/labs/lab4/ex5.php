<?php

include("ex_open_conn.inc");

$records = [
    ["Иванов Иван", "Москва", "ул. Ленина, 1", "1990-05-12", "ivanov@mail.ru"],
    ["Петров Петр", "Санкт-Петербург", "Невский пр., 10", "1985-07-23", "petrov@mail.ru"],
    ["Иванов Петр", "Казань", "ул. Баумана, 5", "1992-11-30", "sidorov@mail.ru"]
];

foreach ($records as $rec) {
    $name = $rec[0];
    $city = $rec[1];
    $address = $rec[2];
    $birthday = $rec[3];
    $mail = $rec[4];

    $sql = "INSERT INTO notebook (name, city, address, birthday, mail)
            VALUES ('$name', '$city', '$address', '$birthday', '$mail')";

    if (mysqli_query($conn, $sql)) {
        echo "Запись '$name' успешно добавлена.<br>";
    } else {
        echo "Ошибка добавления '$name': " . mysqli_error($conn) . "<br>";
    }
}

include("ex_close_conn.inc");
?>
