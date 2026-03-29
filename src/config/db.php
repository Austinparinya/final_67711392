<?php
// เปลี่ยนจาก localhost เป็น db (ชื่อ service ใน docker-compose)
$host = "db"; 
$db_name = "final_db_67711392";
$username = "root";
$password = "1234";

try {
    // เพิ่ม port=3306 เข้าไปใน DSN
    $conn = new PDO("mysql:host=$host;port=3306;dbname=$db_name;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection error: " . $e->getMessage();
}
?>