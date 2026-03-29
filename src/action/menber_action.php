<?php
// ตรวจสอบ path ของ db.php ให้ดี (ถ้าไฟล์นี้อยู่ใน action/ ต้องถอยกลับ 1 ชั้น)
require_once '../config/db.php'; 

// เพิ่มข้อมูลสมาชิก
if (isset($_POST['action']) && $_POST['action'] == 'add') {
    try {
        $stmt = $conn->prepare("INSERT INTO members (member_id, fullname, faculty) VALUES (?, ?, ?)");
        $result = $stmt->execute([
            $_POST['member_id'], 
            $_POST['fullname'], 
            $_POST['faculty']
        ]);
        
        if($result) {
            echo "success";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage(); // ถ้า Error จะโชว์ตรงนี้
    }
    exit;
}

// ลบสมาชิก
if (isset($_POST['action']) && $_POST['action'] == 'delete') {
    try {
        $stmt = $conn->prepare("DELETE FROM members WHERE id = ?");
        $result = $stmt->execute([$_POST['id']]);
        
        if($result) {
            echo "success";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
    exit;
}

// แก้ไขข้อมูลสมาชิก
if (isset($_POST['action']) && $_POST['action'] == 'edit') {
    try {
        $stmt = $conn->prepare("UPDATE members SET member_id = ?, fullname = ?, faculty = ? WHERE id = ?");
        $result = $stmt->execute([
            $_POST['member_id'],
            $_POST['fullname'],
            $_POST['faculty'],
            $_POST['id']
        ]);
        
        if($result) {
            echo "success";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
    exit;
}

// ดึงข้อมูลเพื่อแก้ไข
if (isset($_GET['action']) && $_GET['action'] == 'get') {
    try {
        $stmt = $conn->prepare("SELECT * FROM members WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($result) {
            echo json_encode($result);
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
    exit;
}
?>