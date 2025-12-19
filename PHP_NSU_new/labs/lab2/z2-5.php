<html>
<head>
    <title>Язык</title>
</head>
<body>

<?php
    if (isset($_GET['lang'])) {
        $lang = $_GET['lang'];

        if ($lang == "ru") {
            echo "русский";
        } elseif ($lang == "en") {
            echo "english";
        } elseif ($lang == "fr") {
            echo "français";
        } elseif ($lang == "de") {
            echo "deutsch";
        } else {
            echo "язык неизвестен";
        }
    } else {
        echo "язык неизвестен";
    }
?>

</body>
</html>
