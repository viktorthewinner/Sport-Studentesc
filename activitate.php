<?php 
require_once 'config.php'; 

if (!isset($conexiune) || $conexiune === null) {
    $conexiune = sqlsrv_connect($serverName, $connectionOptions);
}

$is_admin = ($is_loggedin && $current_user === 'admin');
$admin_msg = "";

if (isset($_GET['success'])) {
    $admin_msg = "<p class='success-msg'>Operațiune realizată cu succes!</p>";
}

if ($is_admin && isset($_POST['delete_submit'])) {
    $tabel = $_POST['table_to_manage'];
    $id_to_delete = $_POST['item_id']; // ID-ul vine acum din dropdown

    $tabele_permise = ['Universitate', 'Facultate', 'Echipa', 'Jucator', 'Turneu', 'Meci', 'EchipaJucator', 'EchipaMeci'];
    
    if (in_array($tabel, $tabele_permise) && !empty($id_to_delete)) {
        $sql_del = "DELETE FROM [dbo].[$tabel] WHERE id = ?";
        $stmt_del = sqlsrv_query($conexiune, $sql_del, array($id_to_delete));

        if ($stmt_del) {
            $admin_msg = "<p class='success-msg'>Elementul a fost șters din $tabel.</p>";
        } else {
            $admin_msg = "<p class='error-msg-admin'>Eroare: Nu s-a putut șterge. Probabil elementul este folosit în alte tabele.</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activitate - Sportul Studențesc</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="stylesheet" href="activitate.css">
    
    <script>
        function loadInsertForm() {
            const table = document.getElementById('table_select_add').value;
            const container = document.getElementById('dynamic-insert-container');
            const fieldsDiv = document.getElementById('form-fields');
            const hiddenTable = document.getElementById('hidden_target_table');
            
            if(table === "") return;

            fieldsDiv.innerHTML = "<p>Se încarcă structura...</p>";
            container.style.display = 'block';
            hiddenTable.value = table;
            document.getElementById('insert-title').innerText = "Adăugare în: " + table;

            fetch('get_table_structure.php?table=' + table)
                .then(response => response.text())
                .then(data => { fieldsDiv.innerHTML = data; });
        }

        function loadDeleteItems() {
            const table = document.getElementById('table_select_del').value;
            const container = document.getElementById('delete-dropdown-wrapper');
            
            if(table === "") {
                container.innerHTML = "";
                return;
            }

            container.innerHTML = "<p style='font-size:0.8em;'>Se încarcă lista de elemente...</p>";

            fetch('get_items_for_delete.php?table=' + table)
                .then(response => response.text())
                .then(data => {
                    container.innerHTML = data;
                });
        }
    </script>
</head>
<body>

    <nav>
        <div class="nav-container">
            <div class="nav-logo">
                <a href="index.php"><img src="favicon.ico" alt="Logo" class="logo-img"></a>
            </div>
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
            <div class="login-navbar">
                <?php if ($is_loggedin): ?>
                    <span style="color:#4caf50; font-weight:bold; margin-right:10px;">Salut, <?php echo htmlspecialchars($current_user); ?>!</span>
                    <form method="POST" style="display:inline;">
                        <button type="submit" name="logout_submit" class="btn-logout">Logout</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="activity-header">
            <h1>Activitate Sportivă</h1>
            <p>Explorați competițiile sau gestionați datele sistemului.</p>
        </div>

        <div class="grid-container">
            <div class="card">
                <div class="card-icon">🏆</div>
                <h3>Turnee</h3>
                <p>Calendarul competițiilor și rezultatele meciurilor.</p>
                <a href="turnee.php" class="btn-link">Vezi Turneele</a>
            </div>

            <div class="card">
                <div class="card-icon">⚽</div>
                <h3>Echipe</h3>
                <p>Loturile de jucători și performanțele pe facultăți.</p>
                <a href="echipe.php" class="btn-link">Vezi Echipele</a>
            </div>
        </div>

        <div class="stats-container" style="margin-top: 50px; padding: 25px; background: #fff; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <h2 style="color: #1a1a1a; border-bottom: 2px solid #ffca28; padding-bottom: 10px; margin-bottom: 20px;">
                📊 Analiză Performanță pe Discipline (Subcerere complexă)
            </h2>
            <p style="color: #666; font-size: 0.9em; margin-bottom: 20px;">
                *Acest raport utilizează un tabel derivat pentru a calcula media rating-ului și totalul jucătorilor doar pentru echipele afiliate primei universități din sistem.
            </p>

            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background-color: #f8f9fa; border-bottom: 2px solid #eee;">
                        <th style="padding: 15px;">Disciplină Sportivă</th>
                        <th style="padding: 15px;">Număr Echipe</th>
                        <th style="padding: 15px;">Rating Mediu</th>
                        <th style="padding: 15px;">Total Jucători Alocați</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql_complex = "
                        SELECT 
                            T.sport, 
                            COUNT(T.id) as NrEchipe, 
                            AVG(T.rating) as RatingMediu,
                            SUM(T.numar_jucatori) as TotalJucatori
                        FROM (
                            SELECT id, sport, rating, numar_jucatori 
                            FROM Echipa 
                            WHERE id_facultate IN (
                                SELECT id 
                                FROM Facultate 
                                WHERE id_universitate = (SELECT TOP 1 id FROM Universitate ORDER BY id ASC)
                            )
                        ) AS T
                        GROUP BY T.sport";

                    $res_complex = sqlsrv_query($conexiune, $sql_complex);

                    if ($res_complex === false) {
                        echo "<tr><td colspan='4'>Eroare la încărcarea statisticilor.</td></tr>";
                    } else {
                        $has_data = false;
                        while ($row = sqlsrv_fetch_array($res_complex, SQLSRV_FETCH_ASSOC)) {
                            $has_data = true;
                            echo "<tr style='border-bottom: 1px solid #eee;'>";
                            echo "<td style='padding: 15px; font-weight: bold; color: #2e7d32;'>" . htmlspecialchars($row['sport']) . "</td>";
                            echo "<td style='padding: 15px;'>" . $row['NrEchipe'] . "</td>";
                            echo "<td style='padding: 15px;'>" . number_format($row['RatingMediu'], 2) . " ⭐</td>";
                            echo "<td style='padding: 15px;'>" . ($row['TotalJucatori'] ?? 0) . " sportivi</td>";
                            echo "</tr>";
                        }
                        
                        if (!$has_data) {
                            echo "<tr><td colspan='4' style='padding: 20px; text-align: center; color: #999;'>Nu există date suficiente pentru această analiză.</td></tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <?php if ($is_admin): ?>
        <div class="admin-section">
            <hr>
            <h2>🛡️ Consola de Administrare</h2>
            <?php echo $admin_msg; ?>
            
            <div class="admin-controls">
                <div class="admin-box">
                    <label>Pas 1: Alege tabelul pentru <b>ADĂUGARE</b>:</label>
                    <select id="table_select_add">
                        <option value="">-- Selectează Tabel --</option>
                        <option value="Universitate">Universitate</option>
                        <option value="Facultate">Facultate</option>
                        <option value="Echipa">Echipa</option>
                        <option value="Jucator">Jucator</option>
                        <option value="Turneu">Turneu</option>
                        <option value="Meci">Meci</option>
                        <option value="EchipaJucator">Înscriere Jucător în Echipă</option>
                        <option value="EchipaMeci">Programare Meci</option>
                    </select>
                    <button type="button" class="btn-admin-add" onclick="loadInsertForm()">Generează Formular</button>
                </div>

                <form method="POST" class="admin-box">
                    <label>Pas 1: Alege tabelul pentru <b>ȘTERGERE</b>:</label>
                    <select name="table_to_manage" id="table_select_del" onchange="loadDeleteItems()" required>
                        <option value="">-- Selectează Tabel --</option>
                        <option value="Universitate">Universitate</option>
                        <option value="Facultate">Facultate</option>
                        <option value="Echipa">Echipa</option>
                        <option value="Jucator">Jucator</option>
                        <option value="Turneu">Turneu</option>
                        <option value="Meci">Meci</option>
                        <option value="EchipaJucator">Legătură Echipa-Jucător</option>
                    </select>
                    
                    <div id="delete-dropdown-wrapper" style="margin: 10px 0;">
                        </div>

                    <button type="submit" name="delete_submit" class="btn-admin-del" onclick="return confirm('Sigur doriți să ștergeți acest element?')">Elimină Instanța</button>
                </form>
            </div>

            <div id="dynamic-insert-container" style="display: none; margin-top: 30px;">
                <div class="admin-box" style="width: 100%; border: 2px solid #2e7d32;">
                    <h3 id="insert-title" style="color: #2e7d32;">Introduceți Datele</h3>
                    <form action="admin_insert_process.php" method="POST">
                        <input type="hidden" name="target_table" id="hidden_target_table">
                        <div id="form-fields" class="form-fields-grid">
                            </div>
                        <button type="submit" class="btn-admin-add" style="margin-top:20px; width: auto; padding: 12px 40px;">Salvează în Baza de Date</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="footer-note">
            <p>Navigați înapoi la <a href="index.php">Pagina Principală</a>.</p>
        </div>
    </div>

</body>
</html>