<?php
require_once 'config.php'; 

if (!isset($conexiune) || $conexiune === null) {
    $conexiune = sqlsrv_connect($serverName, $connectionOptions);
}

// 1. Query: univ si facultati
$sql_ierarhie = "
    SELECT 
        U.abreviere AS Universitate,
        F.nume AS Facultate,
        E.nume AS Echipa,
        E.sport,
        E.rating
    FROM Universitate U
    JOIN Facultate F ON U.id = F.id_universitate
    JOIN Echipa E ON F.id = E.id_facultate
    ORDER BY U.abreviere, E.rating DESC";
$res_ierarhie = sqlsrv_query($conexiune, $sql_ierarhie);

// 2. Query: Statistici per Sport
$sql_stats_sport = "
    SELECT 
        sport, 
        COUNT(id) as NrEchipe, 
        AVG(rating) as RatingMediu,
        SUM(numar_jucatori) as TotalJucatori
    FROM Echipa
    GROUP BY sport";
$res_stats_sport = sqlsrv_query($conexiune, $sql_stats_sport);
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sportul Studențesc - Statistici și Tradiție</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="sportul.css">
    <link rel="stylesheet" href="statistici.css"> </head>
<body>

    <nav>
        <div class="nav-container">
            <div class="nav-logo"><a href="index.php"><img src="favicon.ico" class="logo-img"></a></div>
            <div class="nav-menu-wrapper">
                <ul class="nav-menu">
                    <li><a href="index.php">Acasa</a></li>
                    <li class="dropdown">
                        <a href="activitate.php">Activitate &#9662;</a>
                        <ul class="dropdown-content">
                            <li><a href="turnee.php">Turnee</a></li>
                            <li><a href="echipe.php">Echipe</a></li>
                        </ul>
                    </li>
                    <li><a href="sportul-studentesc.php">Sportul Studentesc</a></li>
                </ul>
            </div>
            <div class="login-navbar">
                <?php if ($is_loggedin): ?>
                    <span class="user-greeting">Salut, <?php echo htmlspecialchars($current_user); ?>!</span>
                    <form method="POST" style="display:inline;"><button type="submit" name="logout_submit" class="btn-logout">Logout</button></form>
                <?php else: ?>
                    <form method="POST" style="display:inline;">
                        <input type="text" name="username" placeholder="Utilizator" required>
                        <input type="password" name="password" placeholder="Parolă" required>
                        <button type="submit" name="login_submit">Login</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="hero-section">
            <img src="favicon.ico" alt="Logo Mare" style="width: 80px; margin-bottom: 15px;">
            <h1>Sportul Studențesc București</h1>
            <p class="highlight">Forul de promovare a sportului în mediul universitar</p>
        </div>

        <div class="info-card rezumat-promovare">
            <h3>Rolul Sportului Studențesc</h3>
            <p>Sportul Studențesc funcționează ca un for catalizator, având misiunea de a încuraja și promova studenții către activități fizice competitive și recreative. Prin parteneriatele cu universitățile de elită, oferim cadrul necesar în care educația și sportul se contopesc pentru a forma caractere puternice.</p>
        </div>

        <div class="stats-section">
            <h2 class="section-title">Statistici Performanță per Sport</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Sport</th>
                            <th>Echipe Înscrise</th>
                            <th>Rating Mediu</th>
                            <th>Total Sportivi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = sqlsrv_fetch_array($res_stats_sport, SQLSRV_FETCH_ASSOC)): ?>
                        <tr>
                            <td><strong><?php echo $row['sport']; ?></strong></td>
                            <td><?php echo $row['NrEchipe']; ?></td>
                            <td><span class="rating-tag"><?php echo number_format($row['RatingMediu'], 1); ?> ⭐</span></td>
                            <td><?php echo $row['TotalJucatori']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <h2 class="section-title" style="margin-top: 40px;">Distribuția Academică a Echipelor</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Universitate</th>
                            <th>Facultate</th>
                            <th>Nume Echipă</th>
                            <th>Rating</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = sqlsrv_fetch_array($res_ierarhie, SQLSRV_FETCH_ASSOC)): ?>
                        <tr>
                            <td><span class="uni-badge"><?php echo $row['Universitate']; ?></span></td>
                            <td><?php echo $row['Facultate']; ?></td>
                            <td><?php echo $row['Echipa']; ?></td>
                            <td><?php echo $row['rating']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>
</html>