<?php
include "session.php";
include "mysqli_connect.php";
if (!isset($_SESSION['userid'])) { http_response_code(403); exit; }
$num2 = filter_input(INPUT_POST, 'comno', FILTER_VALIDATE_INT);
$num = filter_input(INPUT_POST, 'comnum', FILTER_VALIDATE_INT);
if (!$num2 || !$num) { http_response_code(400); exit; }
$userid = $_SESSION['userid'];
$mysqli->begin_transaction();
$stmt = $mysqli->prepare("DELETE FROM comment WHERE com_no=? AND list_no=? AND userid=?");
$stmt->bind_param("iis", $num2, $num, $userid);
$ok = $stmt->execute() && $stmt->affected_rows === 1;
$stmt->close();
$stmt = $mysqli->prepare("UPDATE list SET com_cnt=GREATEST(com_cnt-1,0) WHERE list_no=?");
$stmt->bind_param("i", $num);
$ok = $ok && $stmt->execute();
$stmt->close();
if (!$ok) { $mysqli->rollback(); http_response_code(403); exit; }
$mysqli->commit();
echo "<script>alert('삭제.');history.back();</script>";
