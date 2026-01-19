<?php
session_start();

$serverName = "VIKTORLAPTOP\\SQLEXPRESS"; 
$databaseName = "Proiect"; 
$login_error = '';

$connectionOptions = array(
    "Database" => $databaseName
);

$conexiune = null; 

if (isset($_POST['login_submit'])) {
    $nume_utilizator = $_POST['username'] ?? '';
    $parola_introdusa = $_POST['password'] ?? '';

    $conexiune = sqlsrv_connect($serverName, $connectionOptions);

    if ($conexiune === false) {
        $login_error = "Eroare de conectare la server pentru Login.";
    } else {
        $sql_login = "SELECT [parola] FROM [dbo].[Utilizator] WHERE [nume_utilizator] = ?"; 
        $parametri = array($nume_utilizator); 
        
        $rezultat_login = sqlsrv_query($conexiune, $sql_login, $parametri);

        if ($rezultat_login === false) {
            $login_error = "Eroare la interogarea de autentificare.";
        } elseif (sqlsrv_has_rows($rezultat_login)) {
            $rand = sqlsrv_fetch_array($rezultat_login, SQLSRV_FETCH_ASSOC);
            $parola_din_bd = $rand['parola'] ?? '';
            
            if (trim($parola_introdusa) === trim($parola_din_bd)) {
                $_SESSION['loggedin'] = true;
                $_SESSION['username'] = trim($nume_utilizator);
                header("Location: " . $_SERVER['PHP_SELF']);
                exit;
            } else {
                $login_error = "Nume de utilizator sau parolă incorecte.";
            }
        } else {
            $login_error = "Nume de utilizator sau parolă incorecte.";
        }
    }

    if (isset($rezultat_login)) {
        sqlsrv_free_stmt($rezultat_login);
    }
}

if (isset($_POST['logout_submit'])) {
    session_unset();
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$is_loggedin = $_SESSION['loggedin'] ?? false;
$current_user = $_SESSION['username'] ?? '';

$rezultat_vizualizare = null;
$nume_tabel_afisat = '';
$vizualizare_error = '';

if (isset($_POST['table_name']) && !empty($_POST['table_name'])) {
    
    $nume_tabel_afisat = $_POST['table_name'];
    
    if ($conexiune === null) {
        $conexiune = sqlsrv_connect($serverName, $connectionOptions);
    }

    if ($conexiune === false) {
        $vizualizare_error = "Eroare de conectare la server pentru vizualizare.";
    } else {
        $sql = "SELECT * FROM [dbo].[{$nume_tabel_afisat}]"; 
        
        $rezultat_vizualizare = sqlsrv_query($conexiune, $sql);

        if ($rezultat_vizualizare === false) {
            $vizualizare_error = "Eroare la executarea interogării pentru tabelul '{$nume_tabel_afisat}'. Verificați numele tabelului.";
        }
    }
}

?>