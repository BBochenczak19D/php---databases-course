<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prezentuj graczy</title>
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
    .usun{ color: red;}
    .potw-usun{ color: white;}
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

if(isset($_POST['gracz_id']))
    mysqli_query($con,
    "UPDATE gracze 
     SET imie='".$_POST['imie']."', 
         nazwisko='".$_POST['nazwisko']."', 
         druzyna_id='".$_POST['druzyna_id']."', 
         numer='".$_POST['numer']."' 
     WHERE gracz_id='".$_POST['gracz_id']."';");

    $result = mysqli_query($con, "SELECT * FROM gracze JOIN druzyny ON gracze.druzyna_id = druzyny.druzyna_id;");

//pobieranie imion i nazwisk graczy
echo "<h3>Lista graczy:</h3>";
echo "<table>";
echo "<tr><th>Imię</th><th>Nazwisko</th></tr>";
    while ($row = mysqli_fetch_array($result)) {
        /*if( isset($_GET['usun']) && ($_GET['usun'] == $row['gracz_id']))
            echo '<tr style="background-color:red;">';
        else*/
            echo "<tr>";
        echo "<td>" . $row['imie'] . "</td>";
        echo "<td>" . $row['nazwisko'] . "</td>";
        echo "<td>" . $row['nazwa'] . "</td>";
        echo "<td>" . $row['numer'] . "</td>";
        echo "<td>
            <a href='zmien.php?gracz_id=".$row['gracz_id']."&nazwisko=".$row['nazwisko']."&druzyna_id=".$row['druzyna_id']."&numer=".$row['numer']."'>
                edytuj dane
            </a>
          </td>";
        /*if( isset($_GET['usun']) && ($_GET['usun'] == $row['gracz_id']))
            echo "<td><a class='potw-usun' href='prezentacja.php?potwierdz=".$row['gracz_id']."'>
                potwierdz
                </a>
            </td>";
        else
            echo "<td><a class='usun' href='prezentacja.php?usun=".$row['gracz_id']."'>
            usun
            </a>
            </td>";*/

    }
echo "</table>";
/*if(isset($_GET['potwierdz']))
    mysqli_query($con, "DELETE FROM gracze WHERE gracze.gracz_id = " . $_GET['potwierdz']);*/

?>


</body>
</html>