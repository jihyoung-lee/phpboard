<?php
include "session.php";
include "mysqli_connect.php";
if (!isset($_SESSION['userid'])) { http_response_code(403); exit; }
$userid = $_SESSION['userid'];
$title = $_POST['title'] ?? '';
$contents = $_POST['content'] ?? '';
if (!is_string($title) || !is_string($contents)) { http_response_code(400); exit; }
$stmt = $mysqli->prepare("INSERT INTO list (userid_li, title, contents, listdate, viewcnt) VALUES (?, ?, ?, NOW(), 0)");
$stmt->bind_param("sss", $userid, $title, $contents);
if ($stmt->execute()) {
    echo "<script>alert('성공');location.href='index.php';</script>";
} else { http_response_code(500); echo "저장할 수 없습니다."; }
$stmt->close();
include "mysqli_close.php";
