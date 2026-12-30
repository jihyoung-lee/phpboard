<?php
include "mysqli_connect.php";
include "session.php";
if (!isset($_SESSION['userid'])) { http_response_code(403); exit; }
$num = filter_input(INPUT_POST, 'num', FILTER_VALIDATE_INT);
$userid = $_SESSION['userid'];
$com = $_POST['com'] ?? '';
if (!$num || !is_string($com)) { http_response_code(400); exit; }
$mysqli->begin_transaction();
$stmt = $mysqli->prepare("INSERT INTO comment (list_no, userid, comment, date) VALUES (?, ?, ?, NOW())");
$stmt->bind_param("iss", $num, $userid, $com);
$ok = $stmt->execute();
$stmt->close();
$stmt = $mysqli->prepare("UPDATE list SET com_cnt=com_cnt+1 WHERE list_no=?");
$stmt->bind_param("i", $num);
$ok = $ok && $stmt->execute() && $stmt->affected_rows === 1;
$stmt->close();
if (!$ok) { $mysqli->rollback(); http_response_code(500); exit; }
$mysqli->commit();
echo "<script>history.back();</script>";
include "mysqli_close.php";
