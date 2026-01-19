<?php

$serverName = "VIKTORLAPTOP\\SQLEXPRESS"; 
$databaseName = "Proiect"; 

$connectionOptions = array(
    "Database" => $databaseName,
    
);

$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    echo "Eroare de conectare la SQL Server (Windows Auth): <br>";
    die(print_r(sqlsrv_errors(), true));
}

echo "Conectarea la SQL Server s-a realizat cu succes folosind Windows Authentication!";


?>