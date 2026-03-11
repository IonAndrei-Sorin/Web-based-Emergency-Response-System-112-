<?php
session_start();
require_once 'config.php';

// Verificare rol Administrator
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Administrator') {
    header("Location: index.php");
    exit();
}

$mesaj = ""; $mesajTip = "";
// Determinăm ce tab este activ (implicit 'users')
$activeTab = $_GET['tab'] ?? 'users'; 

// DELETE
if (isset($_GET['delete_id']) && isset($_GET['type'])) {
    $id = (int)$_GET['delete_id'];
    $type = $_GET['type'];
    
    if ($type == 'user') {
        // Nu permite ștergerea propriului cont
        if ($id == $_SESSION['userID']) {
            $mesaj = "Nu îți poți șterge propriul cont!"; $mesajTip = "error";
        } else {
            $conn->query("DELETE FROM users WHERE userID = $id");
            $mesaj = "Utilizator șters!"; $mesajTip = "ok";
        }
    } elseif ($type == 'team') {
        $conn->query("DELETE FROM echipe WHERE IdEchipa = $id");
        $mesaj = "Echipă ștearsă!"; $mesajTip = "ok";
    } elseif ($type == 'member') {
        $conn->query("DELETE FROM membri WHERE IdMembru = $id");
        $mesaj = "Membru șters!"; $mesajTip = "ok";
    }
}

// INSERT / UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Salvare Utilizator
    if (isset($_POST['save_user'])) {
        $uid = $_POST['userID'] ?? '';
        $nume = $_POST['Name'];
        $prenume = $_POST['Surname'];
        $email = $_POST['Email'];
        $role = $_POST['Role'];
        $pass = $_POST['Password'];

        if (empty($uid)) {
            // INSERT 
            if(empty($pass)) {
                $mesaj = "Parola este obligatorie la creare!"; $mesajTip = "error";
            } else {
                $hashed = password_hash($pass, PASSWORD_DEFAULT); // Criptare
                $stmt = $conn->prepare("INSERT INTO users (Name, Surname, Email, Password, Role) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $nume, $prenume, $email, $hashed, $role);
                $stmt->execute() ? $mesaj="Utilizator creat!" : $mesaj="Eroare: ".$conn->error;
                $mesajTip = $stmt->error ? "error" : "ok";
            }
        } else {
            // UPDATE
            if (!empty($pass)) {
                $hashed = password_hash($pass, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET Name=?, Surname=?, Email=?, Role=?, Password=? WHERE userID=?");
                $stmt->bind_param("sssssi", $nume, $prenume, $email, $role, $hashed, $uid);
            } else {
                $stmt = $conn->prepare("UPDATE users SET Name=?, Surname=?, Email=?, Role=? WHERE userID=?");
                $stmt->bind_param("ssssi", $nume, $prenume, $email, $role, $uid);
            }
            $stmt->execute();
            $mesaj = "Utilizator actualizat!"; $mesajTip = "ok";
        }
    }

    // Salvare Echipă
    if (isset($_POST['save_team'])) {
        $tid = $_POST['IdEchipa'] ?? '';
        $den = $_POST['Denumire'];
        $srv = $_POST['Serviciu'];
        $loc = $_POST['Locatie'];

        if (empty($tid)) {
            $stmt = $conn->prepare("INSERT INTO echipe (Denumire, Serviciu, Locatie) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $den, $srv, $loc);
        } else {
            $stmt = $conn->prepare("UPDATE echipe SET Denumire=?, Serviciu=?, Locatie=? WHERE IdEchipa=?");
            $stmt->bind_param("sssi", $den, $srv, $loc, $tid);
        }
        $stmt->execute();
        $mesaj = "Echipă salvată!"; $mesajTip = "ok";
    }

    // Salvare Membru
    if (isset($_POST['save_member'])) {
        $mid = $_POST['IdMembru'] ?? '';
        $eid = $_POST['IdEchipa'];
        $mnume = $_POST['Nume'];
        $mprenume = $_POST['Prenume'];
        $func = $_POST['Functie'];

        if (empty($mid)) {
            $stmt = $conn->prepare("INSERT INTO membri (IdEchipa, Nume, Prenume, Functie) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isss", $eid, $mnume, $mprenume, $func);
        } else {
            $stmt = $conn->prepare("UPDATE membri SET IdEchipa=?, Nume=?, Prenume=?, Functie=? WHERE IdMembru=?");
            $stmt->bind_param("isssi", $eid, $mnume, $mprenume, $func, $mid);
        }
        $stmt->execute();
        $mesaj = "Membru salvat!"; $mesajTip = "ok";
    }
}

// Preluare datele pentru editare
$editRow = null;
if (isset($_GET['edit_id']) && isset($_GET['type'])) {
    $eid = (int)$_GET['edit_id'];
    if ($_GET['type'] == 'user') $editRow = $conn->query("SELECT * FROM users WHERE userID=$eid")->fetch_assoc();
    if ($_GET['type'] == 'team') $editRow = $conn->query("SELECT * FROM echipe WHERE IdEchipa=$eid")->fetch_assoc();
    if ($_GET['type'] == 'member') $editRow = $conn->query("SELECT * FROM membri WHERE IdMembru=$eid")->fetch_assoc();
}

// Listare date
// În funcție de tab-ul activ, încărcăm datele necesare
$listData = [];
if ($activeTab == 'users') {
    $listData = $conn->query("SELECT * FROM users ORDER BY Role, Name");
} elseif ($activeTab == 'teams') {
    $listData = $conn->query("SELECT * FROM echipe ORDER BY Denumire");
} elseif ($activeTab == 'members') {
    $listData = $conn->query("SELECT M.*, E.Denumire as NumeEchipa 
                              FROM membri M 
                              LEFT JOIN echipe E ON M.IdEchipa = E.IdEchipa 
                              ORDER BY M.Nume");
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="operator.css?v=<?= time(); ?>"> 
</head>
<body>

    <div class="topbar" style="background: #2c3e50;"> <div>
            <h2>Panou Administrator: <?= htmlspecialchars($_SESSION['name']) ?></h2>
            <small>Control Total</small>
        </div>
        <a href="index.php" class="logout-btn">Deconectare</a>
    </div>

    <div class="container">
        
        <div style="grid-column: 1 / -1;">
            <div class="admin-nav">
                <a href="?tab=users" class="<?= $activeTab=='users'?'active':'' ?>">👥 Utilizatori (Op/Disp)</a>
                <a href="?tab=teams" class="<?= $activeTab=='teams'?'active':'' ?>">🚑 Echipe</a>
                <a href="?tab=members" class="<?= $activeTab=='members'?'active':'' ?>">👨‍🚒 Membri Echipe</a>
            </div>
        </div>

        <div class="card">
            <?php if ($mesaj): ?>
                <div class="msg <?= $mesajTip ?>"><?= $mesaj ?></div>
            <?php endif; ?>

            <?php if ($activeTab == 'users'): ?>
                <h3><?= $editRow ? "Editează Utilizator" : "Adaugă Utilizator Nou" ?></h3>
                <form method="POST">
                    <input type="hidden" name="userID" value="<?= $editRow['userID'] ?? '' ?>">
                    
                    <label>Nume</label>
                    <input type="text" name="Name" value="<?= $editRow['Name'] ?? '' ?>" required>
                    
                    <label>Prenume</label>
                    <input type="text" name="Surname" value="<?= $editRow['Surname'] ?? '' ?>" required>
                    
                    <label>Email</label>
                    <input type="email" name="Email" value="<?= $editRow['Email'] ?? '' ?>" required>

                    <label>Rol</label>
                    <select name="Role">
                        <option value="Operator" <?= ($editRow && $editRow['Role']=='Operator')?'selected':'' ?>>Operator 112</option>
                        <option value="Dispatcher" <?= ($editRow && $editRow['Role']=='Dispatcher')?'selected':'' ?>>Dispecer</option>
                        <option value="Administrator" <?= ($editRow && $editRow['Role']=='Administrator')?'selected':'' ?>>Administrator</option>
                    </select>

                    <label>Parolă <?= $editRow ? '(Lasă gol pentru a nu schimba)' : '*' ?></label>
                    <input type="password" name="Password" placeholder="******">

                    <button type="submit" name="save_user" class="btn btn-primary" style="background:#2c3e50;">Salvează Utilizator</button>
                    <?php if($editRow): ?><a href="admin_page.php?tab=users" class="btn btn-secondary">Anulează</a><?php endif; ?>
                </form>

            <?php elseif ($activeTab == 'teams'): ?>
                <h3><?= $editRow ? "Editează Echipă" : "Adaugă Echipă Nouă" ?></h3>
                <form method="POST">
                    <input type="hidden" name="IdEchipa" value="<?= $editRow['IdEchipa'] ?? '' ?>">
                    
                    <label>Denumire Echipă</label>
                    <input type="text" name="Denumire" value="<?= $editRow['Denumire'] ?? '' ?>" required placeholder="ex: SMURD B2">
                    
                    <label>Tip Serviciu</label>
                    <select name="Serviciu">
                        <option value="Ambulanta" <?= ($editRow && $editRow['Serviciu']=='Ambulanta')?'selected':'' ?>>Ambulanță</option>
                        <option value="Politie" <?= ($editRow && $editRow['Serviciu']=='Politie')?'selected':'' ?>>Poliție</option>
                        <option value="Pompieri" <?= ($editRow && $editRow['Serviciu']=='Pompieri')?'selected':'' ?>>Pompieri/SMURD</option>
                        <option value="Jandarmerie" <?= ($editRow && $editRow['Serviciu']=='Jandarmerie')?'selected':'' ?>>Jandarmerie</option>
                        <option value="Salvamont" <?= ($editRow && $editRow['Serviciu']=='Salvamont')?'selected':'' ?>>Salvamont</option>
                    </select>

                    <label>Locație Bază</label>
                    <input type="text" name="Locatie" value="<?= $editRow['Locatie'] ?? '' ?>" placeholder="ex: Spitalul Județean">

                    <button type="submit" name="save_team" class="btn btn-primary" style="background:#2c3e50;">Salvează Echipă</button>
                    <?php if($editRow): ?><a href="admin_page.php?tab=teams" class="btn btn-secondary">Anulează</a><?php endif; ?>
                </form>

            <?php elseif ($activeTab == 'members'): ?>
                <h3><?= $editRow ? "Editează Membru" : "Adaugă Membru în Echipă" ?></h3>
                <form method="POST">
                    <input type="hidden" name="IdMembru" value="<?= $editRow['IdMembru'] ?? '' ?>">
                    
                    <label>Alege Echipa</label>
                    <select name="IdEchipa" required>
                        <?php 
                        $echipeAll = $conn->query("SELECT * FROM echipe ORDER BY Denumire");
                        while($e = $echipeAll->fetch_assoc()):
                        ?>
                            <option value="<?= $e['IdEchipa'] ?>" <?= ($editRow && $editRow['IdEchipa']==$e['IdEchipa'])?'selected':'' ?>>
                                <?= htmlspecialchars($e['Denumire']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>

                    <label>Nume</label>
                    <input type="text" name="Nume" value="<?= $editRow['Nume'] ?? '' ?>" required>
                    
                    <label>Prenume</label>
                    <input type="text" name="Prenume" value="<?= $editRow['Prenume'] ?? '' ?>" required>
                    
                    <label>Funcție / Grad</label>
                    <input type="text" name="Functie" value="<?= $editRow['Functie'] ?? '' ?>" placeholder="ex: Paramedic / Agent Șef">

                    <button type="submit" name="save_member" class="btn btn-primary" style="background:#2c3e50;">Salvează Membru</button>
                    <?php if($editRow): ?><a href="admin_page.php?tab=members" class="btn btn-secondary">Anulează</a><?php endif; ?>
                </form>
            <?php endif; ?>
        </div>

        <div class="card">
            <h3>Listă Înregistrări</h3>
            <div class="table-scroll" style="height: 400px;"> <table>
                    <?php if ($activeTab == 'users'): ?>
                        <thead>
                            <tr>
                                <th>Nume</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Acțiuni</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $listData->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['Name'] . ' ' . $row['Surname']) ?></td>
                                <td><?= htmlspecialchars($row['Email']) ?></td>
                                <td>
                                    <?php 
                                    $color = 'black';
                                    if($row['Role'] == 'Administrator') $color = '#c0392b';
                                    if($row['Role'] == 'Dispatcher') $color = '#16a085';
                                    if($row['Role'] == 'Operator') $color = '#53629E';
                                    ?>
                                    <span style="font-weight:bold; color:<?= $color ?>"><?= $row['Role'] ?></span>
                                </td>
                                <td>
                                    <a href="?tab=users&edit_id=<?= $row['userID'] ?>&type=user" style="color:#2980b9; font-weight:bold;">Edit</a> | 
                                    <a href="?tab=users&delete_id=<?= $row['userID'] ?>&type=user" class="btn-del" onclick="return confirm('Sigur?')">Șterge</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>

                    <?php elseif ($activeTab == 'teams'): ?>
                        <thead>
                            <tr>
                                <th>Denumire</th>
                                <th>Serviciu</th>
                                <th>Locație</th>
                                <th>Acțiuni</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $listData->fetch_assoc()): ?>
                            <tr>
                                <td><b><?= htmlspecialchars($row['Denumire']) ?></b></td>
                                <td><?= htmlspecialchars($row['Serviciu']) ?></td>
                                <td><?= htmlspecialchars($row['Locatie']) ?></td>
                                <td>
                                    <a href="?tab=teams&edit_id=<?= $row['IdEchipa'] ?>&type=team" style="color:#2980b9; font-weight:bold;">Edit</a> | 
                                    <a href="?tab=teams&delete_id=<?= $row['IdEchipa'] ?>&type=team" class="btn-del" onclick="return confirm('Sigur?')">Șterge</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>

                    <?php elseif ($activeTab == 'members'): ?>
                        <thead>
                            <tr>
                                <th>Membru</th>
                                <th>Echipă</th>
                                <th>Funcție</th>
                                <th>Acțiuni</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $listData->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['Nume'] . ' ' . $row['Prenume']) ?></td>
                                <td><?= htmlspecialchars($row['NumeEchipa']) ?></td>
                                <td><?= htmlspecialchars($row['Functie']) ?></td>
                                <td>
                                    <a href="?tab=members&edit_id=<?= $row['IdMembru'] ?>&type=member" style="color:#2980b9; font-weight:bold;">Edit</a> | 
                                    <a href="?tab=members&delete_id=<?= $row['IdMembru'] ?>&type=member" class="btn-del" onclick="return confirm('Sigur?')">Șterge</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>

</body>
</html>