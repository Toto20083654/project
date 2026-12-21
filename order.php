<?php
// ==========================================================
// order.php
// เพิ่ม / ลบ / แสดงข้อมูล order_tbl
// ==========================================================
include "db_connect.php";

// ----- เพิ่มข้อมูล -----
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add"])) {
    $supplier_id = $_POST["supplier_id"];
    $order_date  = $_POST["order_date"];
    $status      = $_POST["status"];
    $total_price = $_POST["total_price"];

    $stmt = $conn->prepare("INSERT INTO order_tbl (supplier_id, order_date, status, total_price) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("issd", $supplier_id, $order_date, $status, $total_price);
    $stmt->execute();
    $stmt->close();

    header("Location: order.php");
    exit;
}

// ----- ลบข้อมูล -----
if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    $stmt = $conn->prepare("DELETE FROM order_tbl WHERE order_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: order.php");
    exit;
}

// ----- ดึงข้อมูลซัพพลายเออร์ไว้ทำ dropdown -----
$suppliers = $conn->query("SELECT supplier_id, supplier_name FROM supplier_tbl");

// ----- ดึงข้อมูลออเดอร์ พร้อม JOIN ชื่อซัพพลายเออร์ -----
$sql = "SELECT o.*, s.supplier_name AS supplier_name
        FROM order_tbl o
        LEFT JOIN supplier_tbl s ON o.supplier_id = s.supplier_id
        ORDER BY o.order_id DESC";
$result = $conn->query($sql);

$pageTitle = 'Roast Desk — ออเดอร์';
$activePage = 'order';
include 'partials/head.php';
?>
<h2>ออเดอร์สั่งซื้อ</h2>
<p class="subtitle">order_tbl</p>

<div class="ticket">
    <h3>สร้างออเดอร์ใหม่</h3>
    <form method="POST">
        <div class="field">
            <label for="supplier_id">ซัพพลายเออร์</label>
            <select id="supplier_id" name="supplier_id" required>
                <option value="">— เลือกซัพพลายเออร์ —</option>
                <?php while ($s = $suppliers->fetch_assoc()) { ?>
                    <option value="<?= $s['supplier_id'] ?>"><?= htmlspecialchars($s['supplier_name']) ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="field">
            <label for="order_date">วันที่สั่งซื้อ</label>
            <input type="date" id="order_date" name="order_date" required>
        </div>
        <div class="field">
            <label for="status">สถานะ</label>
            <select id="status" name="status">
                <option value="รอดำเนินการ">รอดำเนินการ</option>
                <option value="กำลังจัดส่ง">กำลังจัดส่ง</option>
                <option value="ได้รับแล้ว">ได้รับแล้ว</option>
            </select>
        </div>
        <div class="field">
            <label for="total_price">ราคารวม (บาท)</label>
            <input type="number" step="0.01" id="total_price" name="total_price" required>
        </div>
        <button class="btn" type="submit" name="add">บันทึกออเดอร์</button>
    </form>
</div>

<?php if ($result->num_rows === 0): ?>
    <div class="empty">ยังไม่มีออเดอร์</div>
<?php else: ?>
<table>
    <thead>
        <tr><th>ID</th><th>ซัพพลายเออร์</th><th>วันที่สั่ง</th><th>สถานะ</th><th>ราคารวม</th><th></th></tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td class="num"><?= $row['order_id'] ?></td>
            <td><?= htmlspecialchars($row['supplier_name'] ?? '-') ?></td>
            <td class="num"><?= $row['order_date'] ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
            <td class="num"><?= number_format($row['total_price'], 2) ?></td>
            <td>
                <a class="del-link" href="order.php?delete=<?= $row['order_id'] ?>"
                   onclick="return confirm('ยืนยันการลบ?');">ลบ</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
<?php endif; ?>
<?php include 'partials/foot.php'; ?>
