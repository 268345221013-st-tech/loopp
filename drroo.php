<?php
// เปิดการแสดงข้อผิดพลาด (สำหรับการพัฒนา)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// รับค่าจาก URL เช่น ?name=John
$name = isset($_GET['name']) && $_GET['name'] !== '' 
    ? htmlspecialchars($_GET['name'])  // ป้องกัน XSS
    : 'ผู้เยี่ยมชม';

// แสดงผล
echo "สวัสดี, $name!"; llllllllllll
?>
