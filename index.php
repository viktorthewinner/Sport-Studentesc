<?php
require_once 'config.php'; 

if (!isset($conexiune) || $conexiune === null) {
    $conexiune = sqlsrv_connect($serverName, $connectionOptions);
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sportul Studențesc - Acasă</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav>
        <div class="nav-container">
            <div class="nav-logo">
                <a href="index.php">
                    <img src="favicon.ico" alt="Logo" class="logo-img">
                </a>
            </div>

            <ul class="nav-menu">
                <li><a href="index.php">Acasă</a></li>
                <li class="dropdown">
                    <a href="activitate.php">Activitate &#9662;</a>
                    <ul class="dropdown-content">
                        <li><a href="turnee.php">Turnee</a></li>
                        <li><a href="echipe.php">Echipe</a></li>
                    </ul>
                </li>
                <li><a href="sportul-studentesc.php">Sportul Studențesc</a></li>
            </ul>

            <div class="login-navbar">
                <?php if ($is_loggedin): ?>
                    <span class="user-greeting">Salut, <?php echo htmlspecialchars($current_user); ?>!</span>
                    <form method="POST" style="display:inline;">
                        <button type="submit" name="logout_submit" class="btn-logout">Logout</button>
                    </form>
                <?php else: ?>
                    <form method="POST" style="display:inline;">
                        <input type="text" name="username" placeholder="Utilizator" required>
                        <input type="password" name="password" placeholder="Parolă" required>
                        <button type="submit" name="login_submit">Login</button>
                        <a href="inregistrare.php" class="new-account-link">Cont nou</a>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="hero-section">
        <div class="hero-content">
            <h1>Sportul Studențesc București</h1>
            <p>Excelență prin sport și educație în mediul universitar.</p>
        </div>
    </div>

    <div class="main-content">
        
        <div class="welcome-box">
            <h2>Misiunea Noastră</h2>
            <p>
                Sportul Studențesc reprezintă un pilon central al vieții universitare, oferind studenților platforma ideală pentru a-și cultiva pasiunea pentru mișcare. Credem cu tărie că sportul nu este doar o activitate fizică, ci un mod de a construi caractere reziliente, disciplinate și capabile de lucru în echipă. Prin acest sistem de gestiune, ne propunem să simplificăm accesul la competiții, să evidențiem performanța echipelor facultăților noastre și să ducem mai departe o tradiție de peste un secol în sportul românesc.
            </p>
        </div>

        <div class="top-performers-section">
            <div class="stats-header">
                <h2>⭐ Echipe de Elită</h2>
                <p>Performanță bazată pe rating-ul mediu și loturi active de jucători.</p>
            </div>
            <div class="performers-grid">
                <?php
                // interogare complexa
                $sql_home = "
                    SELECT nume, sport, rating 
                    FROM Echipa E
                    WHERE rating > (SELECT AVG(rating) FROM Echipa)
                    AND EXISTS (
                        SELECT 1 FROM EchipaJucator EJ 
                        WHERE EJ.id_echipa = E.id
                    )
                    ORDER BY rating DESC";

                $res_home = sqlsrv_query($conexiune, $sql_home);

                if ($res_home && sqlsrv_has_rows($res_home)): 
                    while ($row = sqlsrv_fetch_array($res_home, SQLSRV_FETCH_ASSOC)): ?>
                        <div class="performer-mini-card">
                            <span class="badge">TOP</span>
                            <h4><?php echo htmlspecialchars($row['nume']); ?></h4>
                            <p><?php echo htmlspecialchars($row['sport']); ?> | Rating: <strong><?php echo number_format($row['rating'], 1); ?></strong></p>
                        </div>
                    <?php endwhile; 
                else: ?>
                    <p style="grid-column: 1/-1; text-align: center; color: #999; padding: 20px;">
                        Datele statistice sunt în curs de procesare...
                    </p>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <footer>
        <p>&copy; 2026 Sportul Studențesc. Tradiție și Performanță.</p>
    </footer>

</body>
</html>