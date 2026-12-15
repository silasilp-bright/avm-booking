<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function currentRole(): string {
    return $_SESSION['role'] ?? 'student';
}

function roleLabelTh(string $role): string {
    return match ($role) {
        'admin' => 'ผู้ดูแลระบบ (admin)',
        'room_station' => 'Room Station (จุดลงทะเบียน)',
        default => 'นักศึกษา (Student)',
    };
}

function canRegisterBooking(string $target = '', int $roomNo = 0): bool {
    $role = currentRole();
    if (in_array($role, ['room_station', 'admin'], true)) {
        return true;
    }

    if ($role === 'student') {
        if ($target === 'vdo') {
            return true;
        }
        if ($target === 'music') {
            return $roomNo === 1;
        }
        if ($target === 'theater') {
            return false;
        }
    }

    return false;
}