<?php
// ==========================================================
// db_connect.php
// ไฟล์เชื่อมต่อฐานข้อมูล ใช้ร่วมกันทุกไฟล์
// แก้ไข host / username / password ให้ตรงกับเครื่องของคุณ
// ==========================================================

$host     = "localhost";   // ที่อยู่ของเซิร์ฟเวอร์ฐานข้อมูล (ปกติใช้ localhost)
$username = "root";        // ชื่อผู้ใช้ MySQL (ค่าเริ่มต้นของ XAMPP คือ root)
$password = "";            // รหัสผ่าน MySQL (XAMPP ปกติเว้นว่าง)
$dbname   = "coffeeshop_project"; // ชื่อฐานข้อมูลตามภาพ

// สร้างการเชื่อมต่อ
$conn = new mysqli($host, $username, $password, $dbname);

// ตรวจสอบว่าเชื่อมต่อสำเร็จหรือไม่
if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ: " . $conn->connect_error);
}

// ตั้งค่า charset เป็น utf8 เพื่อรองรับภาษาไทย
$conn->set_charset("utf8mb4");
?>
