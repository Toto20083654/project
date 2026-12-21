<?php
// ==========================================================
// order_detail.php
// เพิ่ม / ลบ / แสดงข้อมูล order_detail_tbl
// ==========================================================
include "db_connect.php";

// ----- เพิ่มข้อมูล -----
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add"])) {
    $order_id    = $_POST["order_id"];
    $material_id = $_POST["material_id"];
    $qty         = $_POST["qty"];
    $price       = $_POST["price"];

    $stmt = $conn->prepare("INSERT INTO order_detail_tbl (order_id, material_id, qty, price) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiid", $order_id, $material_id, $qty, $price);
    $stmt->execute();
    $stmt->close();

    header("Location: order_detail.php");
    exit;
}

// ----- ลบข้อมูล -----
if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    $stmt = $conn->prepare("DELETE FROM order_detail_tbl WHERE order_detail_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: order_detail.php");
    exit;
}

// ----- ดึงข้อมูลออเดอร์ / วัตถุดิบ ไว้ทำ dropdown -----
$orders    = $conn->query("SELECT order_id FROM order_tbl");
$materials = $conn->query("SELECT material_id, material_name FROM material_tbl");

// ----- ดึงข้อมูลรายการในออเดอร์ พร้อม JOIN -----
$sql = "SELECT d.*, m.material_name AS material_name
        FROM order_detail_tbl d
        LEFT JOIN material_tbl m ON d.material_id = m.material_id
        ORDER BY d.order_detail_id DESC";
$result = $conn->query($sql);

$pageTitle = 'Roast Desk — รายการออเดอร์';
$activePage = 'order_detail';
include 'partials/head.php';
?>
<h2>รายการในออเดอร์</h2>
<p class="subtitle">order_detail_tbl</p>

<div class="ticket">
    <h3>เพิ่มรายการ</h3>
    <form method="POST">
        <div class="field">
            <label for="order_id">เลขออเดอร์</label>
            <select id="order_id" name="order_id" required>
                <option value="">— เลือกเลขออเดอร์ —</option>
                <?php while ($o = $orders->fetch_assoc()) { ?>
                    <option value="<?= $o['order_id'] ?>">Order #<?= $o['order_id'] ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="field">
            <label for="material_id">วัตถุดิบ</label>
            <select id="material_id" name="material_id" required>
                <option value="">— เลือกวัตถุดิบ —</option>
                <?php while ($m = $materials->fetch_assoc()) { ?>
                    <option value="<?= $m['material_id'] ?>"><?= htmlspecialchars($m['material_name']) ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="field">
            <label for="qty">จำนวน</label>
            <input type="number" id="qty" name="qty" required>
        </div>
        <div class="field">
            <label for="price">ราคาต่อรายการ (บาท)</label>
            <input type="number" step="0.01" id="price" name="price" required>
        </div>
        <button class="btn" type="submit" name="add">บันทึกรายการ</button>
    </form>
</div>

<?php if ($result->num_rows === 0): ?>
    <div class="empty">ยังไม่มีรายการในออเดอร์</div>
<?php else: ?>
<table>
    <thead>
        <tr><th>ID</th><th>Order ID</th><th>วัตถุดิบ</th><th>จำนวน</th><th>ราคา</th><th></th></tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td class="num"><?= $row['order_detail_id'] ?></td>
            <td class="num"><?= $row['order_id'] ?></td>
            <td><?= htmlspecialchars($row['material_name'] ?? '-') ?></td>
            <td class="num"><?= $row['qty'] ?></td>
            <td class="num"><?= number_format($row['price'], 2) ?></td>
            <td>
                <a class="del-link" href="order_detail.php?delete=<?= $row['order_detail_id'] ?>"
                   onclick="return confirm('ยืนยันการลบ?');">ลบ</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
<?php endif; ?>
<?php include 'partials/foot.php'; ?>
