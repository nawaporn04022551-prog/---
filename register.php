<?php
session_start();
include "db.php";

$username = $_POST['username'];
$password = $_POST['password'];
$fullname = $_POST['fullname'];

$sql = "INSERT INTO members (username, password, fullname)
        VALUES ('$username', '$password', '$fullname')";

if ($conn->query($sql)) {

  // ✅ สมัครแล้ว = เป็นสมาชิกทันที
  $_SESSION['member'] = $username;

  // 👉 ไปหน้าหลัก
  header("Location: index.html");
  exit();

} else {
  echo "สมัครสมาชิกไม่สำเร็จ";
}
?>
