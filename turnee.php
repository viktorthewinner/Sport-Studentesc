<?php 
require_once 'config.php'; 

if (!isset($conexiune) || $conexiune === null) {
    $conexiune = sqlsrv_connect($serverName, $connectionOptions);
}

if ($conexiune === false) {
    die("Eroare de conexiune: " . print_r(sqlsrv_errors(), true));
}


$sql_turnee = "SELECT id, nume, premiu, sport, data_inceput, data_sfarsit FROM [dbo].[Turneu] ORDER BY data_inceput ASC";
$res_turnee = sqlsrv_query($conexiune, $sql_turnee);

if ($res_turnee === false) {
    die(print_r(sqlsrv_errors(), true));
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Turnee - Sportul Studențesc</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="stylesheet" href="turnee.css">
    <script>
        // Funcția de expandare/restrangere
        function toggleMatches(id) {
            var box = document.getElementById('matches-' + id);
            if (box.style.display === 'none' || box.style.display === '') {
                box.style.display = 'block';
            } else {
                box.style.display = 'none';
            }
        }
    </script>
</head>
<body>

    <nav>
        <div class="nav-container">
            <div class="nav-logo">
                <a href="index.php"><img src="favicon.ico" alt="Logo" style="height:45px; border-radius:5px;"></a>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Acasa</a></li>
                <li class="dropdown">
                    <a href="activitate.php">Activitate &#9662;</a>
                    <div class="dropdown-content">
                        <a href="turnee.php">Turnee</a>
                        <a href="echipe.php">Echipe</a>
                    </div>
                </li>
                <li><a href="sportul-studentesc.php">Sportul Studentesc</a></li>
            </ul>
            <div class="login-navbar">
                <?php if (isset($is_loggedin) && $is_loggedin): ?>
                    <span style="color:#4caf50; font-weight:bold; margin-right:10px;">Salut, <?php echo htmlspecialchars($current_user); ?>!</span>
                    <form method="POST" action="config.php" style="display:inline;">
                        <button type="submit" name="logout_submit" style="background:#d32f2f; color:white; border:none; padding:8px 15px; border-radius:4px; cursor:pointer;">Logout</button>
                    </form>
                <?php else: ?>
                    <button onclick="location.href='index.php'" style="background:#ffca28; border:none; padding:8px 15px; border-radius:4px; font-weight:bold; cursor:pointer;">Login</button>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <h1 style="text-align: center; margin-bottom: 40px;">Calendar Competițional</h1>

        <div class="tournaments-grid">
            <?php while ($turneu = sqlsrv_fetch_array($res_turnee, SQLSRV_FETCH_ASSOC)): 
                $id_t = $turneu['id'];
                $dt_start = $turneu['data_inceput'];
                $dt_sfarsit = $turneu['data_sfarsit'];
                
                $zi_start = ($dt_start instanceof DateTime) ? $dt_start->format('d') : '??';
                $luna_start = ($dt_start instanceof DateTime) ? $dt_start->format('M') : '???';
                
                $interval = ($dt_start instanceof DateTime && $dt_sfarsit instanceof DateTime) 
                            ? $dt_start->format('d M') . " - " . $dt_sfarsit->format('d M Y') 
                            : "Perioadă nespecificată";
            ?>
                <div class="tournament-container" style="margin-bottom: 25px;">
                    <div class="tournament-card" onclick="toggleMatches(<?php echo $id_t; ?>)" style="cursor: pointer;">
                        <div class="date-badge">
                            <span class="day"><?php echo $zi_start; ?></span>
                            <span class="month"><?php echo $luna_start; ?></span>
                        </div>
                        <div class="tournament-info">
                            <span style="font-size: 0.75em; color: #777; font-weight: bold; text-transform: uppercase;">
                                🏆 <?php echo htmlspecialchars($turneu['sport']); ?>
                            </span>
                            <h3 style="margin: 5px 0; color: #1a1a1a;"><?php echo htmlspecialchars($turneu['nume']); ?></h3>
                            <p style="margin: 2px 0; font-size: 0.9em;">📅 <?php echo $interval; ?></p>
                            <p style="margin: 2px 0; font-size: 0.9em;">💰 Premiu: <strong><?php echo number_format($turneu['premiu'], 2); ?> RON</strong></p>
                            <div style="margin-top: 10px; color: #ffca28; font-size: 0.8em; font-weight: bold;">VEZI MECIURI PROGRAMATE ▼</div>
                        </div>
                    </div>

                    <div id="matches-<?php echo $id_t; ?>" class="matches-box" style="display: none; background: #fff; border: 1px solid #ddd; border-top: none; padding: 15px; border-radius: 0 0 10px 10px; margin: 0 5px;">
                        <h4 style="margin-top:0; border-bottom: 2px solid #ffca28; padding-bottom: 5px; font-size: 0.9em; color: #333;">Program Meciuri:</h4>
                        <ul style="list-style: none; padding: 0; margin: 0;">
                            <?php 
                            // Query EchipaMeci
                            $sql_meciuri = "
                                SELECT 
                                    m.data, m.ora, m.faza_turneu, m.stare_meci, m.locatie,
                                    (SELECT TOP 1 e.nume FROM EchipaMeci em JOIN Echipa e ON em.id_echipa = e.id WHERE em.id_meci = m.id ORDER BY e.id ASC) as Echipa1,
                                    (SELECT TOP 1 e.nume FROM EchipaMeci em JOIN Echipa e ON em.id_echipa = e.id WHERE em.id_meci = m.id ORDER BY e.id DESC) as Echipa2
                                FROM [dbo].[Meci] m
                                WHERE m.id_turneu = ?
                                ORDER BY m.data, m.ora";
                            
                            $params = array($id_t);
                            $res_meciuri = sqlsrv_query($conexiune, $sql_meciuri, $params);

                            if ($res_meciuri && sqlsrv_has_rows($res_meciuri)):
                                while ($meci = sqlsrv_fetch_array($res_meciuri, SQLSRV_FETCH_ASSOC)): 
                                    $data_m = ($meci['data'] instanceof DateTime) ? $meci['data']->format('d-m') : 'N/A';
                                    $ora_m = ($meci['ora'] instanceof DateTime) ? $meci['ora']->format('H:i') : 'N/A';
                            ?>
                                    <li style="padding: 12px 0; border-bottom: 1px dashed #eee; font-size: 0.85em;">
                                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                                            <span style="font-size: 1.05em;">
                                                <strong><?php echo htmlspecialchars($meci['Echipa1'] ?? 'TBD'); ?></strong> 
                                                <span style="color: #999; margin: 0 5px;">vs</span> 
                                                <strong><?php echo htmlspecialchars($meci['Echipa2'] ?? 'TBD'); ?></strong>
                                                <span style="margin: 0 10px; color: #ddd;">|</span> 
                                                <span style="color: #d32f2f; font-weight: bold; text-transform: uppercase; font-size: 0.85em;">
                                                    <?php echo htmlspecialchars($meci['stare_meci']); ?>
                                                </span>
                                            </span>
                                        </div>
                                        <div style="display: flex; justify-content: space-between; color: #777;">
                                            <span>📍 <?php echo htmlspecialchars($meci['locatie']); ?> (<?php echo htmlspecialchars($meci['faza_turneu']); ?>)</span>
                                            <span>🕒 <?php echo $data_m . " | " . $ora_m; ?></span>
                                        </div>
                                    </li>
                                <?php endwhile; 
                            else: ?>
                                <li style="color: #999; font-style: italic; padding: 10px 0;">Nu au fost găsite meciuri programate.</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
        
        <p style="text-align: center; margin-top: 40px;">
            <a href="index.php" style="color: #666; text-decoration: none; font-weight: bold;">&larr; Înapoi la Vizualizare Date</a>
        </p>
    </div>

</body>
</html>