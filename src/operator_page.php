<?php
session_start();
require_once 'config.php';

// Verificare autentificare și rol
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Operator') {
    header("Location: index.php");
    exit();
}
$operatorUserId = $_SESSION['userID'];
$mesaj = "";
$mesajTip = ""; // 'ok' sau 'error'

// DELETE APEL
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM Apeluri WHERE IdApel = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $mesaj = "Apel șters cu succes!";
        $mesajTip = "ok";
    } else {
        $mesaj = "Eroare la ștergere: " . $conn->error;
        $mesajTip = "error";
    }
    $stmt->close();
}

// INSERT / UPDATE APEL
if (isset($_POST['save_call'])) {
    $idApel = $_POST['IdApel'] ?? '';
    $nume = $_POST['NumeApelant'];
    $telefon = $_POST['NrTelefon'];
    $oras = $_POST['Oras'];
    $descriere = $_POST['DescriereApel'];
    $idDispecer = !empty($_POST['IdDispecer']) ? $_POST['IdDispecer'] : null;

    if (empty($idApel)) {
        // INSERT
        $sql = "INSERT INTO Apeluri (IdOperator, IdDispecer, NumeApelant, NrTelefon, Oras, DescriereApel, OraApel) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iissss", $operatorUserId, $idDispecer, $nume, $telefon, $oras, $descriere);
    } else {
        // UPDATE
        $sql = "UPDATE Apeluri SET IdDispecer=?, NumeApelant=?, NrTelefon=?, Oras=?, DescriereApel=? WHERE IdApel=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issssi", $idDispecer, $nume, $telefon, $oras, $descriere, $idApel);
    }

    if ($stmt->execute()) {
        $mesaj = "Salvare reușită!";
        $mesajTip = "ok";
    } else {
        $mesaj = "Eroare SQL: " . $stmt->error;
        $mesajTip = "error";
    }
    $stmt->close();
}

// Preluare datele pentru editare
$editRow = null;
if (isset($_GET['edit_id'])) {
    $stmt = $conn->prepare("SELECT * FROM Apeluri WHERE IdApel = ?");
    $stmt->bind_param("i", $_GET['edit_id']);
    $stmt->execute();
    $editRow = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// SELECT Lista Apeluri cu Căutare
$cautare = isset($_GET['q']) ? "%" . $_GET['q'] . "%" : "%";

$sqlList = "SELECT A.*, 
                   Op.Name AS NumeOperator, 
                   Disp.Name AS NumeDispecer
            FROM Apeluri A
            LEFT JOIN users Op ON A.IdOperator = Op.userID
            LEFT JOIN users Disp ON A.IdDispecer = Disp.userID
            WHERE A.NumeApelant LIKE ? OR A.Oras LIKE ?
            ORDER BY A.OraApel DESC";

$stmtList = $conn->prepare($sqlList);
$stmtList->bind_param("ss", $cautare, $cautare);
$stmtList->execute();
$listRes = $stmtList->get_result();

// Statistici Operator
// Apeluri pe ore
$sqlStat1 = "SELECT HOUR(OraApel) AS ora, COUNT(*) AS total_apeluri
             FROM apeluri
             WHERE IdOperator = ?
             GROUP BY HOUR(OraApel)
             ORDER BY ora ASC LIMIT 4";
$stmtStat1 = $conn->prepare($sqlStat1);
$stmtStat1->bind_param("i", $operatorUserId); // Folosim ID-ul operatorului logat
$stmtStat1->execute();
$resStat1 = $stmtStat1->get_result();

// Top Dispeceri colaboratori
$sqlStat2 = "SELECT D.Name, D.Surname, COUNT(*) as Total
             FROM Apeluri A
             JOIN users D ON A.IdDispecer = D.userID
             WHERE A.IdOperator = ?
             GROUP BY A.IdDispecer
             ORDER BY Total DESC
             LIMIT 4";

$stmtStat2 = $conn->prepare($sqlStat2);
$stmtStat2->bind_param("i", $operatorUserId);
$stmtStat2->execute();
$resStat2 = $stmtStat2->get_result();

// Lista Dispeceri pentru dropdown
$resDispeceri = $conn->query("SELECT userID, Name FROM users WHERE Role='Dispatcher'");

// Selecteaza ultimul apel alocat si numele dispecerului
$sqlInfo = "SELECT A.NumeApelant, U.Name, A.OraApel
            FROM Apeluri A
            JOIN users U ON A.IdDispecer = U.userID
            WHERE A.IdOperator = ?
            ORDER BY A.OraApel DESC LIMIT 1";

$stmtInfo = $conn->prepare($sqlInfo);
$stmtInfo->bind_param("i", $operatorUserId); // Parametru variabil 
$stmtInfo->execute();
$lastCallInfo = $stmtInfo->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Operator 112</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="operator.css">
</head>
<body>

    <div class="topbar">
        <div>
            <h2>Panou Operator: <?= htmlspecialchars($_SESSION['name']) ?></h2>
            <small><?= htmlspecialchars($_SESSION['email']) ?></small>
        </div>
        <a href="index.php" class="logout-btn">Deconectare</a>
    </div>

    <div style="background: #34495e; color: #bdc3c7; padding: 8px 20px; font-size: 13px; text-align: right; border-bottom: 2px solid #2c3e50;">
        <?php if($lastCallInfo): ?>
             <b>Ultimul apel procesat:</b> <?= htmlspecialchars($lastCallInfo['NumeApelant']) ?>
            ➔ Alocat către: <u><?= htmlspecialchars($lastCallInfo['Name']) ?></u>
            (<?= date('H:i', strtotime($lastCallInfo['OraApel'])) ?>)
        <?php else: ?>
            Nu există apeluri procesate recent.
        <?php endif; ?>
    </div>
    <div class="container">
        
        <div class="card">
            <h3><?= $editRow ? "Editează Apelul" : "Adaugă Apel Nou" ?></h3>
            
            <?php if ($mesaj): ?>
                <div class="msg <?= $mesajTip ?>"><?= $mesaj ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="IdApel" value="<?= $editRow['IdApel'] ?? '' ?>">

                <label>Nume Apelant *</label>
                <input type="text" name="NumeApelant" value="<?= $editRow['NumeApelant'] ?? '' ?>" required placeholder="Numele persoanei...">

                <label>Telefon *</label>
                <input type="text" name="NrTelefon" value="<?= $editRow['NrTelefon'] ?? '' ?>" required placeholder="07xxxxxxxx">

                <label>Oraș</label>
                <input type="text" name="Oras" value="<?= $editRow['Oras'] ?? '' ?>" placeholder="Localitatea...">

                <label>Descriere Apel</label>
                <textarea name="DescriereApel" placeholder="Detalii urgență..."><?= $editRow['DescriereApel'] ?? '' ?></textarea>

                <label>Alocă Dispecer (Opțional)</label>
                <select name="IdDispecer">
                    <option value="">-- Fără Dispecer --</option>
                    <?php 
                    // Resetam pointerul pentru a refolosi lista daca e nevoie
                    $resDispeceri->data_seek(0); 
                    while($d = $resDispeceri->fetch_assoc()): 
                    ?>
                        <option value="<?= $d['userID'] ?>" 
                            <?= ($editRow && $editRow['IdDispecer'] == $d['userID']) ? 'selected' : '' ?>>
                            <?= $d['Name'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <button type="submit" name="save_call" class="btn btn-primary">
                    <?= $editRow ? "Salvează Modificările" : "Adaugă Apel" ?>
                </button>
                
                <?php if ($editRow): ?>
                    <a href="operator_page.php" class="btn btn-secondary">Anulează Editarea</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                <h3>Lista Apeluri</h3>
                
                <form method="GET" style="display:flex; gap:5px;">
                    <input type="text" name="q" placeholder="Caută..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" style="margin:0; width:150px;">
                    <button type="submit" class="btn btn-primary btn-search">Caută</button>
                    <a href="operator_page.php" class="btn btn-secondary btn-search" style="line-height:1.2;">X</a>
                </form>
            </div>

            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Ora</th>
                            <th>Nume</th>
                            <th>Tel</th>
                            <th>Oraș</th>
                            <th>Dispecer</th>
                            <th>Acțiuni</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $listRes->fetch_assoc()): ?>
                        <tr>
                            <td><?= date('H:i', strtotime($row['OraApel'])) ?></td>
                            <td><?= htmlspecialchars($row['NumeApelant']) ?></td>
                            <td><?= htmlspecialchars($row['NrTelefon']) ?></td>
                            <td><?= htmlspecialchars($row['Oras']) ?></td>
                            
                            <td style="color: <?= $row['NumeDispecer'] ? 'green' : '#999' ?>">
                                <?= htmlspecialchars($row['NumeDispecer'] ?? 'Nealocat') ?>
                            </td>
                            
                            <td>
                                <a href="operator_page.php?edit_id=<?= $row['IdApel'] ?>" style="color:#3182ce; font-weight:bold; text-decoration:none;">Edit</a>
                                <span style="color:#ccc;">|</span>
                                <a href="operator_page.php?delete_id=<?= $row['IdApel'] ?>" class="btn-del" 
                                   onclick="return confirm('Sigur ștergi apelul?')">Șterge</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div class="stats-grid">

                <div class="stats-box" style="border-left-color: #CD2C58;">
                    <h3>Activitatea pe ore</h3>
                    <?php if ($resStat1->num_rows > 0): ?>
                        <ul>
                            <?php while($s2 = $resStat1->fetch_assoc()): ?>
                                <li>
                                    <?php 
                                        $oraStart = str_pad($s2['ora'], 2, "0", STR_PAD_LEFT) . ":00";
                                        $oraEnd   = str_pad($s2['ora'] + 1, 2, "0", STR_PAD_LEFT) . ":00";
                                    ?>
                                    <span>Interval <b><?= $oraStart ?> - <?= $oraEnd ?></b></span>
                                    <b style="background: #FFE6D4; color: #CD2C58;"><?= $s2['total_apeluri'] ?> apeluri</b>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php else: ?>
                        <p style="text-align:center; color:#888; margin-top:10px;">Nu ai preluat apeluri încă.</p>
                    <?php endif; ?>
                </div>

                <div class="stats-box" style="border-left-color: #27ae60;">
                    <h3>Top Dispeceri Colaboratori</h3>
                    <?php if ($resStat2->num_rows > 0): ?>
                        <ul>
                            <?php while($s2 = $resStat2->fetch_assoc()): ?>
                                <li>
                                    <?= htmlspecialchars($s2['Name'] . " " . $s2['Surname']) ?>
                                    <b style="background: #d4edda; color: #155724;"><?= $s2['Total'] ?> apeluri</b>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php else: ?>
                        <p style="text-align:center; color:#888; margin-top:10px;">Nu ai alocat dispeceri încă.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</body>
</html>