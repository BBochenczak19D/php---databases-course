<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>zmien dane gracza</title>
    <style>
        tr,td{
            padding: 8px 8px;
            border: 1px solid lightgray;
        }
        input[type="submit"].wys-submit  {
        border-radius: 10px;
        border: none;
        box-shadow: none;
        max-width: 100px;
        padding:12px 10px;
    }
    input{
        max-width: 248px;
        padding:8px;
    }
    label{
        display: flex;
        flex-direction: column;
        gap:4px;
    }
    form{ display: flex;flex-direction: column;padding: 12px 24px; gap: 8px;}
    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
</head>
<body>
    

<?php
    include 'autoryzacja.php';

    $con = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname)
    or die('Bład połączenia z serwerem: '.mysqli_connect_error());
    echo "<p style='color:green;'>Połączenie udane</p>";

    if (mysqli_connect_errno()) {
        echo "Failed to connect to MySQL: " . mysqli_connect_error();
        exit();
    }

    $result = mysqli_query($con, "SELECT * FROM gracze WHERE gracz_id=".$_GET['gracz_id'].";");

    $row=mysqli_fetch_array($result);
    echo '<form action="prezentacja.php" method="POST">';
        echo 'imie: <input type="text" name="imie" id="imie" value="'.$row['imie'].'"><br>';
        echo 'nazwisko: <input type="text" name="nazwisko" id="nazwisko" value="'.$row['nazwisko'].'"><br>';
        echo 'druzyna id: <input type="text" name="druzyna_id" id="druzyna_id" value="'.$row['druzyna_id'].'"><br>';
        echo 'numer gracza: <input type="text" name="numer" id="numer" value="'.$row['numer'].'"><br>';
        echo '<input type="hidden" name="gracz_id" id="gracz_id" value="'.$row['gracz_id'].'"><br>';
        echo '<input type="submit" value="Zmień dane">';
    echo '</form>';


?>
</body>
</html>