<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prezentuj graczy</title>
    <style>
        table,tr,td{border:1px solid black;}
        *{font-family: "Outfit", sans-serif;
  font-optical-sizing: auto;
  font-weight: <weight>;
  font-style: normal;}
            
            form{display:flex;flex-direction:column;gap:1rem;padding: 4rem; border:1px solid black; border-radious:1rem; background-color: #FBFBFB;}
            input[type="submit"].wys-submit  {
    border-radius: 10px;
    border: none;
    box-shadow: none;
    max-width: 100px;
    padding:12px 10px;
}
    input[type="text"]{
       max-width: 300px;
    padding:12px 10px;
    box-shadow: none;
    border-radius: 10px;
    }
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

    $result = mysqli_query($con, "SELECT * FROM gracze;");

    while($row = mysqli_fetch_array($result))

        {
            echo $row['imie']." ".$row['nazwisko']."<br>";
        }


    echo 'hello'.$a;

    $result = mysqli_query($con, "SELECT * FROM gracze;");

//pobieranie imion i nazwisk graczy
echo "<h3>Lista graczy:</h3>";
echo "<table>";
echo "<tr><th>Imię</th><th>Nazwisko</th></tr>";
    while ($row = mysqli_fetch_array($result)) {
        echo "<tr>";
        echo "<td>" . $row['imie'] . "</td>";
        echo "<td>" . $row['nazwisko'] . "</td>";
        echo "</tr>";
    }
echo "</table>";

//przecietna waga
$result = mysqli_query($con, "SELECT gracze.druzyna_id, avg(parametry_gracza.waga) as `waga`  FROM `parametry_gracza` JOIN `gracze` ON gracze.gracz_id = parametry_gracza.gracz_id WHERE gracze.druzyna_id IS NOT NULL
GROUP BY gracze.druzyna_id;");
echo "<h3>PRzecietna waga</h3>";
echo "<table>";
echo "<tr><th>Druzyna</th><th>Waga</th></tr>";
    while ($row = mysqli_fetch_array($result)) {
        echo "<tr>";
        echo "<td>" . $row['druzyna_id'] . "</td>";
        echo "<td>" . $row['waga'] . "</td>";
        echo "</tr>";
    }
echo "</table>";

$result = mysqli_query($con, "SELECT mecz_id, wynik as `najwieksza liczba punktow` FROM wyniki  ORDER BY wynik DESC LIMIT 1;");
$row = mysqli_fetch_array($result);
echo "<br><br>";
echo "Największa liczba punktów zdobyta przez drużynę w pojedynczym meczu: ".$row['najwieksza liczba punktow']."<br>";

$result = mysqli_query($con, "SELECT mecz_id, sum(wynik) FROM wyniki GROUP BY mecz_id ORDER BY sum(wynik) DESC LIMIT 1;");
$row = mysqli_fetch_array($result);
echo "Najwięcej punktów w pojedynczym meczu zostało zdobyte w meczu nr: ".$row['mecz_id']." Było to".$row['sum(wynik)']." punktow <br>";

//wyciaganie liczby druzyn
$result = mysqli_query($con, "SELECT count(*) as `liczba_druzyn` FROM `druzyny1`;");
$row = mysqli_fetch_array($result);
echo "Liczba druzyn: ".$row['liczba_druzyn']."<br>";

$result = mysqli_query($con, "SELECT count(*) as `liczba_graczy` FROM `gracze1`;");
$row = mysqli_fetch_array($result);
echo "Wszystkich graczy jest: ".$row['liczba_graczy']."<br>";

$result = mysqli_query($con, "SELECT count(*) as `liczba_meczy` FROM `mecze` WHERE `data` = '2013-06-11';");
$row = mysqli_fetch_array($result);
echo "Liczba gier, które miały miejsce 11 czerwca 2013 r:  ".$row['liczba_meczy']."<br>";

$result = mysqli_query($con,"SELECT gracze.imie, gracze.nazwisko, wzrost FROM parametry_gracza JOIN gracze ON gracze.gracz_id = parametry_gracza.gracz_id
ORDER BY wzrost DESC LIMIT 1;");
$row = mysqli_fetch_array($result);
echo "Najwyższym graczem jest:  ".$row['imie']." ".$row['nazwisko']." który ma ".$row['wzrost']." wzrostu"."<br>";

$result = mysqli_query($con, "SELECT * FROM `druzyny1`;");

echo "<h1>Druzyny</h1>";
echo "<table>";
echo "<tr><th>Druzyna</th><th>nazwa</th></tr>";
    while ($row = mysqli_fetch_array($result)) {
        echo "<tr><td>" . $row['druzyna_id'] . "</td>";
        echo "<td>" . $row['nazwa'] . "</td></tr>";
    }
echo "</table>";



?>
<form action="" method="POST">
    imie: <input type="text" name="imie" id="imie" placeholder="imie" name="nazwisko"><br>
    nazwisko: <input type="text" name="nazwisko" id="nazwisko" placeholder="nazwisko" name="nazwisko"><br>
    <input class="wys-submit" type="submit" value="Wyszukaj">

<?php
if(isset($_POST['imie'])){
$con = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);
$result = mysqli_query($con, "SELECT * FROM druzyny JOIN gracze ON druzyny.druzyna_id = gracze.druzyna_id WHERE imie='".$_POST['imie']."' AND nazwisko='".$_POST['nazwisko']."' ;");
echo "<h3> Wynik </h3>";

while ($row = mysqli_fetch_array($result)) {
    echo $row['imie'] . " " . $row['nazwisko'] . " | Nazwa druzyny: " . $row['nazwa'] ." | Numer gracza: ". $row['numer']."<br>";
}

}
?>
</form>
</body>
</html>