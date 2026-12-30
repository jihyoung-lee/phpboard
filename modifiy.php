<?php
include "session.php";
include "mysqli_connect.php";
if (!isset($_SESSION['userid'])) { http_response_code(403); exit; }
$title = $_POST['title'] ?? '';
$contents = $_POST['content'] ?? '';
$num = filter_input(INPUT_POST, 'num', FILTER_VALIDATE_INT);
if (!$num || !is_string($title) || !is_string($contents)) { http_response_code(400); exit; }
$userid = $_SESSION['userid'];
$stmt = $mysqli->prepare("UPDATE list SET title = ?, contents = ?, listdate = NOW() WHERE list_no = ? AND userid_li = ?");
$stmt->bind_param("ssis", $title, $contents, $num, $userid);
if ($stmt->execute() && $stmt->affected_rows === 1) {
    echo "<script>alert('수정 완료 되었습니다.');location.href='index.php';</script>";
} else { http_response_code(403); echo "수정할 수 없습니다."; }
$stmt->close();
include "mysqli_close.php";
