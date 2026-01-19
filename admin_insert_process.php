<?php
require_once 'config.php';

if (!isset($conexiune) || $conexiune === null) {
    $conexiune = sqlsrv_connect($serverName, $connectionOptions);
}

if (!$is_loggedin || $current_user !== 'admin') die("Acces interzis.");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['target_table'])) {
    $table = $_POST['target_table'];
    $fields = $_POST['fields'];
    $tabele_permise = ['Universitate', 'Facultate', 'Echipa', 'Jucator', 'Turneu', 'Meci', 'EchipaJucator', 'EchipaMeci'];

    if (!in_array($table, $tabele_permise)) die("Tabel nepermis.");

    $check_id_sql = "SELECT col_name = name FROM sys.columns WHERE object_id = OBJECT_ID('[dbo].[$table]') AND name = 'id'";
    $check_res = sqlsrv_query($conexiune, $check_id_sql);
    
    if (sqlsrv_has_rows($check_res)) {
        $max_id_sql = "SELECT MAX(id) AS max_id FROM [dbo].[$table]";
        $max_res = sqlsrv_query($conexiune, $max_id_sql);
        $row = sqlsrv_fetch_array($max_res, SQLSRV_FETCH_ASSOC);
        
        $next_id = ($row['max_id'] === null) ? 1 : $row['max_id'] + 1;
        
        $fields['id'] = $next_id;
    }

    $cols = ""; $pls = ""; $vals = array();
    foreach ($fields as $col => $val) {
        $cols .= "[$col], "; 
        $pls .= "?, "; 
        $vals[] = $val;
    }
    $cols = rtrim($cols, ", "); 
    $pls = rtrim($pls, ", ");

    $sql = "INSERT INTO [dbo].[$table] ($cols) VALUES ($pls)";
    $stmt = sqlsrv_query($conexiune, $sql, $vals);

    if ($stmt) {
        header("Location: activitate.php?success=1");
    } else {
        echo "<h3>Eroare la inserare:</h3>";
        die(print_r(sqlsrv_errors(), true));
    }
}
?>