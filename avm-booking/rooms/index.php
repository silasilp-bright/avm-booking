<?php
$type = $_GET['type'] ?? 'music_relax';

if ($type === 'vdo_ondemand') {
    header('Location: vdo.php');
    exit;
}

if ($type === 'mini_theater') {
    header('Location: theater.php');
    exit;
}

header('Location: music.php');
exit;