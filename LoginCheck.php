<?php
include "session.php";
include "mysqli_connect.php";
$id = $_POST['id'] ?? '';
$pw = $_POST['pw'] ?? '';
if (!is_string($id) || !is_string($pw)) { http_response_code(400); exit; }
$stmt = $mysqli->prepare("SELECT userid, userpw FROM userinfo WHERE userid = ?");
$stmt->bind_param("s", $id);
$stmt->execute();
$stmt->bind_result($userid, $stored);
$found = $stmt->fetch();
$stmt->close();
$valid = false;
if ($found) {
    $info = password_get_info($stored);
    $legacy = empty($info['algo']);
    $valid = $legacy ? hash_equals($stored, $pw) : password_verify($pw, $stored);
    if ($valid && ($legacy || password_needs_rehash($stored, PASSWORD_DEFAULT))) {
        $hash = password_hash($pw, PASSWORD_DEFAULT);
        $update = $mysqli->prepare("UPDATE userinfo SET userpw = ? WHERE userid = ? AND userpw = ?");
        $update->bind_param("sss", $hash, $userid, $stored);
        $update->execute();
        $update->close();
    }
}
if ($valid) {
    session_regenerate_id(true);
    $_SESSION['userid'] = $userid;
    echo "<script>alert('반갑습니다.');location.href='index.php';</script>";
} else {
    echo "<script>alert('아이디와 비밀번호가 잘못되었습니다.');history.back();</script>";
}
