<?php
include "session.php";
include "mysqli_connect.php";
if (!isset($_SESSION['userid'])) { http_response_code(403); exit; }
$num = filter_input(INPUT_POST, 'num', FILTER_VALIDATE_INT);
$token = $_POST['csrf'] ?? '';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$num || !is_string($token) ||
    !isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
    http_response_code(403); exit;
}
$userid = $_SESSION['userid'];
$stmt = $mysqli->prepare("SELECT list_no FROM list WHERE list_no = ? AND userid_li = ?");
$stmt->bind_param("is", $num, $userid);
$stmt->execute();
$stmt->store_result();
$allowed = $stmt->num_rows === 1;
$stmt->close();
if (!$allowed) { http_response_code(403); exit; }
$mysqli->begin_transaction();
$stmt = $mysqli->prepare("DELETE FROM comment WHERE list_no = ?");
$stmt->bind_param("i", $num);
$ok = $stmt->execute();
$stmt->close();
$stmt = $mysqli->prepare("DELETE FROM list WHERE list_no = ? AND userid_li = ?");
$stmt->bind_param("is", $num, $userid);
$ok = $ok && $stmt->execute() && $stmt->affected_rows === 1;
$stmt->close();
if (!$ok) { $mysqli->rollback(); http_response_code(500); exit; }
$mysqli->commit();
echo "<script>alert('삭제.');location.href='index.php';</script>";
