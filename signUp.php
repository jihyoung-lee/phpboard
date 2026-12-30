<?php
session_start();
$id = $_POST['id'] ?? '';
$pw = $_POST['pw'] ?? '';
$pwc = $_POST['pwc'] ?? '';
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
foreach ([$id, $pw, $pwc, $name, $email] as $value) {
    if (!is_string($value)) { http_response_code(400); exit; }
}
if ($pw !== $pwc || $pw === '') {
    echo "비밀번호와 비밀번호 확인이 서로 다릅니다.";
    exit;
}
include "mysqli_connect.php";
$stmt = $mysqli->prepare("SELECT COUNT(*) FROM userinfo WHERE userid = ?");
$stmt->bind_param("s", $id);
$stmt->execute();
$stmt->bind_result($count);
$stmt->fetch();
$stmt->close();
if ($count > 0) { echo "중복된 아이디 입니다."; exit; }
$hash = password_hash($pw, PASSWORD_DEFAULT);
$stmt = $mysqli->prepare("INSERT INTO userinfo (userid, userpw, name, email, permit) VALUES (?, ?, ?, ?, 0)");
$stmt->bind_param("ssss", $id, $hash, $name, $email);
if ($stmt->execute()) {
    echo "<script>alert('회원가입이 완료되었습니다.');location.href='index.php';</script>";
} else {
    http_response_code(500);
    echo "회원가입을 완료하지 못했습니다.";
}
$stmt->close();
include "mysqli_close.php";
