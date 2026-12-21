<?php
// ==========================================================
// index.php
// หน้าเมนูหลัก ลิงก์ไปยังหน้าจัดการแต่ละตาราง
// ==========================================================
$pageTitle = 'Roast Desk — หน้าหลัก';
$activePage = 'index';
include 'partials/head.php';
?>
<h1>Roast Desk</h1>
<p class="subtitle">ระบบสั่งซื้อวัตถุดิบร้านกาแฟ — ฐานข้อมูล coffeeshop_project</p>

<div class="menu-grid">
    <a class="menu-card" href="supplier.php">
        <span class="label">ซัพพลายเออร์</span>
        <span class="tbl"></span>
    </a>
    <a class="menu-card" href="material.php">
        <span class="label">วัตถุดิบ &amp; สต็อก</span>
        <span class="tbl"></span>
    </a>
    <a class="menu-card" href="order.php">
        <span class="label">ออเดอร์สั่งซื้อ</span>
        <span class="tbl"></span>
    </a>
    <a class="menu-card" href="order_detail.php">
        <span class="label">รายการในออเดอร์</span>
        <span class="tbl"></span>
    </a>
    <a class="menu-card" href="user.php">
        <span class="label">ผู้ใช้งาน</span>
        <span class="tbl"></span>
    </a>
</div>
<?php include 'partials/foot.php'; ?>
