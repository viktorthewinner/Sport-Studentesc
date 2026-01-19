<?php
$serverName = "VIKTORLAPTOP\\SQLEXPRESS"; 
$databaseName = "Proiect"; 
$connectionOptions = array("Database" => $databaseName);

$mesaj = '';
$eroare = false;
$conexiune = null;

if (isset($_POST['register_submit'])) {
    $username = trim($_POST['username']);
    $parola = trim($_POST['password']);
    $nume = trim($_POST['nume']);
    $prenume = trim($_POST['prenume']);
    $mail = trim($_POST['mail']); 
    
    if (empty($username) || empty($parola) || empty($nume) || empty($prenume) || empty($mail)) {
        $eroare = true;
        $mesaj = "Toate câmpurile sunt obligatorii.";
    } elseif (strlen($username) > 15 || strlen($parola) > 10 || strlen($nume) > 10 || strlen($prenume) > 10 || strlen($mail) > 20) {
        $eroare = true;
        $mesaj = "Datele introduse depășesc lungimea maximă permisă.";
    } else {
        $conexiune = sqlsrv_connect($serverName, $connectionOptions);

        if ($conexiune === false) {
            $eroare = true;
            $mesaj = "Eroare de conectare la baza de date.";
        } else {
            // Verificare unicitate username
            $sql_verificare = "SELECT id FROM [dbo].[Utilizator] WHERE [nume_utilizator] = ?";
            $params_verificare = array($username);
            $rezultat_verificare = sqlsrv_query($conexiune, $sql_verificare, $params_verificare);
            
            if ($rezultat_verificare === false) {
                 $eroare = true;
                 $mesaj = "Eroare la verificarea utilizatorului.";
            } elseif (sqlsrv_has_rows($rezultat_verificare)) {
                $eroare = true;
                $mesaj = "Numele de utilizator '{$username}' este deja folosit.";
            } else {
                // Inserare date
                $sql_insert = "INSERT INTO [dbo].[Utilizator] 
                               ([nume_utilizator], [parola], [nume], [prenume], [mail], [data_creare_cont]) 
                               VALUES (?, ?, ?, ?, ?, GETDATE())";
                $params_insert = array($username, $parola, $nume, $prenume, $mail);
                $rezultat_insert = sqlsrv_query($conexiune, $sql_insert, $params_insert);

                if ($rezultat_insert === false) {
                    $eroare = true;
                    $mesaj = "Eroare la înregistrare. Verifică structura tabelului.";
                } else {
                    $mesaj = "Contul a fost creat cu succes! Puteți să vă autentificați acum.";
                    $_POST = array(); 
                }
            }

            if (isset($rezultat_verificare) && $rezultat_verificare !== false) { 
                sqlsrv_free_stmt($rezultat_verificare);
            }
            if (isset($rezultat_insert) && $rezultat_insert !== false) {
                sqlsrv_free_stmt($rezultat_insert);
            }
            sqlsrv_close($conexiune);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Înregistrare Cont Nou</title>
    <link rel="stylesheet" href="register_style.css">
</head>
<body>
    <div class="register-box">
        <h2>Creează un Cont</h2>

        <?php if (!empty($mesaj)): ?>
            <div class="message <?php echo $eroare ? 'error' : 'success'; ?>">
                <?php echo htmlspecialchars($mesaj); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="username">Nume Utilizator (max 15):</label>
                <input type="text" id="username" name="username" required 
                       value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" maxlength="15">
            </div>
            
            <div class="form-group">
                <label for="password">Parolă (max 10):</label>
                <input type="password" id="password" name="password" required maxlength="10">
            </div>
            
            <div class="form-group">
                <label for="nume">Nume (max 10):</label>
                <input type="text" id="nume" name="nume" required 
                       value="<?php echo htmlspecialchars($_POST['nume'] ?? ''); ?>" maxlength="10">
            </div>
            
            <div class="form-group">
                <label for="prenume">Prenume (max 10):</label>
                <input type="text" id="prenume" name="prenume" required 
                       value="<?php echo htmlspecialchars($_POST['prenume'] ?? ''); ?>" maxlength="10">
            </div>
            
            <div class="form-group">
                <label for="mail">Mail (max 20):</label>
                <input type="text" id="mail" name="mail" required 
                       value="<?php echo htmlspecialchars($_POST['mail'] ?? ''); ?>" maxlength="20">
            </div>
            
            <button type="submit" name="register_submit">Înregistrare</button>
        </form>
        
        <div class="back-link">
            <a href="index.php">Înapoi la Login</a>
        </div>
    </div>
</body>
</html>