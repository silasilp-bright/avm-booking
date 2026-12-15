<?php
require_once __DIR__ . '/../config/auth.php';

$role = currentRole();
$isStudent = ($role === 'student');
$isStationOrAdmin = in_array($role, ['room_station', 'admin'], true);
$canRegister = $isStudent || $isStationOrAdmin;

$timeSlots = [
    "08:30 - 10:30",
    "10:30 - 12:30",
    "12:30 - 14:30",
    "14:30 - 16:30"
];

$vdoRooms = [
    ["id" => 12, "name" => "ห้องที่ 12", "tv" => "LED Smart TV 65\"", "img" => "https://images.unsplash.com/photo-1593784991095-a205069470b6?auto=format&fit=crop&w=800&q=80"],
    ["id" => 1,  "name" => "ห้องที่ 1",  "tv" => "LED Smart TV 65\"", "img" => "https://images.unsplash.com/photo-1585647347384-2593bc35786b?auto=format&fit=crop&w=800&q=80"],
    ["id" => 2,  "name" => "ห้องที่ 2",  "tv" => "LED Smart TV 65\"", "img" => "https://images.unsplash.com/photo-1461151304267-38535e780c79?auto=format&fit=crop&w=800&q=80"],
    ["id" => 3,  "name" => "ห้องที่ 3",  "tv" => "LED Smart TV 40\"", "img" => "https://images.unsplash.com/photo-1522869635100-9f4c5e86aa37?auto=format&fit=crop&w=800&q=80"],
    ["id" => 4,  "name" => "ห้องที่ 4",  "tv" => "LED Smart TV 40\"", "img" => "https://images.unsplash.com/photo-1593784991095-a205069470b6?auto=format&fit=crop&w=800&q=80"],
    ["id" => 5,  "name" => "ห้องที่ 5",  "tv" => "LED Smart TV 65\"", "img" => "https://images.unsplash.com/photo-1585647347384-2593bc35786b?auto=format&fit=crop&w=800&q=80"],
    ["id" => 6,  "name" => "ห้องที่ 6",  "tv" => "LED Smart TV 65\"", "img" => "https://images.unsplash.com/photo-1461151304267-38535e780c79?auto=format&fit=crop&w=800&q=80"],
    ["id" => 7,  "name" => "ห้องที่ 7",  "tv" => "LED Smart TV 65\"", "img" => "https://images.unsplash.com/photo-1522869635100-9f4c5e86aa37?auto=format&fit=crop&w=800&q=80"],
    ["id" => 8,  "name" => "ห้องที่ 8",  "tv" => "LED Smart TV 65\"", "img" => "https://images.unsplash.com/photo-1593784991095-a205069470b6?auto=format&fit=crop&w=800&q=80"],
    ["id" => 9,  "name" => "ห้องที่ 9",  "tv" => "LED Smart TV 65\"", "img" => "https://images.unsplash.com/photo-1585647347384-2593bc35786b?auto=format&fit=crop&w=800&q=80"],
    ["id" => 10, "name" => "ห้องที่ 10", "tv" => "LED Smart TV 65\"", "img" => "https://images.unsplash.com/photo-1461151304267-38535e780c79?auto=format&fit=crop&w=800&q=80"],
    ["id" => 11, "name" => "ห้องที่ 11", "tv" => "LED Smart TV 65\"", "img" => "https://images.unsplash.com/photo-1522869635100-9f4c5e86aa37?auto=format&fit=crop&w=800&q=80"],
    ["id" => 13, "name" => "ห้องที่ 13", "tv" => "LED Smart TV 65\"", "img" => "https://images.unsplash.com/photo-1593784991095-a205069470b6?auto=format&fit=crop&w=800&q=80"],
    ["id" => 14, "name" => "ห้องที่ 14", "tv" => "LED Smart TV 65\"", "img" => "https://images.unsplash.com/photo-1585647347384-2593bc35786b?auto=format&fit=crop&w=800&q=80"],
    ["id" => 15, "name" => "ห้องที่ 15", "tv" => "LED Smart TV 65\"", "img" => "https://images.unsplash.com/photo-1461151304267-38535e780c79?auto=format&fit=crop&w=800&q=80"],
    ["id" => 16, "name" => "ห้องที่ 16", "tv" => "LED Smart TV 65\"", "img" => "https://images.unsplash.com/photo-1522869635100-9f4c5e86aa37?auto=format&fit=crop&w=800&q=80"]
];

$roomsJson = json_encode($vdoRooms, JSON_UNESCAPED_UNICODE);
$slotsJson = json_encode($timeSlots, JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VDO On-demand (16 จอ) | AVM Service NPRU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Prompt', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        .navbar {
            background-color: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .brand-logo {
            height: 44px;
            width: auto;
            object-fit: contain;
        }
        .nav-link {
            font-weight: 500;
            color: #475569;
            margin: 0 6px;
            border-bottom: 2px solid transparent;
        }
        .nav-link:hover, .nav-link.active {
            color: #0d6efd;
            border-bottom: 2px solid #f97316;
        }
        .screen-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.05);
            overflow: hidden;
            height: 100%;
            background-color: #ffffff;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .screen-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 22px rgba(0,0,0,0.09);
        }
        .screen-thumb-wrap {
            position: relative;
            height: 165px;
            overflow: hidden;
            background-color: #0f172a;
        }
        .screen-thumb {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.9;
        }
        .tv-label {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(15, 23, 42, 0.85);
            color: #ffffff;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
        }
        .modal-scroll-body {
            max-height: 68vh;
            overflow-y: auto;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="../index.php" title="กลับสู่หน้าหลัก">
                <img src="https://dept.npru.ac.th/acit/data/images/logoaritnpru.png" alt="ARIT NPRU Logo" class="brand-logo">
                <div class="d-none d-sm-block">
                    <div class="fw-bold text-primary lh-1" style="font-size: 1.05rem;">AVM Service</div>
                    <small class="text-muted fw-normal" style="font-size: 0.72rem;">สำนักวิทยบริการฯ มรภ.นครปฐม</small>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="music.php">Music-relax</a></li>
                    <li class="nav-item"><a class="nav-link active" href="vdo.php">VDO On-demand</a></li>
                    <li class="nav-item"><a class="nav-link" href="theater.php">Mini-theater</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <a href="../auth/login.php" class="btn btn-outline-primary rounded-pill px-3 btn-sm fw-semibold" title="สลับหรือเข้าสู่ระบบบัญชี">
                        <i class="bi bi-person-badge me-1"></i> <?= htmlspecialchars(roleLabelTh($role)) ?>
                    </a>
                    <?php if ($role === 'admin'): ?>
                    <a href="../admin/dashboard.php" class="btn btn-warning rounded-pill px-3 btn-sm fw-semibold text-dark">
                        <i class="bi bi-speedometer2 me-1"></i> กลับหน้า Admin
                    </a>
                    <?php endif; ?>
                    <a href="../index.php" class="btn btn-outline-secondary rounded-pill px-3 btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> กลับหน้าหลัก
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        <div class="text-center mb-4">
            <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill mb-2">
                บริการห้องดูวิดีโอ (VDO On-demand) • 16 จอ • รอบละ 2 ชั่วโมง (08:30 – 16:30 น.)
            </span>
            <h2 class="fw-bold">สถานะและตารางเวลาห้องดูวิดีโอ (16 จอ)</h2>
            <p class="text-muted mb-0">
                แสดงสถานะและรายการห้องครบทั้ง 16 จอตลอดเวลา • นักศึกษาสามารถลงทะเบียนได้ • ลงทะเบียนได้ 1–6 คน / รอบ (เกิน 10 นาทีไม่มาตัดสิทธิ์และเปิดให้รายใหม่ลงทะเบียนต่อตามเวลาที่เหลือ)
            </p>
        </div>

        <div id="allFullBanner" class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 d-none d-flex align-items-center gap-2">
            <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
            <div>
                <strong>ขณะนี้ห้อง VDO On-demand ทุกจอไม่ว่างหรือหมดรอบแล้ว</strong> — แสดงรายการห้องทั้งหมดด้านล่างให้ตรวจสอบรอบเวลาได้ครบทุกจอ
            </div>
        </div>

        <?php if ($isStationOrAdmin): ?>
        <div id="pendingBookingsBox" class="card border-0 shadow-sm rounded-4 mb-4 d-none">
            <div class="card-body p-3 p-md-4">
                <div class="fw-bold text-primary mb-2">
                    <i class="bi bi-alarm-fill me-1"></i>
                    รายการลงทะเบียนที่รอเช็กอิน (เลยกำหนด 10 นาทีไม่มาจะตัดสิทธิ์ ลบข้อมูล และเปิดให้รายใหม่ลงทะเบียนต่อตามเวลาที่เหลือ)
                </div>
                <div id="pendingBookingsList" class="d-flex flex-column gap-2"></div>
            </div>
        </div>
        <?php endif; ?>

        <div id="screensGrid" class="row g-4"></div>
    </div>

    <?php if ($canRegister): ?>
    <div class="modal fade" id="vdoBookingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header bg-success text-white rounded-top-4">
                    <h5 class="modal-title fw-bold" id="modalRoomTitle">ลงทะเบียนห้อง VDO On-demand</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="vdoBookingForm">
                    <input type="hidden" id="selectedRoomId" name="room_id">
                    <div class="modal-body p-4 modal-scroll-body">
                        <div id="vdoPartialNotice" class="alert alert-warning py-2 small d-none mb-3"></div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">เลือกรอบเวลา (08:30 – 16:30)</label>
                                <select id="slotSelect" name="time_slot" class="form-select" required></select>
                                <div class="form-text text-danger" id="cutoffPreviewText"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">จำนวนผู้เข้าใช้บริการ (1 – 6 คน)</label>
                                <select id="peopleCount" name="people_count" class="form-select" required>
                                    <option value="1" selected>1 คน</option>
                                    <option value="2">2 คน</option>
                                    <option value="3">3 คน</option>
                                    <option value="4">4 คน</option>
                                    <option value="5">5 คน</option>
                                    <option value="6">6 คน</option>
                                </select>
                            </div>
                        </div>

                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold mb-0">ข้อมูลผู้เข้าใช้บริการ (ชื่อ นส. และรหัสนักศึกษา — ห้ามซ้ำ)</h6>
                            <span class="badge bg-primary-subtle text-primary" id="quotaLabel">1 / 6 คน</span>
                        </div>

                        <div id="membersContainer" class="row g-3"></div>

                        <div id="duplicateAlert" class="alert alert-danger d-none mt-3 py-2 small">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            พบรหัสนักศึกษาซ้ำกันในรอบนี้ กรุณาตรวจสอบและกรอกรหัสให้ไม่ซ้ำกันครับ
                        </div>
                    </div>
                    <div class="modal-footer border-top pt-3 px-4 pb-3 bg-light rounded-bottom-4">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">ยกเลิก</button>
                        <button type="submit" class="btn btn-success rounded-pill px-5 fw-semibold">ยืนยันการลงทะเบียน</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="modal fade" id="checkRoomModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="checkModalTitle">ตรวจสอบรอบเวลา</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="checkModalBody"></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const INITIAL_ROOMS = <?= $roomsJson ?>;
        const TIME_SLOTS = <?= $slotsJson ?>;
        const CAN_REGISTER = <?= $canRegister ? 'true' : 'false' ?>;
        const IS_STATION_OR_ADMIN = <?= $isStationOrAdmin ? 'true' : 'false' ?>;
        const BOOKINGS_STORAGE_KEY = 'vdo_room_bookings_v4';

        const screensGrid = document.getElementById('screensGrid');
        const allFullBanner = document.getElementById('allFullBanner');

        function pad2(n) { return String(n).padStart(2, '0'); }
        function formatHHMM(dateObj) { return `${pad2(dateObj.getHours())}:${pad2(dateObj.getMinutes())}`; }

        function getModalInstance(id) {
            const el = document.getElementById(id);
            if (!el || !window.bootstrap) return null;
            return bootstrap.Modal.getOrCreateInstance(el);
        }

        function getSlotBounds(slotStr) {
            const [startPart, endPart] = slotStr.split('-').map(s => s.trim());
            const [sh, sm] = startPart.split(':').map(Number);
            const [eh, em] = endPart.split(':').map(Number);
            const now = new Date();
            const startDate = new Date(now.getFullYear(), now.getMonth(), now.getDate(), sh, sm, 0, 0);
            const endDate = new Date(now.getFullYear(), now.getMonth(), now.getDate(), eh, em, 0, 0);
            return { now, startDate, endDate, startPart, endPart };
        }

        function getRemainingSlotWindow(slotStr) {
            const { now, startDate, endDate, endPart } = getSlotBounds(slotStr);
            if (now >= endDate) return { isEnded: true, isPartial: false, effectiveRange: slotStr, remainMinutes: 0 };
            if (now > startDate) {
                const remainMinutes = Math.max(1, Math.ceil((endDate.getTime() - now.getTime()) / 60000));
                return { isEnded: false, isPartial: true, effectiveRange: `${formatHHMM(now)} - ${endPart}`, remainMinutes };
            }
            const fullMinutes = Math.round((endDate.getTime() - startDate.getTime()) / 60000);
            return { isEnded: false, isPartial: false, effectiveRange: slotStr, remainMinutes: fullMinutes };
        }

        function getCutoffTimestamp(booking) {
            if (booking.cutoffAt) return booking.cutoffAt;
            const { startDate } = getSlotBounds(booking.slot);
            return startDate.getTime() + (10 * 60 * 1000);
        }

        function getBookings() {
            try { return JSON.parse(localStorage.getItem(BOOKINGS_STORAGE_KEY) || '[]'); }
            catch (e) { return []; }
        }

        function saveBookings(list) {
            localStorage.setItem(BOOKINGS_STORAGE_KEY, JSON.stringify(list));
        }

        function deleteExpiredBookings(showAlertForDeleted = false) {
            const list = getBookings();
            const nowMs = Date.now();
            const remaining = [];
            const deleted = [];

            for (const item of list) {
                const { endDate } = getSlotBounds(item.slot);
                if (nowMs >= endDate.getTime()) { deleted.push(item); continue; }
                if (!item.checkedIn && nowMs > getCutoffTimestamp(item)) { deleted.push(item); continue; }
                remaining.push(item);
            }

            if (deleted.length > 0) {
                saveBookings(remaining);
                if (showAlertForDeleted && IS_STATION_OR_ADMIN) {
                    alert('ครบกำหนด 10 นาทีโดยไม่มาเช็กอิน ระบบตัดสิทธิ์และลบข้อมูลออกแล้ว เปิดให้ผู้ใช้รายใหม่ลงทะเบียนต่อตามเวลาที่เหลือของรอบได้ทันทีครับ');
                }
            }
            return remaining;
        }

        function isSlotBusy(room, slot, activeBookings) {
            return activeBookings.some(b => Number(b.roomId) === Number(room.id) && b.slot === slot);
        }

        function getAvailableSlots(room, activeBookings) {
            return TIME_SLOTS.filter(slot => !isSlotBusy(room, slot, activeBookings) && !getRemainingSlotWindow(slot).isEnded);
        }

        function renderPendingBookings(activeBookings) {
            if (!IS_STATION_OR_ADMIN) return;
            const pendingBookingsBox = document.getElementById('pendingBookingsBox');
            const pendingBookingsList = document.getElementById('pendingBookingsList');
            const waiting = activeBookings.filter(b => !b.checkedIn);
            if (waiting.length === 0) {
                pendingBookingsBox.classList.add('d-none');
                pendingBookingsList.innerHTML = '';
                return;
            }

            pendingBookingsBox.classList.remove('d-none');
            pendingBookingsList.innerHTML = waiting.map(b => {
                const cutoffTime = formatHHMM(new Date(getCutoffTimestamp(b)));
                const rangeShown = b.effectiveRange || b.slot;
                return `
                    <div class="border rounded-3 p-3 bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <div class="fw-bold">${b.roomName} • ช่วงใช้จริง ${rangeShown} ${b.isPartial ? '<span class="badge bg-warning text-dark ms-1">ลงทะเบียนต่อ (ไม่เต็มเวลา)</span>' : ''} • ${b.peopleCount} คน</div>
                            <div class="small text-muted">ผู้ลงทะเบียน: ${b.members.join(', ')}</div>
                            <div class="small text-danger fw-semibold">
                                ต้องเช็กอินภายใน <strong>${cutoffTime} น.</strong> มิฉะนั้นจะตัดสิทธิ์ ลบข้อมูล และเปิดให้รายใหม่ลงทะเบียนต่อทันที
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" class="btn btn-success btn-sm rounded-pill px-3" onclick="checkInBooking('${b.id}')">
                                <i class="bi bi-check2-circle me-1"></i> เช็กอินเข้าใช้
                            </button>
                            <button type="button" class="btn btn-outline-warning btn-sm rounded-pill px-3 text-dark" onclick="simulateNoShow('${b.id}')">
                                <i class="bi bi-slash-circle me-1"></i> ทดสอบครบ 10 นาทีไม่มา (ตัดสิทธิ์)
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="deleteBooking('${b.id}')">
                                สละสิทธิ์/ลบ
                            </button>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function renderScreensGrid(activeBookings) {
            screensGrid.innerHTML = '';
            let anyRoomAvailable = false;

            INITIAL_ROOMS.forEach(room => {
                const freeSlots = getAvailableSlots(room, activeBookings);
                const isAvailable = freeSlots.length > 0;
                if (isAvailable) anyRoomAvailable = true;

                const firstWin = isAvailable ? getRemainingSlotWindow(freeSlots[0]) : null;
                const statusBadgeText = isAvailable ? 'ว่าง' : 'ไม่ว่าง';
                const statusBadgeClass = isAvailable ? 'text-success' : 'text-danger';
                const slotSummaryText = isAvailable
                    ? (firstWin.isPartial
                        ? `ว่างต่อ: ${firstWin.effectiveRange} (${firstWin.remainMinutes} นาที)`
                        : `รอบว่าง: ${freeSlots[0]} (เหลือ ${freeSlots.length} รอบ)`)
                    : 'ไม่เหลือช่วงเวลาให้เข้าใช้แล้ว';

                const col = document.createElement('div');
                col.className = 'col-sm-6 col-lg-3';
                col.innerHTML = `
                    <div class="card screen-card">
                        <div class="screen-thumb-wrap">
                            <img src="${room.img}" alt="${room.name}" class="screen-thumb">
                            <span class="tv-label">${room.tv}</span>
                        </div>
                        <div class="card-body p-3 d-flex flex-column text-center">
                            <h5 class="fw-bold mb-1">${room.name}</h5>
                            <div class="small fw-semibold ${statusBadgeClass} mb-1">สถานะ: ${statusBadgeText}</div>
                            <div class="small ${isAvailable ? 'text-success' : 'text-danger'} mb-3" style="min-height: 20px;">
                                ${slotSummaryText}
                            </div>
                            <div class="d-flex gap-2 mt-auto">
                                ${isAvailable && CAN_REGISTER ? `
                                    <button type="button" class="btn btn-success btn-sm flex-fill rounded-pill py-2 fw-semibold" onclick="openBookingModal(${room.id})">
                                        ลงทะเบียน
                                    </button>
                                ` : ''}
                                <button type="button" class="btn btn-primary btn-sm ${isAvailable && CAN_REGISTER ? 'px-3' : 'w-100'} rounded-pill py-2" onclick="openCheckModal(${room.id})">
                                    ตรวจสอบ
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                screensGrid.appendChild(col);
            });

            if (allFullBanner) {
                allFullBanner.classList.toggle('d-none', anyRoomAvailable);
            }
        }

        function refreshAll(showAlertOnDelete = false) {
            const activeBookings = deleteExpiredBookings(showAlertOnDelete);
            renderPendingBookings(activeBookings);
            renderScreensGrid(activeBookings);
        }

        window.openCheckModal = function(roomId) {
            const activeBookings = deleteExpiredBookings(false);
            const room = INITIAL_ROOMS.find(r => Number(r.id) === Number(roomId));
            if (!room) return;

            document.getElementById('checkModalTitle').textContent = `${room.name} (${room.tv}) — รอบเวลา 08:30 – 16:30 น.`;
            const itemsHtml = TIME_SLOTS.map(slot => {
                const busy = isSlotBusy(room, slot, activeBookings);
                const win = getRemainingSlotWindow(slot);
                if (win.isEnded) {
                    return `<li class="list-group-item d-flex justify-content-between align-items-center"><span>${slot}</span><span class="badge bg-secondary">หมดรอบ</span></li>`;
                }
                const badge = busy
                    ? '<span class="badge bg-danger">ไม่ว่าง</span>'
                    : (win.isPartial
                        ? `<span class="badge bg-warning text-dark">ว่างต่อ ${win.effectiveRange} (${win.remainMinutes} นาที)</span>`
                        : '<span class="badge bg-success">ว่าง</span>');
                return `<li class="list-group-item d-flex justify-content-between align-items-center"><span><i class="bi bi-clock me-2 text-primary"></i>${slot}</span>${badge}</li>`;
            }).join('');

            document.getElementById('checkModalBody').innerHTML = `
                <div class="small text-muted mb-2">รองรับ 1 – 6 คนต่อครั้ง • นักศึกษาสามารถลงทะเบียนได้</div>
                <ul class="list-group list-group-flush">${itemsHtml}</ul>
            `;
            getModalInstance('checkRoomModal')?.show();
        };

        if (CAN_REGISTER) {
            const peopleSelect = document.getElementById('peopleCount');
            const slotSelect = document.getElementById('slotSelect');
            const cutoffPreviewText = document.getElementById('cutoffPreviewText');
            const vdoPartialNotice = document.getElementById('vdoPartialNotice');
            const selectedRoomIdInput = document.getElementById('selectedRoomId');
            const modalRoomTitle = document.getElementById('modalRoomTitle');
            const membersContainer = document.getElementById('membersContainer');
            const quotaLabel = document.getElementById('quotaLabel');
            const duplicateAlert = document.getElementById('duplicateAlert');
            const vdoBookingForm = document.getElementById('vdoBookingForm');

            function updateCutoffPreview() {
                const slot = slotSelect.value;
                if (!slot) {
                    vdoPartialNotice.classList.add('d-none');
                    cutoffPreviewText.textContent = '';
                    return;
                }
                const win = getRemainingSlotWindow(slot);
                const { startDate } = getSlotBounds(slot);
                const baseCutoff = win.isPartial ? new Date(Date.now() + 10 * 60 * 1000) : new Date(startDate.getTime() + 10 * 60 * 1000);

                if (win.isPartial) {
                    vdoPartialNotice.classList.remove('d-none');
                    vdoPartialNotice.innerHTML = `<i class="bi bi-clock-history me-1"></i> รอบนี้เลยเวลาเริ่มมาแล้ว คุณกำลังลงทะเบียนต่อในเวลาที่เหลือจริง <strong>${win.effectiveRange} น. (${win.remainMinutes} นาที — ไม่เต็ม 2 ชั่วโมง)</strong>`;
                } else {
                    vdoPartialNotice.classList.add('d-none');
                }
                cutoffPreviewText.textContent = `ต้องเช็กอินภายใน ${formatHHMM(baseCutoff)} น. มิฉะนั้นจะตัดสิทธิ์ทันที`;
            }

            function renderMemberInputs(count) {
                const safeCount = Math.min(6, Math.max(1, parseInt(count, 10) || 1));
                peopleSelect.value = safeCount;
                quotaLabel.textContent = `${safeCount} / 6 คน`;
                membersContainer.innerHTML = '';

                for (let i = 1; i <= safeCount; i++) {
                    const div = document.createElement('div');
                    div.className = 'col-md-6';
                    div.innerHTML = `
                        <div class="border rounded-3 p-3 bg-light-subtle h-100">
                            <div class="small fw-bold text-primary mb-2">คนที่ ${i}</div>
                            <div class="mb-2">
                                <label class="form-label small mb-1">ชื่อ นส. (ชื่อ-นามสกุล)</label>
                                <input type="text" name="student_name[]" class="form-control form-control-sm" placeholder="เช่น นส.สมหญิง ใจดี" required>
                            </div>
                            <div>
                                <label class="form-label small mb-1">รหัสนักศึกษา (ห้ามซ้ำ)</label>
                                <input type="text" name="student_code[]" class="form-control form-control-sm student-code-input" placeholder="เช่น 6742450xx" required>
                            </div>
                        </div>
                    `;
                    membersContainer.appendChild(div);
                }
                document.querySelectorAll('.student-code-input').forEach(el => el.addEventListener('input', hasDuplicateCodes));
            }

            function hasDuplicateCodes() {
                const codes = Array.from(document.querySelectorAll('.student-code-input')).map(el => el.value.trim()).filter(Boolean);
                const isDup = codes.length !== new Set(codes).size;
                duplicateAlert.classList.toggle('d-none', !isDup);
                return isDup;
            }

            window.openBookingModal = function(roomId) {
                const activeBookings = deleteExpiredBookings(false);
                const room = INITIAL_ROOMS.find(r => Number(r.id) === Number(roomId));
                if (!room) return;

                const freeSlots = getAvailableSlots(room, activeBookings);
                if (freeSlots.length === 0) {
                    alert(`${room.name} ไม่เหลือช่วงเวลาให้ลงทะเบียนแล้วครับ`);
                    return;
                }

                selectedRoomIdInput.value = room.id;
                modalRoomTitle.textContent = `ลงทะเบียน ${room.name} (${room.tv})`;
                slotSelect.innerHTML = freeSlots.map(s => {
                    const win = getRemainingSlotWindow(s);
                    const text = win.isPartial ? `${s} -> ใช้ต่อได้ ${win.effectiveRange} (${win.remainMinutes} นาที)` : `${s} (เต็ม 120 นาที)`;
                    return `<option value="${s}">${text}</option>`;
                }).join('');
                updateCutoffPreview();
                renderMemberInputs(1);
                duplicateAlert.classList.add('d-none');

                getModalInstance('vdoBookingModal')?.show();
            };

            window.checkInBooking = function(bookingId) {
                const list = getBookings().map(b => b.id === bookingId ? { ...b, checkedIn: true } : b);
                saveBookings(list);
                refreshAll(false);
                alert('เช็กอินเข้าใช้งานเรียบร้อยแล้วครับ');
            };

            window.simulateNoShow = function(bookingId) {
                const list = getBookings().map(b => b.id === bookingId ? { ...b, cutoffAt: Date.now() - 1000 } : b);
                saveBookings(list);
                refreshAll(true);
            };

            window.deleteBooking = function(bookingId) {
                const list = getBookings().filter(b => b.id !== bookingId);
                saveBookings(list);
                refreshAll(false);
                alert('สละสิทธิ์และลบข้อมูลออกแล้ว เปิดให้ผู้ใช้รายใหม่ลงทะเบียนต่อได้ทันทีครับ');
            };

            slotSelect.addEventListener('change', updateCutoffPreview);
            peopleSelect.addEventListener('change', e => renderMemberInputs(e.target.value));

            vdoBookingForm.addEventListener('submit', e => {
                e.preventDefault();
                if (hasDuplicateCodes()) return;

                const roomId = Number(selectedRoomIdInput.value);
                const room = INITIAL_ROOMS.find(r => Number(r.id) === roomId);
                const slot = slotSelect.value;
                const win = getRemainingSlotWindow(slot);
                if (win.isEnded) {
                    alert('รอบเวลานี้สิ้นสุดลงแล้วครับ');
                    return;
                }

                const { startDate } = getSlotBounds(slot);
                const cutoffAt = win.isPartial ? (Date.now() + 10 * 60 * 1000) : (startDate.getTime() + 10 * 60 * 1000);
                const peopleCount = parseInt(peopleSelect.value, 10);
                const names = Array.from(document.querySelectorAll('input[name="student_name[]"]')).map(i => i.value.trim());
                const codes = Array.from(document.querySelectorAll('input[name="student_code[]"]')).map(i => i.value.trim());

                const list = getBookings();
                list.push({
                    id: 'bk_' + Date.now() + '_' + Math.random().toString(36).slice(2, 6),
                    roomId,
                    roomName: room ? room.name : `ห้องที่ ${roomId}`,
                    slot,
                    effectiveRange: win.effectiveRange,
                    isPartial: win.isPartial,
                    remainMinutes: win.remainMinutes,
                    cutoffAt,
                    peopleCount,
                    members: names.map((n, idx) => `${n} (${codes[idx]})`),
                    checkedIn: false
                });
                saveBookings(list);

                getModalInstance('vdoBookingModal')?.hide();
                vdoBookingForm.reset();
                refreshAll(false);
            });

            renderMemberInputs(1);
        }

        refreshAll(true);
        setInterval(() => refreshAll(true), 10000);
    </script>
</body>
</html>