<?php
// partials/head.php
// ต้องกำหนด $pageTitle และ $activePage ก่อน include ไฟล์นี้
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle ?? 'Roast Desk') ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="topbar">
    <div class="brand">Roast<span>Desk</span></div>
    <nav class="nav">
        <a href="index.php" class="<?= $activePage === 'index' ? 'active' : '' ?>">หน้าหลัก</a>
        <a href="supplier.php" class="<?= $activePage === 'supplier' ? 'active' : '' ?>">ซัพพลายเออร์</a>
        <a href="material.php" class="<?= $activePage === 'material' ? 'active' : '' ?>">วัตถุดิบ</a>
        <a href="order.php" class="<?= $activePage === 'order' ? 'active' : '' ?>">ออเดอร์</a>
        <a href="order_detail.php" class="<?= $activePage === 'order_detail' ? 'active' : '' ?>">รายการออเดอร์</a>
        <a href="user.php" class="<?= $activePage === 'user' ? 'active' : '' ?>">ผู้ใช้งาน</a>
    </nav>
</div>
<main>
