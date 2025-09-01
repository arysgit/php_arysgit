<?php
// connect to db
$host = "127.0.0.1";
$db   = "testdb";
$user = "root";
$pass = ""; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
//----------------- get data form---------------------------
$nama   = $_POST['nama']   ?? '';
$alamat = $_POST['alamat'] ?? '';
$hobi   = $_POST['hobi']   ?? '';


// get list data
$sql = "SELECT p.id, p.nama, p.alamat,
               GROUP_CONCAT(h.hobi SEPARATOR ', ') as hobbies
        FROM person p
        LEFT JOIN hobi h ON h.person_id = p.id
        WHERE 1=1";

$params = [];
print_r($_POST);
if ($nama !== '') {
    $sql .= " AND p.nama LIKE :nama";
    $params[':nama'] = "%$nama%";
}
if ($alamat !== '') {
    $sql .= " AND p.alamat LIKE :alamat";
    $params[':alamat'] = "%$alamat%";
}
if ($hobi !== '') {
    $sql .= " AND h.hobi LIKE :hobi";
    $params[':hobi'] = "%$hobi%";
}

$sql .= " GROUP BY p.id ORDER BY p.nama ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

// html
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Person & Hobi</title>

</head>
<body>


    <table border="1" style="border-collapse: collapse;">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Hobi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$rows): ?>
            <tr>
                <td colspan="4" class="no-data">Tidak ada data.</td>
            </tr>
            <?php else: ?>
            <?php foreach ($rows as $i=>$r): ?>
            <tr>
                <td><?= htmlspecialchars($r['nama']) ?></td>
                <td><?= htmlspecialchars($r['alamat']) ?></td>
                <td><?= htmlspecialchars($r['hobbies'] ?? '') ?></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    <form style="margin-top:20px;" method="post">
        <label>Nama:</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>">
        <br>
        <label>Alamat:</label>
        <input type="text" name="alamat" value="<?= htmlspecialchars($alamat) ?>">
        <br>

        <label>Hobi:</label>
        <input type="text" name="hobi" value="<?= htmlspecialchars($hobi) ?>">
        <br>

        <button type="submit">SEARCH</button>
    </form>

</body>
</html>