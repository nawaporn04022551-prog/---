<?php
session_start();

// เชื่อมฐานข้อมูล
$conn = new mysqli("localhost", "root", "", "library_db");
$conn->set_charset("utf8");

// รับข้อมูล
$fullname   = $_POST['fullname'];
$student_id = $_POST['student_id'];
$branch     = $_POST['branch'];
$phone      = $_POST['phone'];
$email      = $_POST['email'];

// บันทึกข้อมูลสมาชิก
$sql = "INSERT INTO members (fullname, student_id, branch, phone, email)
        VALUES ('$fullname', '$student_id', '$branch', '$phone', '$email')";

if ($conn->query($sql)) {

    // ✅ ล็อกอินอัตโนมัติ
    $_SESSION['login'] = true;
    $_SESSION['member_id'] = $conn->insert_id;
    $_SESSION['fullname'] = $fullname;
    $_SESSION['student_id'] = $student_id;

    // ✅ เข้าหน้าหลักทันที
    header("Location: index.php");
    exit();

} else {
    echo "สมัครสมาชิกไม่สำเร็จ";
}

$conn->close();
?>
