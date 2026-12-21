<?php
// ==========================================================
// supplier.php
// เพิ่ม / ลบ / แสดงข้อมูล supplier_tbl
// ==========================================================
include "db_connect.php";

// ----- เพิ่มข้อมูล -----
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add"])) {
    $name    = $_POST["name"];
    $phone   = $_POST["phone"];
    $address = $_POST["address"];

    $stmt = $conn->prepare("INSERT INTO supplier_tbl (supplier_name, supplier_phone, supplier_address) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $phone, $address);
    $stmt->execute();
    $stmt->close();

    header("Location: supplier.php");
    exit;
}

// ----- ลบข้อมูล -----
if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    $stmt = $conn->prepare("DELETE FROM supplier_tbl WHERE supplier_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: supplier.php");
    exit;
}

// ----- ดึงข้อมูลมาแสดง -----
$result = $conn->query("SELECT * FROM supplier_tbl ORDER BY supplier_id DESC");

$pageTitle = 'Roast Desk — ซัพพลายเออร์';
$activePage = 'supplier';
include 'partials/head.php';
?>
<h2>ซัพพลายเออร์</h2>
<p class="subtitle">ผู้จำหน่ายวัตถุดิบ (supplier_tbl)</p>

<div class="ticket">
    <h3>เพิ่มซัพพลายเออร์</h3>
    <form method="POST">
        <div class="field">
            <label for="name">ชื่อซัพพลายเออร์</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div class="field">
            <label for="phone">เบอร์โทร</label>
            <input type="text" id="phone" name="phone">
        </div>
        <div class="field">
            <label for="address">ที่อยู่</label>
            <input type="text" id="address" name="address">
        </div>
        <button class="btn" type="submit" name="add">บันทึกซัพพลายเออร์</button>
    </form>
</div>

<?php if ($result->num_rows === 0): ?>
    <div class="empty">ยังไม่มีข้อมูลซัพพลายเออร์</div>
<?php else: ?>
<table>
    <thead>
        <tr><th>ID</th><th>ชื่อ</th><th>เบอร์โทร</th><th>ที่อยู่</th><th></th></tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td class="num"><?= $row['supplier_id'] ?></td>
            <td><?= htmlspecialchars($row['supplier_name']) ?></td>
            <td class="num"><?= htmlspecialchars($row['supplier_phone']) ?></td>
            <td><?= htmlspecialchars($row['supplier_address']) ?></td>
            <td>
                <a class="del-link" href="supplier.php?delete=<?= $row['supplier_id'] ?>"
                   onclick="return confirm('ยืนยันการลบ?');">ลบ</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
<?php endif; ?>
<?php include 'partials/foot.php'; ?>
