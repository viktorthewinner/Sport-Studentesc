<?php 
require_once 'config.php'; 

// Conexiune automată la baza de date
if (!isset($conexiune) || $conexiune === null) {
    $conexiune = sqlsrv_connect($serverName, $connectionOptions);
}

if ($conexiune === false) {
    die("Eroare de conexiune: " . print_r(sqlsrv_errors(), true));
}

// Preluare filtre din URL
$sport_filtru = $_GET['sport'] ?? '';
$min_juc = $_GET['min_jucatori'] ?? '';
$max_juc = $_GET['max_jucatori'] ?? '';

// Construirea query-ului dinamic
$sql_echipe = "SELECT * FROM [dbo].[Echipa] WHERE 1=1";
$params = array();

if (!empty($sport_filtru)) {
    $sql_echipe .= " AND sport = ?";
    $params[] = $sport_filtru;
}
if (!empty($min_juc)) {
    $sql_echipe .= " AND numar_jucatori >= ?";
    $params[] = (int)$min_juc;
}
if (!empty($max_juc)) {
    $sql_echipe .= " AND numar_jucatori <= ?";
    $params[] = (int)$max_juc;
}

$res_echipe = sqlsrv_query($conexiune, $sql_echipe, $params);
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Echipe - Sportul Studențesc</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="stylesheet" href="echipe.css">
    <script>
        function togglePlayers(id) {
            // Închidem alte liste deschise pentru a nu se suprapune haotic
            var allBoxes = document.querySelectorAll('.players-list');
            allBoxes.forEach(function(box) {
                if (box.id !== 'players-' + id) {
                    box.style.display = 'none';
                }
            });

            var targetBox = document.getElementById('players-' + id);
            if (targetBox.style.display === 'none' || targetBox.style.display === '') {
                targetBox.style.display = 'block';
            } else {
                targetBox.style.display = 'none';
            }
        }
    </script>
</head>
<body>

    <nav>
        <div class="nav-container">
            <div class="nav-logo">
                <a href="index.php"><img src="favicon.ico" alt="Logo"></a>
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
                    <span style="color:#4caf50; font-weight:bold; margin-right:10px;">Salut!</span>
                    <form method="POST" action="config.php" style="display:inline;">
                        <button type="submit" name="logout_submit" class="btn-logout-header">Logout</button>
                    </form>
                <?php else: ?>
                    <button onclick="location.href='index.php'" class="btn-login-header">Login</button>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div style="text-align: center; margin-bottom: 30px;">
            <h1>Echipele Noastre</h1>
            <p style="color: #666;">Folosiți filtrele pentru a găsi lotul dorit.</p>
        </div>

        <form method="GET" class="search-container">
            <select name="sport">
                <option value="">Toate Sporturile</option>
                <option value="Baschet" <?php if($sport_filtru == 'Baschet') echo 'selected'; ?>>Baschet</option>
                <option value="Fotbal" <?php if($sport_filtru == 'Fotbal') echo 'selected'; ?>>Fotbal</option>
                <option value="Volei" <?php if($sport_filtru == 'Volei') echo 'selected'; ?>>Volei</option>
                <option value="Handbal" <?php if($sport_filtru == 'Handbal') echo 'selected'; ?>>Handbal</option>
                <option value="Tenis" <?php if($sport_filtru == 'Tenis') echo 'selected'; ?>>Tenis</option>
            </select>
            <input type="number" name="min_jucatori" placeholder="Min. Jucători" value="<?php echo htmlspecialchars($min_juc); ?>">
            <input type="number" name="max_jucatori" placeholder="Max. Jucători" value="<?php echo htmlspecialchars($max_juc); ?>">
            <button type="submit">Caută</button>
            <button type="button" onclick="location.href='echipe.php'" style="background:#eee; color:#333; padding:10px 15px; border-radius:6px; border:none; cursor:pointer;">Reset</button>
        </form>

        <br><br>

        

        <div class="teams-container">
            <?php 
            if ($res_echipe && sqlsrv_has_rows($res_echipe)):
                while ($echipa = sqlsrv_fetch_array($res_echipe, SQLSRV_FETCH_ASSOC)): 
                    $id_e = $echipa['id'];
            ?>
                <div class="team-card">
                    <div class="team-icon">👕</div>
                    <h3><?php echo htmlspecialchars($echipa['nume']); ?></h3>
                    <p>Sport: <strong><?php echo htmlspecialchars($echipa['sport']); ?></strong></p>
                    
                    <div class="stats-row">
                        <div class="stat-item">
                            <span class="stat-value"><?php echo $echipa['numar_jucatori']; ?></span>
                            <span class="stat-label">Jucători</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-value"><?php echo $echipa['rating']; ?>⭐</span>
                            <span class="stat-label">Rating</span>
                        </div>
                    </div>

                    <button class="btn-lot" onclick="togglePlayers(<?php echo $id_e; ?>)">
                        Vezi Lot Jucători Înscriși ▼
                    </button>

                    <div id="players-<?php echo $id_e; ?>" class="players-list">
                        <h4 style="margin-top:0; border-bottom: 2px solid #ffca28; padding-bottom: 5px; font-size: 0.9em; text-align: left;">Lot Sportivi Înscriși:</h4>
                        <div class="players-scroll">
                            <?php 
                            $sql_j = "SELECT j.nume, ej.vechime, ej.pozitie 
                                      FROM [dbo].[Jucator] j
                                      JOIN [dbo].[EchipaJucator] ej ON j.id = ej.id_jucator
                                      WHERE ej.id_echipa = ?";
                            $res_j = sqlsrv_query($conexiune, $sql_j, array($id_e));

                            if ($res_j && sqlsrv_has_rows($res_j)):
                                while ($j = sqlsrv_fetch_array($res_j, SQLSRV_FETCH_ASSOC)): ?>
                                    <div class="player-item">
                                        <span><strong><?php echo htmlspecialchars($j['nume']); ?></strong> (<?php echo htmlspecialchars($j['pozitie'] ?? 'N/A'); ?>)</span>
                                        <span class="vechime-tag"><?php echo $j['vechime']; ?> ani exp.</span>
                                    </div>
                                <?php endwhile;
                            else: ?>
                                <p style="color:#999; font-size:0.8em; margin: 10px 0;">Niciun jucător înscris.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; else: ?>
                <p style="text-align:center; width:100%;">Nicio echipă găsită.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>