<?php
session_start();
require_once 'config.php';

// Verificare rol Dispecer
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Dispatcher') {
    header("Location: index.php");
    exit();
}
$dispecerID = $_SESSION['userID'];
$mesaj = ""; $mesajTip = "";

// DELETE INTERVENTIE
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    
    // Ștergem legătura echipei
    $stmtLink = $conn->prepare("DELETE FROM interventiiechipe WHERE IdInterventie = ?");
    $stmtLink->bind_param("i", $id);
    $stmtLink->execute();
    $stmtLink->close();

    // Ștergem intervenția
    $stmt = $conn->prepare("DELETE FROM interventii WHERE IdInterventie = ? AND IdDispecer = ?");
    $stmt->bind_param("ii", $id, $dispecerID);
    
    if ($stmt->execute()) {
        $mesaj = "Intervenție ștearsă!"; $mesajTip = "ok";
    } else {
        $mesaj = "Eroare: " . $conn->error; $mesajTip = "error";
    }
    $stmt->close();
}

// INSERT / UPDATE INTERVENTIE
if (isset($_POST['save_interventie'])) {
    $idInterventie = $_POST['IdInterventie'] ?? '';
    $idApel = $_POST['IdApel'];
    $idEchipa = $_POST['IdEchipa'];
    $rezultat = $_POST['Rezultat'];

    if (empty($idInterventie)) {
        // --- INSERT ---
        $sql1 = "INSERT INTO interventii (IdDispecer, IdApel, Rezultat) VALUES (?, ?, ?)";
        $stmt1 = $conn->prepare($sql1);
        $stmt1->bind_param("iis", $dispecerID, $idApel, $rezultat);
        
        if ($stmt1->execute()) {
            $newId = $stmt1->insert_id;
            $sql2 = "INSERT INTO interventiiechipe (IdInterventie, IdEchipa, OraPlecare) VALUES (?, ?, NOW())";
            $stmt2 = $conn->prepare($sql2);
            $stmt2->bind_param("ii", $newId, $idEchipa);
            $stmt2->execute();
            $stmt2->close();
            
            $mesaj = "Echipaj trimis cu succes!"; $mesajTip = "ok";
        } else {
            $mesaj = "Eroare insert: " . $stmt1->error; $mesajTip = "error";
        }
        $stmt1->close();
    } else {
        // --- UPDATE ---
        $stmt = $conn->prepare("UPDATE interventii SET Rezultat=? WHERE IdInterventie=? AND IdDispecer=?");
        $stmt->bind_param("sii", $rezultat, $idInterventie, $dispecerID);
        $stmt->execute();
        $stmt->close();
        
        $stmtE = $conn->prepare("UPDATE interventiiechipe SET IdEchipa=? WHERE IdInterventie=?");
        $stmtE->bind_param("ii", $idEchipa, $idInterventie);
        $stmtE->execute();
        $stmtE->close();

        $mesaj = "Modificări salvate!"; $mesajTip = "ok";
    }
}

// Preluare datele pentru editare
$editRow = null;
if (isset($_GET['edit_id'])) {
    $sqlEdit = "SELECT I.*, IE.IdEchipa 
                FROM interventii I 
                LEFT JOIN interventiiechipe IE ON I.IdInterventie = IE.IdInterventie
                WHERE I.IdInterventie = ? AND I.IdDispecer = ?";
    $stmt = $conn->prepare($sqlEdit);
    $stmt->bind_param("ii", $_GET['edit_id'], $dispecerID);
    $stmt->execute();
    $editRow = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Lista Interventii cu Căutare
$cautare = isset($_GET['q']) ? "%" . $_GET['q'] . "%" : "%";
$sqlList = "SELECT I.IdInterventie, I.Rezultat,
                   A.NumeApelant, A.Oras, A.NrTelefon, A.DescriereApel,
                   E.Denumire as NumeEchipa,
                   IE.OraPlecare
            FROM interventii I
            JOIN apeluri A ON I.IdApel = A.IdApel
            LEFT JOIN interventiiechipe IE ON I.IdInterventie = IE.IdInterventie
            LEFT JOIN echipe E ON IE.IdEchipa = E.IdEchipa
            WHERE I.IdDispecer = ? 
            AND (A.NumeApelant LIKE ? OR A.Oras LIKE ? OR E.Denumire LIKE ?)
            ORDER BY I.IdInterventie DESC";

$stmtList = $conn->prepare($sqlList);
$stmtList->bind_param("isss", $dispecerID, $cautare, $cautare, $cautare);
$stmtList->execute();
$listRes = $stmtList->get_result();

// Statistici Dispecer
// Echipaje solicitate
$sqlStat1 = "SELECT E.Denumire, COUNT(*) as Total
             FROM interventiiechipe IE
             JOIN echipe E ON IE.IdEchipa = E.IdEchipa
             JOIN interventii I ON IE.IdInterventie = I.IdInterventie
             WHERE I.IdDispecer = $dispecerID 
             GROUP BY IE.IdEchipa 
             ORDER BY Total DESC 
             LIMIT 4";

$resStat1 = $conn->query($sqlStat1);

// Intervenții pe orașe
$sqlStat2 = "SELECT A.Oras, COUNT(*) as Total
             FROM interventii I
             JOIN apeluri A ON I.IdApel = A.IdApel
             WHERE I.IdDispecer = $dispecerID
             GROUP BY A.Oras ORDER BY Total DESC LIMIT 4";
$resStat2 = $conn->query($sqlStat2);

// Lista Apeluri și Echipaje pentru formulare
$resApeluri = $conn->query("SELECT IdApel, NumeApelant, Oras, DescriereApel FROM apeluri WHERE IdDispecer = $dispecerID ORDER BY IdApel DESC");
$resEchipe = $conn->query("SELECT IdEchipa, Denumire, Serviciu FROM echipe ORDER BY Denumire ASC");

// Interogare pentru Ultima Ieșire Echipaj
$sqlInfo1 = "SELECT E.Denumire, IE.OraPlecare 
             FROM interventiiechipe IE
             JOIN echipe E ON IE.IdEchipa = E.IdEchipa
             ORDER BY IE.OraPlecare DESC LIMIT 1";
$resInfo1 = $conn->query($sqlInfo1);
$lastTeam = $resInfo1->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Dispecer 112</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="operator.css">
</head>
<body>

    <div class="topbar">
        <div>
            <h2>Panou Dispecer: <?= htmlspecialchars($_SESSION['name']) ?></h2>
            <small>Gestionare Intervenții și Echipaje</small>
        </div>
        <a href="index.php" class="logout-btn">Deconectare</a>
    </div>

    <div style="background: #34495e; color: #bdc3c7; padding: 8px 20px; font-size: 13px; text-align: right; border-bottom: 2px solid #2c3e50;">
        <?php if($lastTeam): ?>
             <b>Ultima ieșire pe teren:</b> <?= htmlspecialchars($lastTeam['Denumire']) ?> 
            la ora <?= date('H:i', strtotime($lastTeam['OraPlecare'])) ?>
        <?php else: ?>
            Nu există ieșiri recente.
        <?php endif; ?>
    </div>
    <div class="container">
        
        <div class="card">
            <h3><?= $editRow ? "Modifică Intervenția" : "Intervenție Nouă" ?></h3>
            
            <?php if ($mesaj): ?>
                <div class="msg <?= $mesajTip ?>"><?= $mesaj ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="IdInterventie" value="<?= $editRow['IdInterventie'] ?? '' ?>">

                <label>Alege Cazul (Apel):</label>
                <select name="IdApel" required>
                    <option value="">-- Selectează un apel --</option>
                    <?php 
                    if($resApeluri) {
                        $resApeluri->data_seek(0);
                        while($ap = $resApeluri->fetch_assoc()): 
                            $selected = ($editRow && $editRow['IdApel'] == $ap['IdApel']) ? 'selected' : '';
                            $descScurta = $ap['DescriereApel'];
                            if (strlen($descScurta) > 35) {
                                $descScurta = substr($descScurta, 0, 35) . "...";
                            }
                    ?>
                        <option value="<?= $ap['IdApel'] ?>" <?= $selected ?>>
                            #<?= $ap['IdApel'] ?> <?= htmlspecialchars($ap['NumeApelant']) ?> 
                            (<?= htmlspecialchars($ap['Oras']) ?>) 
                            ➔ Problema: <?= htmlspecialchars($descScurta) ?>
                        </option>
                    <?php 
                        endwhile; 
                    }
                    ?>
                </select>

                <label>Alocă Echipajul:</label>
                <select name="IdEchipa" required>
                    <option value="">-- Alege Echipaj --</option>
                    <?php 
                    if($resEchipe) {
                        $resEchipe->data_seek(0);
                        while($ec = $resEchipe->fetch_assoc()): 
                            $selected = ($editRow && $editRow['IdEchipa'] == $ec['IdEchipa']) ? 'selected' : '';
                    ?>
                        <option value="<?= $ec['IdEchipa'] ?>" <?= $selected ?>>
                            <?= htmlspecialchars($ec['Denumire']) ?> (<?= htmlspecialchars($ec['Serviciu']) ?>)
                        </option>
                    <?php 
                        endwhile; 
                    }
                    ?>
                </select>

                <label>Rezultat:</label>
                <textarea name="Rezultat" placeholder="Ex: Echipaj plecat spre caz... / Pacient preluat..."><?= $editRow['Rezultat'] ?? '' ?></textarea>

                <button type="submit" name="save_interventie" class="btn btn-primary">
                    <?= $editRow ? "Salvează Modificările" : "Trimite Echipajul" ?>
                </button>
                
                <?php if ($editRow): ?>
                    <a href="dispatcher_page.php" class="btn btn-secondary">Anulează</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card">
            
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                <h3>Registru Intervenții</h3>
                <form method="GET" style="display:flex; gap:5px;">
                    <input type="text" name="q" placeholder="Caută apelant, oraș..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" style="margin:0; width:150px;">
                    <button type="submit" class="btn btn-primary btn-search">Caută</button>
                    <a href="dispatcher_page.php" class="btn btn-secondary btn-search" style="line-height:1.2;">X</a>
                </form>
            </div>

            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Ora Plecare</th>
                            <th>Caz (Apelant)</th>
                            <th>Echipaj</th>
                            <th>Rezultat/Status</th>
                            <th>Acțiuni</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $listRes->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['OraPlecare'] ? date('H:i', strtotime($row['OraPlecare'])) : '-' ?></td>
                            <td>
                                <b><?= htmlspecialchars($row['NumeApelant']) ?></b><br>
                                <small><?= htmlspecialchars($row['Oras']) ?></small>
                                <br><small style="color:#e74c3c; font-style:italic;">
                                    "<?= htmlspecialchars(substr($row['DescriereApel'] ?? '', 0, 20)) ?>..."
                                </small>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['NumeEchipa'] ?? 'Nealocat') ?>
                            </td>
                            <td style="max-width: 150px; font-size:13px; color:#555;">
                                <?= htmlspecialchars($row['Rezultat']) ?>
                            </td>
                            <td>
                                <a href="dispatcher_page.php?edit_id=<?= $row['IdInterventie'] ?>" style="color:#16a085; font-weight:bold; text-decoration:none;">Edit</a>
                                <span style="color:#ccc;">|</span>
                                <a href="dispatcher_page.php?delete_id=<?= $row['IdInterventie'] ?>" class="btn-del" 
                                   onclick="return confirm('Sigur ștergi intervenția?')">Șterge</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div class="stats-grid">
                <div class="stats-box">
                    <h3>Echipaje Solicitate</h3>
                    <?php if ($resStat1 && $resStat1->num_rows > 0): ?>
                        <ul>
                            <?php while($s1 = $resStat1->fetch_assoc()): ?>
                                <li>
                                    <?= htmlspecialchars($s1['Denumire']) ?>
                                    <b><?= $s1['Total'] ?></b>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php else: ?>
                        <p style="text-align:center; color:#888;">Fără date.</p>
                    <?php endif; ?>
                </div>

                <div class="stats-box" style="border-left-color: #2980b9;">
                    <h3>Intervenții pe Orașe</h3>
                    <?php if ($resStat2 && $resStat2->num_rows > 0): ?>
                        <ul>
                            <?php while($s2 = $resStat2->fetch_assoc()): ?>
                                <li>
                                    <?= htmlspecialchars($s2['Oras']) ?>
                                    <b style="background: #d6eaf8; color: #2980b9;"><?= $s2['Total'] ?></b>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php else: ?>
                        <p style="text-align:center; color:#888;">Fără date.</p>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>

</body>
</html>