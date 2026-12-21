<?php
// ==========================================================
// user.php
// เพิ่ม / ลบ / แสดงข้อมูล user_tbl
// ==========================================================
include "db_connect.php";

// ----- เพิ่มข้อมูล -----
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add"])) {
    $username = $_POST["username"];
    $password = $_POST["password"]; // โปรเจกต์จริงควรเข้ารหัสด้วย password_hash()

    $stmt = $conn->prepare("INSERT INTO user_tbl (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $stmt->close();

    header("Location: user.php");
    exit;
}

// ----- ลบข้อมูล -----
if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    $stmt = $conn->prepare("DELETE FROM user_tbl WHERE user_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: user.php");
    exit;
}

// ----- ดึงข้อมูลมาแสดง -----
$result = $conn->query("SELECT * FROM user_tbl ORDER BY user_id DESC");

$pageTitle = 'Roast Desk — ผู้ใช้งาน';
$activePage = 'user';
include 'partials/head.php';
?>
<h2>ผู้ใช้งาน</h2>
<p class="subtitle">user_tbl</p>

<div class="ticket">
    <h3>เพิ่มผู้ใช้งาน</h3>
    <form method="POST">
        <div class="field">
            <label for="username">ชื่อผู้ใช้</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div class="field">
            <label for="password">รหัสผ่าน</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button class="btn" type="submit" name="add">บันทึกผู้ใช้งาน</button>
    </form>
</div>

<?php if ($result->num_rows === 0): ?>
    <div class="empty">ยังไม่มีผู้ใช้งาน</div>
<?php else: ?>
<table>
    <thead>
        <tr><th>ID</th><th>Username</th><th></th></tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td class="num"><?= $row['user_id'] ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td>
                <a class="del-link" href="user.php?delete=<?= $row['user_id'] ?>"
                   onclick="return confirm('ยืนยันการลบ?');">ลบ</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
<?php endif; ?>
<?php include 'partials/foot.php'; ?>
