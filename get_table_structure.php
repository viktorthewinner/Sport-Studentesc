<?php
require_once 'config.php';

if (!isset($conexiune) || $conexiune === null) {
    $conexiune = sqlsrv_connect($serverName, $connectionOptions);
}

if (!isset($_GET['table'])) exit;

$table = $_GET['table'];
$tabele_permise = ['Universitate', 'Facultate', 'Echipa', 'Jucator', 'Turneu', 'Meci', 'EchipaJucator', 'EchipaMeci'];

if (in_array($table, $tabele_permise)) {
    $sql = "SELECT TOP 0 * FROM [dbo].[$table]";
    $stmt = sqlsrv_query($conexiune, $sql);
    $metadata = sqlsrv_field_metadata($stmt);

    foreach ($metadata as $field) {
        $name = $field['Name'];
        
        if (strtolower($name) == 'id') continue;

        echo "<div class='input-group'>";
        $label = ucwords(str_replace(['id_', '_'], ['', ' '], $name));
        echo "<label style='font-weight:bold; display:block; margin-bottom:5px;'>$label</label>";

        // Dropdown
        if (strpos(strtolower($name), 'id_') !== false) {
            $map = [
                'id_facultate' => 'Facultate',
                'id_universitate' => 'Universitate',
                'id_echipa' => 'Echipa',
                'id_jucator' => 'Jucator',
                'id_turneu' => 'Turneu',
                'id_meci' => 'Meci'
            ];
            $targetTable = $map[strtolower($name)] ?? "";

            if ($targetTable) {
                echo "<select name='fields[$name]' required style='width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;'>";
                echo "<option value=''>-- Selectează $targetTable --</option>";
                $sql_list = "SELECT id, nume FROM [dbo].[$targetTable]";
                $res_list = sqlsrv_query($conexiune, $sql_list);
                while ($row = sqlsrv_fetch_array($res_list, SQLSRV_FETCH_ASSOC)) {
                    echo "<option value='{$row['id']}'>{$row['nume']}</option>";
                }
                echo "</select>";
            } else {
                echo "<input type='number' name='fields[$name]' required style='width:100%; padding:10px;'>";
            }
        } else {
            $type = "text";
            if (strpos(strtolower($name), 'data') !== false) $type = "date";
            if (strpos(strtolower($name), 'rating') !== false || strpos(strtolower($name), 'vechime') !== false || strpos(strtolower($name), 'numar') !== false) $type = "number";
            
            echo "<input type='$type' name='fields[$name]' required style='width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;'>";
        }
        echo "</div>";
    }
}
?>