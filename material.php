<?php
// ==========================================================
// material.php
// เพิ่ม / ลบ / แสดงข้อมูล material_tbl
// พร้อมแจ้งเตือนเมื่อสต็อกต่ำกว่า min_stock
// ==========================================================
include "db_connect.php";

// ----- เพิ่มข้อมูล -----
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add"])) {
    $name           = $_POST["name"];
    $unit           = $_POST["unit"];
    $price_per_unit = $_POST["price_per_unit"];
    $stock_qty      = $_POST["stock_qty"];
    $min_stock      = $_POST["min_stock"];
    $supplier_id    = $_POST["supplier_id"];

    $stmt = $conn->prepare("INSERT INTO material_tbl (material_name, unit, price_per_unit, stock_qty, min_stock, supplier_id) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdiii", $name, $unit, $price_per_unit, $stock_qty, $min_stock, $supplier_id);
    $stmt->execute();
    $stmt->close();

    header("Location: material.php");
    exit;
}

// ----- ลบข้อมูล -----
if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    $stmt = $conn->prepare("DELETE FROM material_tbl WHERE material_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: material.php");
    exit;
}

// ----- ดึงข้อมูลซัพพลายเออร์ไว้ทำ dropdown -----
$suppliers = $conn->query("SELECT supplier_id, supplier_name FROM supplier_tbl");

// ----- ดึงข้อมูลวัตถุดิบ พร้อม JOIN ชื่อซัพพลายเออร์ -----
$sql = "SELECT m.*, s.supplier_name AS supplier_name
        FROM material_tbl m
        LEFT JOIN supplier_tbl s ON m.supplier_id = s.supplier_id
        ORDER BY m.material_id DESC";
$result = $conn->query($sql);

$pageTitle = 'Roast Desk — วัตถุดิบ';
$activePage = 'material';
include 'partials/head.php';
?>
<h2>วัตถุดิบ &amp; สต็อก</h2>
<p class="subtitle">material_tbl</p>

<div class="ticket">
    <h3>เพิ่มวัตถุดิบ</h3>
    <form method="POST">
        <div class="field">
            <label for="name">ชื่อวัตถุดิบ</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div class="field">
            <label for="unit">หน่วย</label>
            <input type="text" id="unit" name="unit" placeholder="กก., ลิตร, ชิ้น">
        </div>
        <div class="field">
            <label for="price_per_unit">ราคาต่อหน่วย (บาท)</label>
            <input type="number" step="0.01" id="price_per_unit" name="price_per_unit" required>
        </div>
        <div class="field">
            <label for="stock_qty">จำนวนคงเหลือ</label>
            <input type="number" id="stock_qty" name="stock_qty" value="0" required>
        </div>
        <div class="field">
            <label for="min_stock">จุดแจ้งเตือนสต็อกต่ำ</label>
            <input type="number" id="min_stock" name="min_stock" value="0" required>
        </div>
        <div class="field">
            <label for="supplier_id">ซัพพลายเออร์</label>
            <select id="supplier_id" name="supplier_id">
                <option value="">— เลือกซัพพลายเออร์ —</option>
                <?php while ($s = $suppliers->fetch_assoc()) { ?>
                    <option value="<?= $s['supplier_id'] ?>"><?= htmlspecialchars($s['supplier_name']) ?></option>
                <?php } ?>
            </select>
        </div>
        <button class="btn" type="submit" name="add">บันทึกวัตถุดิบ</button>
    </form>
</div>

<?php if ($result->num_rows === 0): ?>
    <div class="empty">ยังไม่มีข้อมูลวัตถุดิบ</div>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>ID</th><th>ชื่อวัตถุดิบ</th><th>หน่วย</th><th>ราคา/หน่วย</th>
            <th>คงเหลือ</th><th>ซัพพลายเออร์</th><th></th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()):
            $isLow = $row['stock_qty'] <= $row['min_stock'];
        ?>
        <tr>
            <td class="num"><?= $row['material_id'] ?></td>
            <td><?= htmlspecialchars($row['material_name']) ?></td>
            <td><?= htmlspecialchars($row['unit']) ?></td>
            <td class="num"><?= number_format($row['price_per_unit'], 2) ?></td>
            <td class="num">
                <?= $row['stock_qty'] ?>
                <?php if ($isLow): ?><span class="stamp">ใกล้หมด</span><?php endif; ?>
            </td>
            <td><?= htmlspecialchars($row['supplier_name'] ?? '-') ?></td>
            <td>
                <a class="del-link" href="material.php?delete=<?= $row['material_id'] ?>"
                   onclick="return confirm('ยืนยันการลบ?');">ลบ</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<p class="note">ป้าย “ใกล้หมด” แสดงเมื่อจำนวนคงเหลือ ≤ จุดแจ้งเตือนสต็อกต่ำที่ตั้งไว้</p>
<?php endif; ?>
<?php include 'partials/foot.php'; ?>
