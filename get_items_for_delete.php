<?php
require_once 'config.php';

if (!isset($conexiune) || $conexiune === null) {
    $conexiune = sqlsrv_connect($serverName, $connectionOptions);
}

if (!isset($_GET['table'])) exit;

$table = $_GET['table'];
// Whitelist de tabele permise
$tabele_permise = ['Universitate', 'Facultate', 'Echipa', 'Jucator', 'Turneu', 'Meci', 'EchipaJucator', 'EchipaMeci'];

if (in_array($table, $tabele_permise)) {
    

    if ($table == 'EchipaJucator') {
        $sql = "SELECT ej.id, (e.nume + ' - ' + j.nume) AS afisare 
                FROM EchipaJucator ej
                JOIN Echipa e ON ej.id_echipa = e.id
                JOIN Jucator j ON ej.id_jucator = j.id";
    } elseif ($table == 'EchipaMeci') {
        $sql = "SELECT em.id, (e.nume + ' | Meci ID: ' + CAST(em.id_meci AS VARCHAR)) AS afisare 
                FROM EchipaMeci em
                JOIN Echipa e ON em.id_echipa = e.id";
    } else {
        // Pentru tabele normale (Echipa, Jucator, etc.)
        $sql = "SELECT id, nume AS afisare FROM [dbo].[$table]";
    }

    $res = sqlsrv_query($conexiune, $sql);

    if ($res === false) {
        die("<p style='color:red;'>Eroare la încărcarea listei.</p>");
    }

    echo "<label style='display:block; margin-bottom:5px; font-weight:bold;'>Pas 2: Selectați elementul specific:</label>";
    echo "<select name='item_id' required style='width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;'>";
    echo "<option value=''>-- Alege din listă --</option>";

    while ($row = sqlsrv_fetch_array($res, SQLSRV_FETCH_ASSOC)) {
        echo "<option value='{$row['id']}'>{$row['afisare']} (ID: {$row['id']})</option>";
    }

    echo "</select>";
}
?>