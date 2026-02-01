<?php
$conn = new mysqli("localhost", "root", "", "library_db");
$conn->set_charset("utf8");

if ($conn->connect_error) {
  die("เชื่อมต่อฐานข้อมูลล้มเหลว");
}
?>
