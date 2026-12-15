<?php
require_once __DIR__ . '/../config/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    header('Location: ../auth/login.php?error=empty');
    exit;
}

if (session_status() === PHP_SESSION_ACTIVE) {
    session_regenerate_id(true);
}

$lowerUser = strtolower($username);

if ($lowerUser === 'admin_arit' || str_starts_with($lowerUser, 'admin')) {
    $_SESSION['role']      = 'admin';
    $_SESSION['username']  = $username;
    $_SESSION['user_name'] = 'ผู้ดูแลระบบ (' . $username . ')';
    header('Location: ../admin/dashboard.php');
    exit;
}

if ($lowerUser === 'station_avm' || str_starts_with($lowerUser, 'station')) {
    $_SESSION['role']      = 'room_station';
    $_SESSION['username']  = $username;
    $_SESSION['user_name'] = 'Room Station (' . $username . ')';
    header('Location: ../index.php');
    exit;
}

$_SESSION['role']      = 'student';
$_SESSION['username']  = $username;
$_SESSION['user_name'] = 'นักศึกษา (' . $username . ')';
header('Location: ../index.php');
exit;